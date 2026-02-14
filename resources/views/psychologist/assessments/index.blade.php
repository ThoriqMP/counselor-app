<x-admin-layout>
    <x-slot name="header">Daftar Asesmen</x-slot>

    @if($tickets->isEmpty())
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <div class="bg-slate-50 dark:bg-slate-800 rounded-full p-6 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-slate-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Belum ada asesmen selesai</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400 max-w-sm">
                Belum ada data asesmen yang diselesaikan oleh klien. Data akan muncul di sini setelah klien menyelesaikan asesmen.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
            @foreach($tickets as $t)
                @php
                    $score = $t->total_score;
                    $max = $t->max_score;
                    $badge = 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300';
                    $badgeLabel = 'Selesai';
                    
                    // Cek apakah sudah ada poin konseling
                    $hasPoints = $t->counselingPoints->count() > 0;
                    
                    // Cek apakah ini eskalasi
                    $isEscalated = $t->escalation()->exists();
                @endphp
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5 flex flex-col hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
                    
                    @if($isEscalated)
                        <div class="absolute top-0 right-0 w-16 h-16 overflow-hidden pointer-events-none">
                            <div class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold px-4 py-1 rotate-45 translate-x-[18px] translate-y-[6px] shadow-sm">
                                URGENT
                            </div>
                        </div>
                    @endif

                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="min-w-0 flex-1">
                            <div class="text-base font-bold text-slate-900 dark:text-white truncate" title="{{ $t->full_name }}">{{ $t->full_name }}</div>
                            <div class="mt-0.5 text-xs text-slate-500 dark:text-slate-400 truncate">{{ $t->instrument?->name ?? '-' }}</div>
                            @if($t->jenis_kelamin)
                                <div class="mt-0.5 text-[10px] uppercase tracking-wider font-semibold text-slate-400">{{ $t->jenis_kelamin === 'laki_laki' ? 'Laki-laki' : 'Perempuan' }}</div>
                            @endif
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $badge }}">{{ $badgeLabel }}</span>
                            @if($hasPoints)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                    {{ $t->counselingPoints->count() }} Poin
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-auto pt-4 flex items-end justify-between border-t border-gray-50 dark:border-slate-700/50">
                        <div>
                            <div class="text-[10px] font-medium text-slate-400 uppercase tracking-wider">Skor Total</div>
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl font-bold text-slate-900 dark:text-white">{{ $score ?? 0 }}</span>
                                <span class="text-xs text-slate-400 font-medium">/ {{ $max ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                             <div class="text-[10px] font-medium text-slate-400 uppercase tracking-wider">Tanggal</div>
                             <div class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                {{ $t->completed_at ? $t->completed_at->format('d M Y') : '-' }}
                             </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('psychologist.assessments.show', $t->id) }}" class="group-hover:translate-y-0 translate-y-1 opacity-90 group-hover:opacity-100 w-full flex items-center justify-center py-2.5 px-3 bg-slate-900 hover:bg-blue-600 dark:bg-slate-700 dark:hover:bg-blue-600 text-white rounded-xl shadow-lg shadow-slate-900/10 font-bold transition-all duration-300 text-sm">
                            <span>Tinjau & Beri Poin</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 ml-2 opacity-60 group-hover:translate-x-1 transition-transform">
                                <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $tickets->links() }}
        </div>
    @endif
</x-admin-layout>
