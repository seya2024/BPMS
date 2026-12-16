<x-filament-panels::page.simple>
    <style>
        .fi-simple-layout { align-items: stretch !important; justify-content: stretch !important; padding: 0 !important; }
        .fi-simple-main-ctn { align-items: stretch !important; justify-content: stretch !important; padding: 0 !important; }
        .fi-simple-main, .fi-simple-page { width: 100% !important; max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .fi-simple-header { display: none !important; }
        .bpms-auth-wrap { min-height:100dvh; display:flex; align-items:center; justify-content:center; padding:40px 16px; background:linear-gradient(180deg,#EFF6FF 0%, #eaf2ff 45%, #f7faff 100%); }
        .bpms-auth-card { width:min(100%,460px); background:#fff; border:1px solid #bfdbfe; border-radius:20px; box-shadow:0 24px 60px rgba(37,99,235,.28),0 10px 28px rgba(2,62,138,.18); padding:32px; }
        .bpms-auth-card h2 { margin:0; font-size:1.7rem; font-weight:800; color:#0f172a; text-align:center; }
        .bpms-auth-card p { margin:10px 0 0; color:#64748b; text-align:center; font-size:.94rem; line-height:1.7; }
        .bpms-auth-form { margin-top:24px; }
        .bpms-auth-btn { width:100%; margin-top:16px; display:inline-flex; align-items:center; justify-content:center; border:0; border-radius:12px; background:#2563EB; color:#fff; padding:12px 16px; min-height:48px; font-size:.95rem; font-weight:700; cursor:pointer; }
        .bpms-auth-btn:hover { background:#1d4ed8; }
        .bpms-auth-link { margin-top:16px; text-align:center; }
        .bpms-auth-link a { color:#2563EB; font-weight:600; font-size:13px; text-decoration:none; }
    </style>

    <div class="bpms-auth-wrap">
        <div class="bpms-auth-card">
            <h2>Forgot password?</h2>
            <p>Enter your email address and we’ll send you a password reset link.</p>

            <div class="bpms-auth-form">
                <form wire:submit="request">
                    {{ $this->form }}

                    <button type="submit" class="bpms-auth-btn">
                        <span wire:loading.remove wire:target="request">Send reset link</span>
                        <span wire:loading wire:target="request">Sending...</span>
                    </button>
                </form>
            </div>

            <div class="bpms-auth-link">
                <a href="{{ filament()->getLoginUrl() }}">Back to login</a>
            </div>
        </div>
    </div>
</x-filament-panels::page.simple>
