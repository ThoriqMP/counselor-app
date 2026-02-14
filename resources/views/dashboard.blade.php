<x-admin-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="bg-white/70 dark:bg-slate-800/50 backdrop-blur-xl border border-white/20 dark:border-slate-700/50 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-white">
            {{ __("You're logged in!") }}
        </div>
    </div>
</x-admin-layout>
