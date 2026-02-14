<x-public-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="text-sm font-semibold text-emerald-700 dark:text-emerald-300">Selesai</div>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">Terima kasih</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-400">
                Jawaban Anda sudah tersimpan dan akan diproses oleh konselor.
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="text-sm font-bold text-slate-900 dark:text-white">Ringkasan</div>
            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Nama</div>
                    <div class="mt-1 text-sm font-extrabold text-slate-900 dark:text-white">{{ $ticket->full_name }}</div>
                </div>
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Status</div>
                    <div class="mt-1 text-sm font-extrabold text-slate-900 dark:text-white uppercase">{{ $ticket->status }}</div>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>

