<x-public-layout>
    <div class="max-w-xl mx-auto space-y-6">
        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Masuk Asesmen</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-400">
                Masukkan kode akses yang diberikan oleh konselor.
            </p>
        </div>

        <form method="POST" action="{{ route('ticket.submit') }}" class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700 space-y-4">
            @csrf
            <div class="space-y-2">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Kode Akses</label>
                <input name="access_code" value="{{ old('access_code') }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500 shadow-sm transition-all px-4 py-3" placeholder="MB-2026-XXXX" required>
                @error('access_code')
                    <div class="text-sm text-red-600 dark:text-red-400 font-medium">{{ $message }}</div>
                @enderror
            </div>
            <button class="w-full px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl shadow-lg shadow-teal-500/20 font-bold transition-all">
                Lanjut
            </button>
        </form>
    </div>
</x-public-layout>

