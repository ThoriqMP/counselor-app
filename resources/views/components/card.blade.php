<div {{ $attributes->merge(['class' => 'group rounded-2xl bg-white dark:bg-slate-800 shadow-sm border border-slate-200 dark:border-slate-700 hover:shadow-md transition p-4 transition-colors duration-300']) }}>
    @if(isset($title))
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-2">{{ $title }}</h3>
    @endif
    <div class="text-sm text-slate-600 dark:text-slate-400">
        {{ $slot }}
    </div>
    @if(isset($actions))
        <div class="mt-4 flex items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
