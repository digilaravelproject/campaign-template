<style>
    :root,
    :host {
        --font-sans: "Plus Jakarta Sans", "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        --font-serif: "Plus Jakarta Sans", "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;

        --color-canvas: #0b111e;
        --color-surface: #131c2e;
        --color-ink: #f1f5f9;
        --color-ink-muted: #8b9bb4;
        --color-border-subtle: #23304a;
        --color-plum: #0ea5e9;
        --color-plum-dark: #0284c7;
        --color-plum-soft: #172a45;
        --color-gold: #4ade80;
        --color-gold-ink: #4ade80;
        --color-gold-soft: #132a2c;
    }

    body.admin-body,
    body.admin-body *,
    body.admin-body .font-serif {
        font-family: "Plus Jakarta Sans", "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
    }

    body.admin-body {
        background-color: #0b111e !important;
        background-image:
            radial-gradient(ellipse 75% 55% at 15% 0%, rgba(30, 58, 95, 0.45), transparent 65%),
            radial-gradient(ellipse 60% 45% at 90% 10%, rgba(14, 165, 233, 0.14), transparent 60%),
            radial-gradient(ellipse 50% 45% at 50% 100%, rgba(16, 185, 129, 0.06), transparent 65%) !important;
        background-attachment: fixed !important;
        color: #f1f5f9 !important;
        color-scheme: dark;
    }

    body.admin-body .bg-surface {
        background-color: rgba(19, 28, 46, 0.92) !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }

    body.admin-body .bg-white {
        background-color: #131c2e !important;
    }

    body.admin-body .bg-gray-50,
    body.admin-body .bg-slate-50,
    body.admin-body .bg-stone-50,
    body.admin-body .bg-stone-100,
    body.admin-body .bg-gray-100 {
        background-color: #182338 !important;
    }

    body.admin-body input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):not([type="file"]),
    body.admin-body select,
    body.admin-body textarea {
        background-color: #0e1626 !important;
        border-color: #273654 !important;
        color: #f1f5f9 !important;
    }

    body.admin-body select option {
        background-color: #131c2e;
        color: #f1f5f9;
    }

    body.admin-body .text-gray-900,
    body.admin-body .text-gray-800,
    body.admin-body .text-slate-900,
    body.admin-body .text-slate-800 {
        color: #f1f5f9 !important;
    }

    body.admin-body .text-gray-700,
    body.admin-body .text-gray-600,
    body.admin-body .text-slate-700,
    body.admin-body .text-slate-600 {
        color: #cbd5e1 !important;
    }

    body.admin-body .text-gray-500,
    body.admin-body .text-slate-500 {
        color: #8b9bb4 !important;
    }

    body.admin-body .bg-emerald-50 {
        background-color: rgba(16, 185, 129, 0.14) !important;
        border-color: rgba(52, 211, 153, 0.28) !important;
    }
    body.admin-body .text-emerald-700,
    body.admin-body .text-emerald-800,
    body.admin-body .text-emerald-900 {
        color: #6ee7b7 !important;
    }

    body.admin-body .bg-amber-50,
    body.admin-body .bg-amber-100 {
        background-color: rgba(245, 158, 11, 0.14) !important;
        border-color: rgba(251, 191, 36, 0.28) !important;
    }
    body.admin-body .text-amber-700,
    body.admin-body .text-amber-800,
    body.admin-body .text-amber-900 {
        color: #fcd34d !important;
    }

    body.admin-body .bg-sky-50,
    body.admin-body .bg-sky-100 {
        background-color: rgba(14, 165, 233, 0.15) !important;
        border-color: rgba(56, 189, 248, 0.3) !important;
    }
    body.admin-body .text-sky-700,
    body.admin-body .text-sky-800 {
        color: #7dd3fc !important;
    }

    body.admin-body .bg-rose-50,
    body.admin-body .bg-rose-100 {
        background-color: rgba(244, 63, 94, 0.15) !important;
        border-color: rgba(251, 113, 133, 0.3) !important;
    }
    body.admin-body .text-rose-700,
    body.admin-body .text-rose-800,
    body.admin-body .text-rose-900 {
        color: #fda4af !important;
    }

    body.admin-body input[type="checkbox"]:not(.tsb-raw-checkbox) {
        background-color: #1e293b !important;
        border-color: #334155 !important;
    }

    body.admin-body input[type="checkbox"]:not(.tsb-raw-checkbox):checked {
        background-color: #0ea5e9 !important;
        border-color: #0ea5e9 !important;
    }
</style>
