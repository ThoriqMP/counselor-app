<x-admin-layout>
    <x-slot name="header">Hasil Asesmen</x-slot>

    @php
        $total = $registration->total_score ?? 0;
        $max = $registration->max_score ?? 0;
        $percent10 = $max > 0 ? (int) ceil(($total / $max) * 10) : 0;
    @endphp

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">Instrumen</div>
                    <div class="text-xl font-bold text-slate-900 dark:text-white">{{ $registration->instrument->name }}</div>
                    <div class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        Selesai pada {{ optional($registration->completion_date)->format('d M Y') }}
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Skor</div>
                    <div class="text-3xl font-bold text-slate-900 dark:text-white">{{ $total }}</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">dari {{ $max }}</div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-10 gap-1">
                @for($i = 1; $i <= 10; $i++)
                    <div class="h-2 rounded-full {{ $i <= $percent10 ? 'bg-teal-600' : 'bg-slate-200 dark:bg-slate-700' }}"></div>
                @endfor
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="text-lg font-bold text-slate-900 dark:text-white mb-4">Ringkasan Jawaban</div>
            <div class="space-y-4">
                @foreach($registration->answers as $ans)
                    <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                        <div class="text-sm font-medium text-slate-900 dark:text-white">{{ $ans->question?->content }}</div>
                        <div class="mt-2 text-sm text-slate-700 dark:text-slate-300">{{ $ans->value_text }}</div>
                        @if($ans->numeric_score !== null)
                            <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Skor: {{ $ans->numeric_score }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end">
            <a href="{{ route('user.assessments.index') }}" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl shadow-md font-medium transition-all">
                Kembali
            </a>
        </div>
    </div>
</x-admin-layout>

