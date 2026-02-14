<x-admin-layout>
    <x-slot name="header">Detail Tiket</x-slot>

    @php
        $publicUrl = $ticket->access_token ? route('ticket.onboard', $ticket->access_token) : null;
        $copyText = $publicUrl ? "Link: {$publicUrl}\nKode: {$ticket->access_code}" : null;
    @endphp

    <div class="max-w-4xl mx-auto space-y-6">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 dark:bg-emerald-900/20 dark:border-emerald-900/40 p-4 text-emerald-700 dark:text-emerald-300 font-bold">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">User</div>
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ $ticket->full_name }}</div>
                    <div class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        Lahir {{ $ticket->birth_date->format('d M Y') }}
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Status</div>
                    <div class="text-sm font-bold text-slate-900 dark:text-white uppercase">{{ $ticket->status }}</div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Paket Instrumen</div>
                    <div class="mt-1 text-sm font-bold text-slate-900 dark:text-white">{{ $ticket->instrument?->name ?? '-' }}</div>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Kode Akses</div>
                    <div class="mt-1 text-xl font-extrabold text-slate-900 dark:text-white">{{ $ticket->access_code ?? '-' }}</div>
                </div>
            </div>

            <div class="mt-4 p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                <div class="text-xs text-slate-500 dark:text-slate-400">Link Tiket</div>
                <div class="mt-1 text-sm font-semibold text-slate-900 dark:text-white break-all">{{ $publicUrl ?? '-' }}</div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <a href="{{ route('counselor.tickets.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-bold transition-all">
                    Kembali
                </a>
                @if($copyText)
                    <button type="button" id="copyBtn" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 font-bold transition-all" data-copy-text="{{ $copyText }}">
                        Salin Link & Kode
                    </button>
                    <a href="{{ $publicUrl }}" target="_blank" rel="noreferrer" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl shadow-lg shadow-teal-500/20 font-bold transition-all">
                        Buka Link
                    </a>
                @else
                    <a href="{{ route('counselor.tickets.instrument', $ticket->id) }}" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl shadow-lg shadow-amber-500/20 font-bold transition-all">
                        Pilih Instrumen
                    </a>
                @endif
            </div>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('copyBtn');
            if (!btn) return;
            btn.addEventListener('click', async () => {
                const text = btn.dataset.copyText || '';
                try {
                    await navigator.clipboard.writeText(text);
                    btn.textContent = 'Tersalin';
                    setTimeout(() => (btn.textContent = 'Salin Link & Kode'), 1300);
                } catch (e) {
                    btn.textContent = 'Gagal menyalin';
                    setTimeout(() => (btn.textContent = 'Salin Link & Kode'), 1300);
                }
            });
        })();
    </script>
</x-admin-layout>

