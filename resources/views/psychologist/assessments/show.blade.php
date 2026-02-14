<x-admin-layout>
    <x-slot name="header">Detail Asesmen</x-slot>

    @php
        $total = $ticket->total_score ?? 0;
        $max = $ticket->max_score ?? 0;
        $percent10 = $max > 0 ? (int) ceil(($total / $max) * 10) : 0;
        $warna = $interpretasi['warna'] ?? 'hijau';
        $warnaKartu = match($warna) {
            'merah' => 'bg-red-50 border-red-200 dark:bg-red-900/20 dark:border-red-800/40',
            'kuning' => 'bg-amber-50 border-amber-200 dark:bg-amber-900/20 dark:border-amber-800/40',
            default => 'bg-emerald-50 border-emerald-200 dark:bg-emerald-900/20 dark:border-emerald-800/40',
        };
        $warnaJudul = match($warna) {
            'merah' => 'text-red-700 dark:text-red-300',
            'kuning' => 'text-amber-700 dark:text-amber-300',
            default => 'text-emerald-700 dark:text-emerald-300',
        };
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Client Info Card -->
                <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Klien</div>
                            <div class="text-xl font-bold text-slate-900 dark:text-white">{{ $ticket->full_name }}</div>
                            @if($ticket->jenis_kelamin)
                                <div class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                    {{ $ticket->jenis_kelamin === 'laki_laki' ? 'Laki-laki' : 'Perempuan' }}
                                </div>
                            @endif
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Status</div>
                            <div class="text-sm font-semibold text-slate-900 dark:text-white capitalize">{{ str_replace('_', ' ', $ticket->status) }}</div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-end justify-between">
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Skor Total</div>
                            <div class="text-4xl font-bold text-slate-900 dark:text-white">{{ $total }}</div>
                        </div>
                        <div class="text-right text-sm text-slate-600 dark:text-slate-400">Maks: {{ $max }}</div>
                    </div>

                    <div class="mt-4 grid grid-cols-10 gap-1">
                        @for($i = 1; $i <= 10; $i++)
                            <div class="h-2 rounded-full {{ $i <= $percent10 ? 'bg-teal-600' : 'bg-slate-200 dark:bg-slate-700' }}"></div>
                        @endfor
                    </div>
                </div>

                <!-- Answers Card -->
                <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                    <div class="text-lg font-bold text-slate-900 dark:text-white mb-6">Detail Jawaban</div>
                    <div class="space-y-4">
                        @foreach($ticket->answers as $index => $answer)
                            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 transition-all hover:border-slate-300 dark:hover:border-slate-600">
                                <div class="flex gap-4">
                                    <span class="flex-none flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 text-sm font-bold">
                                        {{ $loop->iteration }}
                                    </span>
                                    <div class="flex-1">
                                        <div class="text-sm font-medium text-slate-900 dark:text-white leading-relaxed">
                                            {{ $answer->question->content }}
                                        </div>
                                        <div class="mt-3 p-3 rounded-lg bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
                                            <div class="text-xs text-slate-400 mb-1">Jawaban:</div>
                                            <div class="text-sm text-slate-700 dark:text-slate-300 font-medium">
                                                @if($answer->question->type === 'essay')
                                                    {{ $answer->value_text ?? '-' }}
                                                @else
                                                    {{ $answer->option->label ?? '-' }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- AHP Interpretation Card -->
                <div class="shadow-sm sm:rounded-2xl p-6 border {{ $warnaKartu }}">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Interpretasi Sistem (AHP)</div>
                    <div class="mt-1 text-lg font-extrabold {{ $warnaJudul }}">
                        {{ $interpretasi['kategori'] ?? '-' }}
                    </div>
                    <div class="mt-3 text-sm text-slate-700 dark:text-slate-200">
                        {{ $interpretasi['ringkasan'] ?? 'Hasil belum tersedia.' }}
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="p-3 rounded-xl bg-white/70 dark:bg-slate-900/40 border border-white/50 dark:border-slate-700/50">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Skor AHP</div>
                            <div class="mt-1 text-lg font-extrabold text-slate-900 dark:text-white">{{ $interpretasi['nilai_ahp'] ?? 0 }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-white/70 dark:bg-slate-900/40 border border-white/50 dark:border-slate-700/50">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Persentase</div>
                            <div class="mt-1 text-lg font-extrabold text-slate-900 dark:text-white">{{ isset($interpretasi['persentase']) ? (int) round($interpretasi['persentase'] * 100) : 0 }}%</div>
                        </div>
                    </div>
                </div>

                <!-- Counseling Points Card -->
                <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                    <div class="text-lg font-bold text-slate-900 dark:text-white">Poin Konseling</div>
                    <form method="POST" action="{{ route('psychologist.assessments.points.store', $ticket->id) }}" class="mt-4 space-y-3">
                        @csrf
                        <textarea name="point_text" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" rows="3" placeholder="Tambahkan poin panduan intervensi..." required></textarea>
                        <div class="flex items-center gap-3">
                            <select name="priority" class="flex-1 rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all px-3 py-2.5">
                                <option value="low">Prioritas Rendah</option>
                                <option value="medium" selected>Prioritas Sedang</option>
                                <option value="high">Prioritas Tinggi</option>
                            </select>
                            <button class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 font-bold transition-all">
                                Tambah
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 space-y-3">
                        @forelse($ticket->counselingPoints as $p)
                            @php
                                $prio = match($p->priority) {
                                    'high' => 'bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300',
                                    'low' => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200',
                                    default => 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
                                };
                            @endphp
                            <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="text-sm font-medium text-slate-900 dark:text-white">{{ $p->point_text }}</div>
                                    <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $prio }}">{{ ucfirst($p->priority) }}</span>
                                </div>
                                <div class="mt-2 text-xs {{ $p->is_completed ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400' }}">
                                    {{ $p->is_completed ? 'Sudah dicentang oleh konselor' : 'Belum dicentang oleh konselor' }}
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6 text-slate-400 text-sm">Belum ada poin konseling.</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('psychologist.assessments.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium transition-all">
                Kembali
            </a>
        </div>
    </div>
</x-admin-layout>
