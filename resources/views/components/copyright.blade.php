@php
    $year = now()->year;
@endphp

<footer class="w-full px-4 pb-3 pt-2 bpms-footer">
    <style>
        .dark .bpms-footer .bpms-footer-card { background-color: rgb(17 24 39) !important; color: #e5e7eb !important; border-color: rgba(75,85,99,.6) !important; }
        .dark .bpms-footer .bpms-footer-card p, .dark .bpms-footer .bpms-footer-card summary, .dark .bpms-footer .bpms-footer-card span { color: inherit; }
    </style>

    <div class="bpms-footer-card w-full p-4 text-center rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
        <details>
            <summary class="cursor-pointer list-none text-xs font-bold text-gray-500 dark:text-white">
                <u>What is BPMS?</u> - Branch Performance Management System. <span style="color:#2563EB;">Read more...</span>
            </summary>
            <p class="mt-3 mx-auto max-w-5xl text-xs leading-6 text-gray-600 dark:text-gray-300" style="margin-bottom:0;">
                BPMS (Branch Performance Management System) is a centralized platform for planning, tracking, and evaluating branch performance. It helps teams manage KPIs, monitor daily business activities, align targets across districts and branches, and support data-driven decisions for better operational results and accountability.
            </p>
        </details>

        <div style="margin-top:10px;padding-top:10px;border-top:1px solid #e5e7eb;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
            <p class="text-xs font-bold uppercase tracking-wide" style="margin:0;color:#023E8A;">
                &copy; {{ $year }} <span style="color:#2563EB;">BPMS</span> | All Rights Reserved.
            </p>
            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400" style="margin:0;">
                Developed by: <span style="font-weight:700;color:#023E8A;">Seid M.</span> <span class="ml-1">+251985192541</span>
            </p>
        </div>
    </div>
</footer>
