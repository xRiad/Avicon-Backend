@props(['label', 'icon'])

<div style="background:#fff;padding:18px 20px;border-radius:14px;box-shadow:0 1px 4px rgba(227,39,39,0.04);border:1px solid #f3f3f3;display:flex;align-items:flex-start;margin-bottom:18px;">
    <div style="background:#ffeaea;padding:10px;border-radius:12px;margin-right:16px;">
        @if ($icon === 'user')
            <svg width="22" height="22" fill="none" stroke="#e53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="12" cy="7" r="4" />
                <path d="M5.5 21a8.38 8.38 0 0 1 13 0" />
            </svg>
        @elseif ($icon === 'mail')
            <svg width="22" height="22" fill="none" stroke="#e53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <polyline points="3 7 12 13 21 7" />
            </svg>
        @elseif ($icon === 'phone')
            <svg width="22" height="22" fill="none" stroke="#e53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M22 16.92V21a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.13A19.5 19.5 0 0 1 3.12 8.82 19.79 19.79 0 0 1 0 0.18 2 2 0 0 1 2 0h4.09a2 2 0 0 1 2 1.72c.12 1.1.45 2.16.98 3.12a2 2 0 0 1-.45 2.18l-1.27 1.27a16 16 0 0 0 6.88 6.88l1.27-1.27a2 2 0 0 1 2.18-.45c.96.53 2.02.86 3.12.98a2 2 0 0 1 1.72 2z"/>
            </svg>
        @elseif ($icon === 'message')
            <svg width="22" height="22" fill="none" stroke="#e53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            </svg>
        @elseif ($icon === 'file')
            <svg width="22" height="22" fill="none" stroke="#e53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
            </svg>
        @endif
    </div>
    <div>
        <div style="font-size:0.9rem;font-weight:700;color:#d32f2f;text-transform:uppercase;letter-spacing:1px;margin-bottom:2px;">
            {{ $label }}
        </div>
        <div style="font-size:1.08rem;color:#222;font-weight:500;">
            {{ $slot }}
        </div>
    </div>
</div>
