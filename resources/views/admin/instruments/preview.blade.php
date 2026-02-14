<x-admin-layout>
    <x-slot name="header">Preview Instrumen</x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $instrument->name }}</h2>
                    <p class="mt-1 text-slate-600 dark:text-slate-400">{{ $instrument->description }}</p>
                </div>
                <div class="text-right">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Jumlah Soal</div>
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ $questions->count() }}</div>
                </div>
            </div>
        </div>

        @if($questions->isEmpty())
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700 text-slate-600 dark:text-slate-400">
                Instrumen belum memiliki soal aktif.
            </div>
        @else
            @php
                $first = $questions->first();
            @endphp

            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <div class="flex items-center justify-between gap-4">
                    <div class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Contoh Tampilan (Soal 1 dari {{ $questions->count() }})
                    </div>
                    <div class="w-40 bg-slate-200 dark:bg-slate-700 rounded-full h-2 overflow-hidden">
                        <div class="h-2 bg-teal-600 rounded-full w-10"></div>
                    </div>
                </div>

                <div class="mt-6">
                    <div class="text-sm text-slate-500 dark:text-slate-400 mb-2">Pertanyaan</div>
                    <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $first->content }}</div>
                </div>

                <div class="mt-6 space-y-3">
                    @if($first->type === 'essay')
                        <textarea disabled class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" rows="4" placeholder="Jawaban user akan ditulis di sini..."></textarea>
                    @else
                        @foreach($first->choices as $opt)
                            <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                                <input disabled type="radio" class="mt-1 w-4 h-4 border-slate-300 text-blue-600 focus:ring-blue-500">
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-slate-900 dark:text-white">{{ $opt->label }}</div>
                                    @if($opt->score !== null)
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Skor: {{ $opt->score }}</div>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    @endif
                </div>
            </div>
        @endif

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('admin.instruments.edit', $instrument->id) }}" class="px-6 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium transition-all">
                Edit Instrumen
            </a>
            <a href="{{ route('admin.instruments.index') }}" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl shadow-md font-medium transition-all">
                Kembali
            </a>
        </div>
    </div>
</x-admin-layout>
