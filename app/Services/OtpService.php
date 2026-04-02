<?php

namespace App\Services;

use App\Mail\OtpCodeMail;
use App\Models\OtpVerification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public function issueForPhone(string $phone, ?string $code = null): string
    {
        OtpVerification::where('phone', $phone)->delete();

        $code = $code ?? $this->generateCode();

        OtpVerification::create([
            'phone' => $phone,
            'email' => null,
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        Log::channel('single')->info('OTP issued (phone)', [
            'phone' => $phone,
            'code' => $code,
            'hint' => 'Replace log with SMS provider (Twilio, Vonage) in production if needed.',
        ]);

        return $code;
    }

    public function issueForEmail(string $email, ?string $code = null): string
    {
        $email = $this->normalizeEmail($email);

        OtpVerification::where('email', $email)->delete();

        $code = $code ?? $this->generateCode();

        $row = OtpVerification::create([
            'phone' => null,
            'email' => $email,
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::to($email)->send(new OtpCodeMail($code));
        } catch (\Throwable $e) {
            $row->delete();
            Log::channel('single')->error('OTP email send failed', [
                'email' => $email,
                'message' => $e->getMessage(),
            ]);
            throw $e;
        }

        return $code;
    }

    public function issueForPhoneAndEmail(string $phone, string $email): string
    {
        $code = $this->generateCode();

        // Same code goes to both channels (email + phone log).
        $this->issueForPhone($phone, $code);
        $this->issueForEmail($email, $code);

        return $code;
    }

    /**
     * @deprecated Use issueForPhone or issueForEmail
     */
    public function issue(string $phone): string
    {
        return $this->issueForPhone($phone);
    }

    public function verifyForPhone(string $phone, string $code): bool
    {
        $row = OtpVerification::query()
            ->where('phone', $phone)
            ->where('code', $code)
            ->where('expires_at', '>', now())
            ->first();

        if (! $row) {
            return false;
        }

        $row->delete();

        return true;
    }

    public function verifyForEmail(string $email, string $code): bool
    {
        $email = $this->normalizeEmail($email);

        $row = OtpVerification::query()
            ->where('email', $email)
            ->where('code', $code)
            ->where('expires_at', '>', now())
            ->first();

        if (! $row) {
            return false;
        }

        $row->delete();

        return true;
    }

    /**
     * @deprecated Use verifyForPhone or verifyForEmail
     */
    public function verify(string $phone, string $code): bool
    {
        return $this->verifyForPhone($phone, $code);
    }

    private function generateCode(): string
    {
        return str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }

    private function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }
}
