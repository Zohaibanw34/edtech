export function qs(sel, root = document) {
    return root.querySelector(sel);
}

export function qsa(sel, root = document) {
    return Array.from(root.querySelectorAll(sel));
}

export function show(el) {
    if (!el) return;
    el.classList.remove('hidden');
}

export function hide(el) {
    if (!el) return;
    el.classList.add('hidden');
}

export function setText(el, text) {
    if (!el) return;
    el.textContent = text ?? '';
}

export function escapeHtml(s) {
    return String(s ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

