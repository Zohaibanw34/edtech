<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Your verification code') }}</title>
</head>
<body style="font-family: system-ui, sans-serif; line-height: 1.5; color: #1f2937; max-width: 32rem; margin: 0 auto; padding: 1.5rem;">
    <p style="margin: 0 0 1rem;">{{ __('Use this code to sign in. It expires in 10 minutes.') }}</p>
    <p style="font-size: 1.75rem; font-weight: 700; letter-spacing: 0.2em; margin: 1rem 0;">{{ $code }}</p>
    <p style="margin: 1rem 0 0; font-size: 0.875rem; color: #6b7280;">{{ __('If you did not request this code, you can ignore this email.') }}</p>
    <p style="margin: 1.5rem 0 0; font-size: 0.875rem;">— {{ config('app.name') }}</p>
</body>
</html>
