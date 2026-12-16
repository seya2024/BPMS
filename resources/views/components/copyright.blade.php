@php
    $year = now()->year;
@endphp

<div class="fi-copyright w-full px-4" style="text-align:center;margin-top:3rem;padding-top:1.5rem;padding-bottom:1.5rem;">
    <p class="text-xs text-gray-500 dark:text-gray-400" style="text-align:center;margin:0 auto;">
        &copy; {{ $year }} {{ config('app.name', 'BPMS') }}. All rights reserved.
    </p>
</div>
