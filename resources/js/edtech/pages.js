import { api, login, otpSend, otpVerify, register, socialCallback } from './api';
import { clearCachedUser, clearToken, getCachedUser, getToken, setCachedUser } from './storage';
import { escapeHtml, hide, qs, qsa, setText, show } from './dom';

function requireAuth() {
    const token = getToken();
    if (!token) {
        window.location.href = '/login';
        return false;
    }
    return true;
}

function renderCourseCard(course) {
    const price = course?.price?.formatted ? `${course.price.formatted} ${course.price.currency}` : '';
    const cat = course?.category?.name ? `<span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">${escapeHtml(course.category.name)}</span>` : '';
    const fav = course?.is_favorited ? '★' : '☆';
    return `
        <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold">${escapeHtml(course.title)}</div>
                    <div class="mt-1 text-xs text-slate-600 line-clamp-2">${escapeHtml(course.description ?? '')}</div>
                </div>
                <div class="text-sm text-slate-500">${fav}</div>
            </div>
            <div class="mt-3 flex flex-wrap items-center gap-2">
                ${cat}
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">${escapeHtml(String(course.duration_minutes ?? 0))} min</span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">${escapeHtml(String(course.lesson_count ?? 0))} lessons</span>
            </div>
            <div class="mt-4 flex items-center justify-between gap-3">
                <div class="text-sm font-semibold text-slate-900">${escapeHtml(price)}</div>
                <a class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800" href="/app/courses/${course.id}">
                    Open
                </a>
            </div>
        </article>
    `;
}

async function hydrateHeaderAuth() {
    const authedEls = qsa('[data-auth-only="authed"]');
    const guestEls = qsa('[data-auth-only="guest"]');
    const token = getToken();

    if (token) {
        guestEls.forEach(hide);
        authedEls.forEach(show);
    } else {
        authedEls.forEach(hide);
        guestEls.forEach(show);
    }
}

async function ensureUserCached() {
    if (!getToken()) return null;
    const cached = getCachedUser();
    if (cached) return cached;
    try {
        const me = await api('/user');
        setCachedUser(me);
        return me;
    } catch {
        return null;
    }
}

function bindLogout() {
    const btn = qs('[data-logout]');
    if (!btn) return;
    btn.addEventListener('click', async () => {
        try {
            await api('/logout', { method: 'POST' });
        } catch {
            // ignore
        }
        clearToken();
        clearCachedUser();
        window.location.href = '/';
    });
}

function bindSearch() {
    const input = qs('[data-search-input]');
    if (!input) return;

    input.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const q = input.value.trim();
        if (!q) return;
        window.location.href = `/app/courses?q=${encodeURIComponent(q)}`;
    });
}

export async function initPages() {
    await hydrateHeaderAuth();
    bindLogout();
    bindSearch();

    const page = qs('input[data-page]')?.value || null;

    if (page === 'login') return initLogin();
    if (page === 'signup') return initSignup();
    if (page === 'forgot') return initForgot();
    if (page === 'otp') return initOtp();
    if (page === 'dashboard') return initDashboard();
    if (page === 'courses') return initCourses();
    if (page === 'course-detail') return initCourseDetail();
    if (page === 'my-courses') return initMyCourses();
    if (page === 'favorites') return initFavorites();
    if (page === 'account') return initAccount();
    if (page === 'notifications') return initNotifications();
    if (page === 'messages') return initMessages();
    if (page === 'checkout') return initCheckout();
    if (page === 'social-callback') return initSocialCallback();
}

async function initLogin() {
    const form = qs('[data-login-form]');
    const err = qs('[data-error]', form);
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        hide(err);
        const fd = new FormData(form);
        try {
            await login(fd.get('email'), fd.get('password'));
            window.location.href = '/app/dashboard';
        } catch (ex) {
            setText(err, ex.message);
            show(err);
        }
    });
}

async function initSignup() {
    const form = qs('[data-signup-form]');
    const err = qs('[data-error]', form);
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        hide(err);
        const fd = new FormData(form);
        const payload = {
            name: fd.get('name') || undefined,
            email: fd.get('email'),
            password: fd.get('password'),
            password_confirmation: fd.get('password_confirmation'),
            terms_accepted: !!fd.get('terms_accepted'),
        };
        try {
            await register(payload);
            window.location.href = '/app/dashboard';
        } catch (ex) {
            setText(err, ex.message);
            show(err);
        }
    });
}

async function initForgot() {
    const form = qs('[data-forgot-form]');
    const err = qs('[data-error]', form);
    const ok = qs('[data-success]', form);
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        hide(err);
        hide(ok);
        const fd = new FormData(form);
        try {
            const res = await api('/password/forgot', { method: 'POST', body: { email: fd.get('email') } });
            setText(ok, res?.message || 'Sent.');
            show(ok);
        } catch (ex) {
            setText(err, ex.message);
            show(err);
        }
    });
}

async function initOtp() {
    const sendForm = qs('[data-otp-send-form]');
    const verifyForm = qs('[data-otp-verify-form]');
    if (sendForm) {
        const err = qs('[data-error]', sendForm);
        const ok = qs('[data-success]', sendForm);
        sendForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hide(err);
            hide(ok);
            const fd = new FormData(sendForm);
            try {
                const res = await otpSend(fd.get('phone'));
                setText(ok, res?.message || 'Sent.');
                show(ok);
            } catch (ex) {
                setText(err, ex.message);
                show(err);
            }
        });
    }

    if (verifyForm) {
        const err = qs('[data-error]', verifyForm);
        verifyForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hide(err);
            const fd = new FormData(verifyForm);
            try {
                await otpVerify({
                    phone: fd.get('phone'),
                    code: fd.get('code'),
                    name: fd.get('name') || undefined,
                });
                window.location.href = '/app/dashboard';
            } catch (ex) {
                setText(err, ex.message);
                show(err);
            }
        });
    }
}

async function initDashboard() {
    if (!requireAuth()) return;
    await ensureUserCached();

    const greeting = qs('[data-dashboard-greeting]');
    const tagline = qs('[data-dashboard-tagline]');
    const today = qs('[data-today-minutes]');
    const featured = qs('[data-featured-courses]');
    const plan = qs('[data-learning-plan]');

    const data = await api('/dashboard');
    setText(greeting, `Hi, ${data?.greeting?.name ?? ''}`);
    setText(tagline, data?.greeting?.tagline ?? '');
    setText(today, String(data?.today_learning_minutes ?? 0));

    if (featured) {
        featured.innerHTML = (data?.featured_courses ?? []).map(renderCourseCard).join('') || `<div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">No featured courses.</div>`;
    }

    if (plan) {
        const items = data?.learning_plan ?? [];
        if (!items.length) {
            plan.innerHTML = `<div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">No enrollments yet.</div>`;
        } else {
            plan.innerHTML = items
                .map((en) => {
                    const c = en.course;
                    const pct = en.progress_percent ?? 0;
                    return `
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold">${escapeHtml(c?.title ?? '')}</div>
                                <div class="mt-1 text-xs text-slate-600">${escapeHtml(String(pct))}% • ${escapeHtml(String(en.completed_lessons_count ?? 0))}/${escapeHtml(String(en.total_lessons ?? 0))} lessons</div>
                            </div>
                            <a class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800" href="/app/courses/${c?.id}">Open</a>
                        </div>
                        <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-blue-600" style="width:${escapeHtml(String(pct))}%"></div>
                        </div>
                    </div>
                `;
                })
                .join('');
        }
    }

    const clockBtn = qs('[data-clock-in]');
    if (clockBtn) {
        clockBtn.addEventListener('click', async () => {
            await api('/me/learning-minutes', { method: 'POST', body: { minutes: 10 } });
            const stats = await api('/me/learning-stats');
            setText(today, String(stats?.learned_today_minutes ?? 0));
        });
    }
}

async function initCourses() {
    const grid = qs('[data-course-grid]');
    const categorySelect = qs('[data-category-select]');
    const loadMore = qs('[data-load-more]');

    let page = 1;
    let sort = 'all';
    let nextUrl = null;

    const params = new URLSearchParams(window.location.search);
    const q = params.get('q');

    async function loadCategories() {
        const cats = await api('/categories');
        if (!categorySelect) return;
        categorySelect.innerHTML = `<option value="">All</option>` + cats.map((c) => `<option value="${c.id}">${escapeHtml(c.name)}</option>`).join('');
    }

    async function loadCourses({ reset = false } = {}) {
        if (!grid) return;
        if (reset) {
            page = 1;
            nextUrl = null;
            grid.innerHTML = `<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">Loading…</div>`;
        }

        const body = {};
        if (sort && sort !== 'all') body.sort = sort;

        const catId = categorySelect?.value;
        if (catId) body.category_id = Number(catId);

        const min = Number(qs('[data-price-min]')?.value || 0);
        const maxRaw = qs('[data-price-max]')?.value;
        const max = maxRaw ? Number(maxRaw) : null;
        if (min) body.price_min_cents = min;
        if (max !== null && !Number.isNaN(max)) body.price_max_cents = max;

        if (q) {
            const data = await api(`/courses/search?q=${encodeURIComponent(q)}&per_page=15`);
            // search returns paginated resource collection by default; normalize
            const items = data?.data ?? data;
            grid.innerHTML = (items ?? []).map(renderCourseCard).join('') || `<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">No results.</div>`;
            hide(loadMore);
            return;
        }

        const data = await api(`/courses?${new URLSearchParams({ per_page: '10', page: String(page), ...(body.sort ? { sort: body.sort } : {}), ...(body.category_id ? { category_id: String(body.category_id) } : {}) }).toString()}`);

        const items = data?.data ?? [];
        nextUrl = data?.links?.next ?? null;

        if (reset) grid.innerHTML = '';
        grid.insertAdjacentHTML('beforeend', items.map(renderCourseCard).join('') || `<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">No courses.</div>`);

        if (nextUrl) show(loadMore);
        else hide(loadMore);
    }

    await loadCategories();
    await loadCourses({ reset: true });

    qsa('[data-sort]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            sort = btn.getAttribute('data-sort');
            await loadCourses({ reset: true });
        });
    });

    qs('[data-apply-filters]')?.addEventListener('click', async () => {
        await loadCourses({ reset: true });
    });

    loadMore?.addEventListener('click', async () => {
        if (!nextUrl) return;
        page += 1;
        await loadCourses({ reset: false });
    });
}

async function initCourseDetail() {
    const root = qs('[data-course-detail]');
    if (!root) return;

    const courseId = root.getAttribute('data-course-id');
    let selectedLesson = null;
    let course = null;

    const title = qs('[data-course-title]', root);
    const desc = qs('[data-course-description]', root);
    const cat = qs('[data-course-category]', root);
    const duration = qs('[data-course-duration]', root);
    const lessonsCount = qs('[data-course-lessons]', root);
    const lessonList = qs('[data-lesson-list]', root);
    const price = qs('[data-course-price]', root);
    const player = qs('[data-player-status]', root);
    const favoriteBtn = qs('[data-favorite-toggle]', root);

    course = await api(`/courses/${courseId}`);
    setText(title, course.title);
    setText(desc, course.description || '');
    setText(cat, course.category?.name ? `Category: ${course.category.name}` : '');
    setText(duration, `${course.duration_minutes ?? 0} min`);
    setText(lessonsCount, `${course.lesson_count ?? 0} lessons`);
    setText(price, course.price?.formatted ? `${course.price.formatted} ${course.price.currency}` : '');

    if (favoriteBtn) {
        favoriteBtn.textContent = course.is_favorited ? 'Unfavorite' : 'Favorite';
        favoriteBtn.addEventListener('click', async () => {
            if (!requireAuth()) return;
            if (course.is_favorited) {
                await api(`/favorites/${course.id}`, { method: 'DELETE' });
                course.is_favorited = false;
            } else {
                await api(`/favorites/${course.id}`, { method: 'POST' });
                course.is_favorited = true;
            }
            favoriteBtn.textContent = course.is_favorited ? 'Unfavorite' : 'Favorite';
        });
    }

    if (lessonList) {
        lessonList.innerHTML = (course.lessons ?? [])
            .map((l) => {
                const locked = l.is_locked;
                return `
                <button type="button" class="w-full rounded-2xl border border-slate-200 bg-white p-4 text-left hover:bg-slate-50" data-lesson-id="${l.id}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold">${escapeHtml(l.title)}</div>
                            <div class="mt-1 text-xs text-slate-600">${escapeHtml(String(l.duration_minutes ?? 0))} min ${locked ? '• Locked' : '• Unlocked'}</div>
                        </div>
                        <div class="text-xs font-semibold ${locked ? 'text-slate-500' : 'text-emerald-700'}">${locked ? '🔒' : '▶'}</div>
                    </div>
                </button>
            `;
            })
            .join('');

        qsa('[data-lesson-id]', lessonList).forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-lesson-id');
                selectedLesson = (course.lessons ?? []).find((l) => String(l.id) === String(id)) ?? null;
                setText(player, selectedLesson ? (selectedLesson.is_locked ? 'This lesson is locked.' : `Playing: ${selectedLesson.title}`) : 'Pick a lesson to start.');
            });
        });
    }

    qs('[data-buy-course]')?.addEventListener('click', () => {
        if (!requireAuth()) return;
        window.location.href = `/app/checkout/${course.id}`;
    });

    qs('[data-mark-watched]')?.addEventListener('click', async () => {
        if (!requireAuth()) return;
        if (!selectedLesson) return;
        await api(`/lessons/${selectedLesson.id}/progress`, { method: 'PATCH', body: { watched_seconds: 60 } });
        setText(player, `Saved +60s watched for: ${selectedLesson.title}`);
    });

    qs('[data-mark-complete]')?.addEventListener('click', async () => {
        if (!requireAuth()) return;
        if (!selectedLesson) return;
        await api(`/lessons/${selectedLesson.id}/progress`, { method: 'PATCH', body: { completed: true } });
        setText(player, `Marked completed: ${selectedLesson.title}`);
    });
}

async function initMyCourses() {
    if (!requireAuth()) return;
    const grid = qs('[data-my-courses-grid]');
    if (!grid) return;

    const data = await api('/me/courses');
    const items = data?.data ?? data ?? [];

    if (!items.length) {
        grid.innerHTML = `<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">No courses yet.</div>`;
        return;
    }

    grid.innerHTML = items
        .map((en) => {
            const c = en.course;
            const pct = en.progress_percent ?? 0;
            return `
            <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold">${escapeHtml(c?.title ?? '')}</div>
                        <div class="mt-1 text-xs text-slate-600">${escapeHtml(String(pct))}% complete</div>
                    </div>
                    <a class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800" href="/app/courses/${c?.id}">Open</a>
                </div>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-2 rounded-full bg-blue-600" style="width:${escapeHtml(String(pct))}%"></div>
                </div>
            </article>
        `;
        })
        .join('');
}

async function initFavorites() {
    if (!requireAuth()) return;
    const grid = qs('[data-favorites-grid]');
    if (!grid) return;

    const data = await api('/favorites');
    const items = data?.data ?? data ?? [];
    grid.innerHTML = items.map(renderCourseCard).join('') || `<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">No favorites yet.</div>`;
}

async function initAccount() {
    if (!requireAuth()) return;
    const me = await ensureUserCached();
    if (!me) return;

    const nameEl = qs('[data-user-name]');
    const emailEl = qs('[data-user-email]');
    const avatar = qs('[data-avatar]');
    setText(nameEl, me.name || '—');
    setText(emailEl, me.email || me.phone || '—');
    if (avatar) avatar.src = me.avatar_url || 'https://api.dicebear.com/9.x/initials/svg?seed=' + encodeURIComponent(me.name || 'Learner');

    const profileForm = qs('[data-profile-form]');
    if (profileForm) {
        profileForm.name.value = me.name || '';
        profileForm.avatar_url.value = me.avatar_url || '';

        const ok = qs('[data-success]', profileForm);
        const err = qs('[data-error]', profileForm);

        profileForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hide(ok);
            hide(err);
            const fd = new FormData(profileForm);
            try {
                const updated = await api('/user', { method: 'PATCH', body: { name: fd.get('name'), avatar_url: fd.get('avatar_url') || null } });
                setCachedUser(updated);
                setText(ok, 'Saved.');
                show(ok);
            } catch (ex) {
                setText(err, ex.message);
                show(err);
            }
        });
    }

    const pinForm = qs('[data-pin-form]');
    if (pinForm) {
        const ok = qs('[data-success]', pinForm);
        const err = qs('[data-error]', pinForm);
        pinForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hide(ok);
            hide(err);
            const fd = new FormData(pinForm);
            try {
                await api('/user/transaction-pin', {
                    method: 'POST',
                    body: { pin: fd.get('pin'), pin_confirmation: fd.get('pin_confirmation') },
                });
                setText(ok, 'PIN saved.');
                show(ok);
            } catch (ex) {
                setText(err, ex.message);
                show(err);
            }
        });
    }
}

async function initNotifications() {
    if (!requireAuth()) return;
    const list = qs('[data-notification-list]');
    const count = qs('[data-unread-count]');

    const unread = await api('/notifications/unread-count');
    setText(count, String(unread?.count ?? 0));

    const data = await api('/notifications');
    const items = data?.data ?? data ?? [];

    if (!items.length) {
        list.innerHTML = `<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">No notifications.</div>`;
        return;
    }

    list.innerHTML = items
        .map((n) => {
            const isUnread = !n.read_at;
            return `
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold">${escapeHtml(n.title || 'Notification')}</div>
                        <div class="mt-1 text-xs text-slate-600">${escapeHtml(n.body || '')}</div>
                    </div>
                    <button type="button" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold ${isUnread ? 'text-blue-700' : 'text-slate-600'} hover:bg-slate-50" data-mark-read="${n.id}">
                        ${isUnread ? 'Mark read' : 'Read'}
                    </button>
                </div>
            </div>
        `;
        })
        .join('');

    qsa('[data-mark-read]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-mark-read');
            await api(`/notifications/${id}/read`, { method: 'POST' });
            window.location.reload();
        });
    });
}

async function initMessages() {
    if (!requireAuth()) return;
    const conv = qs('[data-conversations]');
    const thread = qs('[data-thread]');
    const title = qs('[data-thread-title]');
    const subtitle = qs('[data-thread-subtitle]');

    const data = await api('/messages/conversations');
    const items = data?.data ?? data ?? [];

    if (!items.length) {
        conv.innerHTML = `<div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">No conversations yet.</div>`;
        return;
    }

    conv.innerHTML = items
        .map((t) => {
            const p = t.peer;
            return `
            <button type="button" class="w-full rounded-2xl border border-slate-200 bg-white p-4 text-left hover:bg-slate-50" data-peer="${p.id}">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold">${escapeHtml(p.name)}</div>
                        <div class="mt-1 text-xs text-slate-600">${escapeHtml(t.last_message?.body ?? '')}</div>
                    </div>
                    <div class="text-xs font-semibold text-slate-600">${t.unread_count ? `${t.unread_count} unread` : ''}</div>
                </div>
            </button>
        `;
        })
        .join('');

    qsa('[data-peer]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const peerId = btn.getAttribute('data-peer');
            const tdata = await api(`/messages/with/${peerId}`);
            setText(title, `Chat with ${tdata?.peer?.name ?? ''}`);
            setText(subtitle, `Peer #${peerId}`);
            const messages = tdata?.messages ?? [];
            thread.innerHTML = messages
                .map((m) => `<div class="mb-2 rounded-xl bg-white p-3 text-sm shadow-sm"><div>${escapeHtml(m.body)}</div></div>`)
                .join('');
        });
    });

    const sendForm = qs('[data-send-message-form]');
    if (sendForm) {
        const err = qs('[data-error]', sendForm);
        sendForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hide(err);
            const fd = new FormData(sendForm);
            try {
                await api('/messages', {
                    method: 'POST',
                    body: { recipient_id: Number(fd.get('recipient_id')), body: fd.get('body') },
                });
                sendForm.body.value = '';
            } catch (ex) {
                setText(err, ex.message);
                show(err);
            }
        });
    }
}

async function initCheckout() {
    if (!requireAuth()) return;
    const root = qs('[data-checkout]');
    if (!root) return;
    const courseId = root.getAttribute('data-course-id');

    const title = qs('[data-course-title]', root);
    const price = qs('[data-course-price]', root);
    const status = qs('[data-payment-status]', root);
    const startBtn = qs('[data-start-checkout]', root);
    const confirmForm = qs('[data-confirm-form]', root);
    const ok = qs('[data-success]', root);

    const course = await api(`/courses/${courseId}`);
    setText(title, course.title);
    setText(price, course.price?.formatted ? `${course.price.formatted} ${course.price.currency}` : '');

    let paymentId = null;

    startBtn?.addEventListener('click', async () => {
        setText(status, 'Starting…');
        const res = await api('/payments/checkout', { method: 'POST', body: { course_id: Number(courseId) } });
        paymentId = res.payment_id;
        setText(status, res.requires_pin ? 'Pending (PIN required)' : 'Pending');
        show(confirmForm);
    });

    if (confirmForm) {
        const err = qs('[data-error]', confirmForm);
        confirmForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hide(err);
            hide(ok);
            const fd = new FormData(confirmForm);
            try {
                const res = await api(`/payments/${paymentId}/confirm`, {
                    method: 'POST',
                    body: fd.get('transaction_pin') ? { transaction_pin: fd.get('transaction_pin') } : {},
                });
                setText(status, 'Paid');
                setText(ok, res?.message || 'Success');
                show(ok);
                hide(confirmForm);
            } catch (ex) {
                setText(err, ex.message);
                show(err);
            }
        });
    }
}

async function initSocialCallback() {
    const root = qs('[data-social-callback]');
    if (!root) return;
    const provider = root.getAttribute('data-provider');
    const status = qs('[data-status]', root);
    try {
        await socialCallback(provider);
        setText(status, 'Signed in. Redirecting…');
        window.location.href = '/app/dashboard';
    } catch (ex) {
        setText(status, ex.message);
    }
}

