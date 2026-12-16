@php
    $year = now()->year;
@endphp

<footer class="w-full px-4 pb-3 pt-2 bpms-footer">
    <style>
        .dark .bpms-footer .bpms-footer-card { background-color: rgb(17 24 39) !important; color: #e5e7eb !important; border-color: rgba(75,85,99,.6) !important; }
        .dark .bpms-footer .bpms-footer-card p, .dark .bpms-footer .bpms-footer-card span { color: inherit; }
    </style>

    <div class="bpms-footer-card w-full p-4 text-center rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wide" style="margin:0;color:#023E8A;">
            &copy; {{ $year }} <span style="color:#2563EB;">BPMS</span> | All Rights Reserved.
        </p>
        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400" style="margin:8px 0 0;">
            Developed by: <span style="font-weight:700;color:#023E8A;">Seid M.</span> <span class="ml-1">+251985192541</span>
        </p>
    </div>
</footer>
