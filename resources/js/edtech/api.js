import { getToken, setCachedUser, setToken } from './storage';

function csrfToken() {
    const el = document.querySelector('meta[name="csrf-token"]');
    return el?.getAttribute('content') || null;
}

export class ApiError extends Error {
    constructor(message, status, payload) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.payload = payload;
    }
}

export async function api(path, { method = 'GET', body, headers = {} } = {}) {
    const token = getToken();
    const res = await fetch(`/api${path}`, {
        method,
        headers: {
            Accept: 'application/json',
            'Content-Type': body ? 'application/json' : 'application/json',
            ...(csrfToken() ? { 'X-CSRF-TOKEN': csrfToken() } : {}),
            ...(token ? { Authorization: `Bearer ${token}` } : {}),
            ...headers,
        },
        body: body ? JSON.stringify(body) : undefined,
    });

    const text = await res.text();
    const data = text ? safeJson(text) : null;

    if (!res.ok) {
        throw new ApiError(extractMessage(data) || `Request failed (${res.status})`, res.status, data);
    }

    return data;
}

function safeJson(text) {
    try {
        return JSON.parse(text);
    } catch {
        return { raw: text };
    }
}

function extractMessage(payload) {
    if (!payload) return null;
    if (typeof payload === 'string') return payload;
    if (payload.message) return payload.message;
    if (payload.errors) {
        const firstKey = Object.keys(payload.errors)[0];
        const arr = payload.errors[firstKey];
        if (Array.isArray(arr) && arr[0]) return arr[0];
    }
    return null;
}

export async function login(email, password) {
    const data = await api('/auth/login', { method: 'POST', body: { email, password } });
    if (data?.token) setToken(data.token);
    if (data?.user) setCachedUser(data.user);
    return data;
}

export async function register(payload) {
    const data = await api('/auth/signup', { method: 'POST', body: payload });
    if (data?.token) setToken(data.token);
    if (data?.user) setCachedUser(data.user);
    return data;
}

export async function otpSend(phone) {
    return await api('/auth/send-otp', { method: 'POST', body: { phone } });
}

export async function otpVerify(payload) {
    const data = await api('/auth/verify-otp', { method: 'POST', body: payload });
    if (data?.token) setToken(data.token);
    if (data?.user) setCachedUser(data.user);
    return data;
}

export async function socialCallback(provider) {
    // The callback endpoint uses current URL query params
    const url = new URL(window.location.href);
    const qs = url.search ? url.search : '';
    const data = await fetch(`/api/auth/${provider}/callback${qs}`, {
        headers: { Accept: 'application/json' },
    }).then(async (r) => {
        const t = await r.text();
        const d = t ? safeJson(t) : null;
        if (!r.ok) throw new ApiError(extractMessage(d) || `Auth failed (${r.status})`, r.status, d);
        return d;
    });

    if (data?.token) setToken(data.token);
    if (data?.user) setCachedUser(data.user);
    return data;
}

