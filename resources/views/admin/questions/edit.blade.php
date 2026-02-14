<x-admin-layout>
    <x-slot name="header">Edit Soal</x-slot>

    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ route('admin.questions.update', $question->id) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 dark:bg-red-900/20 dark:border-red-900/50 p-4 mb-6">
                    <div class="flex items-center gap-2 text-red-700 dark:text-red-400 font-medium mb-2">
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        <span>Terdapat kesalahan input</span>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i data-lucide="file-question" class="w-5 h-5 text-blue-500"></i>
                        Detail Soal
                    </h3>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $question->is_active ? 'checked' : '' }} class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                        <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Status Aktif</span>
                    </label>
                </div>

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Konten Pertanyaan</label>
                        <textarea name="content" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" rows="4" required>{{ old('content', $question->content) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tipe Jawaban</label>
                            <div class="relative">
                                <select name="type" class="w-full appearance-none rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all px-4 py-2.5" required>
                                    <option value="likert" {{ $question->type==='likert'?'selected':'' }}>Likert Scale (Sangat Setuju - Sangat Tidak Setuju)</option>
                                    <option value="multiple_choice" {{ $question->type==='multiple_choice'?'selected':'' }}>Pilihan Ganda</option>
                                    <option value="essay" {{ $question->type==='essay'?'selected':'' }}>Esai / Isian Bebas</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500"></i>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Konfigurasi Opsi <span class="text-slate-400 text-xs font-normal">(Format JSON)</span>
                            </label>
                            <textarea name="options" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all font-mono text-sm" rows="3">{{ old('options', $question->options ? json_encode($question->options) : '') }}</textarea>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Contoh: {"scale":"1-5"} atau {"options":["A","B","C"]}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4">
                <a href="{{ route('admin.questions.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium transition-all">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/30 font-bold transition-all transform hover:scale-105">
                    Perbarui Soal
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
