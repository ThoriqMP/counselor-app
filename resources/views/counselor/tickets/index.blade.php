<x-admin-layout>
    <x-slot name="header">Tiket Asesmen</x-slot>

    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('counselor.tickets.create') }}" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-bold shadow-lg shadow-teal-500/20 transition-all">
            Buat Tiket
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        @foreach($tickets as $t)
            @php
                $badge = match($t->status) {
                    'draft' => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200',
                    'pending' => 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
                    'in_progress' => 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
                    'completed' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300',
                    default => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200',
                };
                $link = $t->access_token ? route('ticket.onboard', $t->access_token) : '';
            @endphp
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-6 flex flex-col hover:shadow-lg transition-all duration-300">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white line-clamp-2">{{ $t->full_name }}</h3>
                    <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $badge }}">{{ strtoupper($t->status) }}</span>
                </div>

                <div class="mt-2 text-sm text-slate-600 dark:text-slate-400 line-clamp-2">
                    {{ $t->instrument?->name ?? 'Belum memilih instrumen' }}
                </div>

                <div class="mt-4 space-y-2 text-xs text-slate-500 dark:text-slate-400">
                    <div>Kode Akses: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $t->access_code ?? '-' }}</span></div>
                    <div class="truncate">Link: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $link ?: '-' }}</span></div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-700 grid grid-cols-2 gap-2">
                    <a href="{{ route('counselor.tickets.show', $t->id) }}" class="col-span-2 flex items-center justify-center py-2 px-3 bg-slate-900 hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-lg text-sm font-bold transition-colors">
                        Detail
                    </a>

                    @if($t->access_code && $t->access_token)
                        <button type="button" class="copyBtn flex items-center justify-center py-2 px-3 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/35 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-bold transition-colors"
                            data-copy-text="Link: {{ $link }}&#10;Kode: {{ $t->access_code }}">
                            Salin
                        </button>
                        <a href="{{ $link }}" target="_blank" rel="noreferrer" class="flex items-center justify-center py-2 px-3 bg-teal-50 hover:bg-teal-100 dark:bg-teal-900/20 dark:hover:bg-teal-900/35 text-teal-700 dark:text-teal-300 rounded-lg text-sm font-bold transition-colors">
                            Buka
                        </a>
                    @else
                        <a href="{{ route('counselor.tickets.instrument', $t->id) }}" class="col-span-2 flex items-center justify-center py-2 px-3 bg-amber-50 hover:bg-amber-100 dark:bg-amber-900/20 dark:hover:bg-amber-900/35 text-amber-700 dark:text-amber-300 rounded-lg text-sm font-bold transition-colors">
                            Pilih Instrumen
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $tickets->withQueryString()->links() }}
    </div>

    <script>
        (function () {
            document.querySelectorAll('.copyBtn').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const text = btn.dataset.copyText || '';
                    try {
                        await navigator.clipboard.writeText(text);
                        btn.textContent = 'Tersalin';
                        setTimeout(() => (btn.textContent = 'Salin'), 1200);
                    } catch (e) {
                        btn.textContent = 'Gagal';
                        setTimeout(() => (btn.textContent = 'Salin'), 1200);
                    }
                });
            });
        })();
    </script>
</x-admin-layout>

