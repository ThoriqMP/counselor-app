<x-admin-layout>
    <x-slot name="header">Asesmen Saya</x-slot>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        @foreach($registrations as $r)
            @php
                $statusLabel = match($r->status) {
                    'pending' => 'Belum Mulai',
                    'in_progress' => 'Sedang Dikerjakan',
                    'completed' => 'Selesai',
                    'escalated' => 'Diteskalasi',
                    default => ucfirst(str_replace('_', ' ', $r->status)),
                };
                $statusColor = match($r->status) {
                    'completed' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300',
                    'in_progress' => 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
                    'escalated' => 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
                    default => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200',
                };
                $primaryUrl = $r->status === 'completed'
                    ? route('user.assessments.show', $r->id)
                    : route('user.assessments.start', $r->id);
                $primaryLabel = $r->status === 'completed' ? 'Lihat Hasil' : 'Mulai';
            @endphp
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-6 flex flex-col hover:shadow-lg transition-all duration-300">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white line-clamp-2">{{ $r->instrument->name }}</h3>
                    <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $statusColor }}">{{ $statusLabel }}</span>
                </div>
                <p class="mt-2 text-slate-600 dark:text-slate-400 text-sm line-clamp-3">{{ $r->instrument->description }}</p>
                <div class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                    Konselor: <span class="font-medium text-slate-700 dark:text-slate-300">{{ $r->counselor?->name ?? '-' }}</span>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-700">
                    <a href="{{ $primaryUrl }}" class="w-full flex items-center justify-center py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 font-bold transition-all">
                        {{ $primaryLabel }}
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $registrations->links() }}
    </div>
</x-admin-layout>

