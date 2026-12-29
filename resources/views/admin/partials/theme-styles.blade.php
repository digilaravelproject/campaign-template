<style>
    :root,
    :host {
        --font-sans: "Plus Jakarta Sans", "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        --font-serif: "Plus Jakarta Sans", "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;

        --color-canvas: #0b111e;
        --color-surface: #131c2e;
        --color-ink: #f1f5f9;
        --color-ink-muted: #94a3b8;
        --color-border-subtle: #23304a;
        --color-plum: #0ea5e9;
        --color-plum-dark: #0284c7;
        --color-plum-soft: #172a45;
        --color-gold: #4ade80;
        --color-gold-ink: #4ade80;
        --color-gold-soft: #132a2c;
    }

    html body.admin-body,
    html body.admin-body *,
    html body.admin-body .font-serif {
        font-family: "Plus Jakarta Sans", "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
    }

    html body.admin-body {
        background-color: #0b111e !important;
        background-image:
            radial-gradient(ellipse 75% 55% at 15% 0%, rgba(30, 58, 95, 0.45), transparent 65%),
            radial-gradient(ellipse 60% 45% at 90% 10%, rgba(14, 165, 233, 0.14), transparent 60%),
            radial-gradient(ellipse 50% 45% at 50% 100%, rgba(16, 185, 129, 0.06), transparent 65%) !important;
        background-attachment: fixed !important;
        color: #f1f5f9 !important;
        color-scheme: dark;
    }

    html body.admin-body .bg-surface {
        background-color: rgba(19, 28, 46, 0.92) !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }

    /* Override compiled light-mode .bg-white and opacity variants */
    html body.admin-body .bg-white,
    html body.admin-body [class*="bg-white/"] {
        background-color: #131c2e !important;
    }

    html body.admin-body .bg-gray-50,
    html body.admin-body .bg-slate-50,
    html body.admin-body .bg-stone-50,
    html body.admin-body .bg-stone-100,
    html body.admin-body .bg-gray-100,
    html body.admin-body [class*="bg-canvas"] {
        background-color: #0f172a !important;
    }

    /* Inputs, Selects, Textareas, Placeholders, Autofill (matching #0f172a / #23304a) */
    html body.admin-body input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):not([type="file"]),
    html body.admin-body input.bg-white,
    html body.admin-body select,
    html body.admin-body select.bg-white,
    html body.admin-body textarea,
    html body.admin-body textarea.bg-white {
        background-color: #0f172a !important;
        border-color: #23304a !important;
        color: #e2e8f0 !important;
    }

    html body.admin-body input::placeholder,
    html body.admin-body textarea::placeholder {
        color: #94a3b8 !important;
        opacity: 1 !important;
    }

    html body.admin-body input:-webkit-autofill,
    html body.admin-body input:-webkit-autofill:hover,
    html body.admin-body input:-webkit-autofill:focus {
        -webkit-text-fill-color: #e2e8f0 !important;
        -webkit-box-shadow: 0 0 0px 1000px #0f172a inset !important;
        transition: background-color 5000s ease-in-out 0s;
    }

    html body.admin-body select option {
        background-color: #131c2e !important;
        color: #e2e8f0 !important;
    }

    /* Custom Select (.tsb-custom-select) dropdown trigger & menu */
    html body.admin-body .tsb-custom-select > button,
    html body.admin-body .tsb-custom-select > button.bg-white {
        background-color: #0f172a !important;
        border-color: #23304a !important;
        color: #e2e8f0 !important;
    }

    html body.admin-body .tsb-custom-select .tsb-dd-menu {
        background-color: #131c2e !important;
        border-color: #2c3d5e !important;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.55) !important;
    }

    html body.admin-body .tsb-custom-select .tsb-dd-menu button[role="option"] {
        color: #e2e8f0 !important;
    }

    html body.admin-body .tsb-custom-select .tsb-dd-menu button[role="option"]:hover {
        background-color: #1e293b !important;
        color: #ffffff !important;
    }

    html body.admin-body .tsb-custom-select .tsb-dd-menu button[role="option"][aria-selected="true"] {
        background-color: #172a45 !important;
        color: #38bdf8 !important;
    }

    /* Text contrast fixes */
    html body.admin-body .text-gray-900,
    html body.admin-body .text-gray-800,
    html body.admin-body .text-slate-900,
    html body.admin-body .text-slate-800 {
        color: #f1f5f9 !important;
    }

    html body.admin-body .text-gray-700,
    html body.admin-body .text-gray-600,
    html body.admin-body .text-slate-700,
    html body.admin-body .text-slate-600 {
        color: #cbd5e1 !important;
    }

    html body.admin-body .text-gray-500,
    html body.admin-body .text-slate-500 {
        color: #94a3b8 !important;
    }

    /* Dark-adapted status badges, buttons & alerts (including opacity variants like /60) */
    html body.admin-body .bg-emerald-50,
    html body.admin-body [class*="bg-emerald-50/"],
    html body.admin-body .bg-emerald-100 {
        background-color: rgba(16, 185, 129, 0.16) !important;
        border-color: rgba(52, 211, 153, 0.32) !important;
    }
    html body.admin-body .text-emerald-700,
    html body.admin-body .text-emerald-800,
    html body.admin-body .text-emerald-900 {
        color: #6ee7b7 !important;
    }

    html body.admin-body .bg-amber-50,
    html body.admin-body [class*="bg-amber-50/"],
    html body.admin-body .bg-amber-100 {
        background-color: rgba(245, 158, 11, 0.16) !important;
        border-color: rgba(251, 191, 36, 0.32) !important;
    }
    html body.admin-body .text-amber-700,
    html body.admin-body .text-amber-800,
    html body.admin-body .text-amber-900 {
        color: #fcd34d !important;
    }

    html body.admin-body .bg-sky-50,
    html body.admin-body [class*="bg-sky-50/"],
    html body.admin-body .bg-sky-100 {
        background-color: rgba(14, 165, 233, 0.18) !important;
        border-color: rgba(56, 189, 248, 0.35) !important;
    }
    html body.admin-body .text-sky-700,
    html body.admin-body .text-sky-800 {
        color: #7dd3fc !important;
    }

    html body.admin-body .bg-rose-50,
    html body.admin-body [class*="bg-rose-50/"],
    html body.admin-body .bg-rose-100 {
        background-color: rgba(244, 63, 94, 0.18) !important;
        border-color: rgba(251, 113, 133, 0.35) !important;
    }
    html body.admin-body .text-rose-700,
    html body.admin-body .text-rose-800,
    html body.admin-body .text-rose-900 {
        color: #fda4af !important;
    }

    html body.admin-body input[type="checkbox"]:not(.tsb-raw-checkbox) {
        background-color: #1e293b !important;
        border-color: #334155 !important;
    }

    html body.admin-body input[type="checkbox"]:not(.tsb-raw-checkbox):checked {
        background-color: #0ea5e9 !important;
        border-color: #0ea5e9 !important;
    }
</style>
