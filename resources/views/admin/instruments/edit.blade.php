<x-admin-layout>
    <x-slot name="header">Edit Instrumen</x-slot>

    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ route('admin.instruments.update', $instrument->id) }}" class="space-y-6">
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
                        <i data-lucide="package" class="w-5 h-5 text-blue-500"></i>
                        Informasi Dasar
                    </h3>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $instrument->is_active ? 'checked' : '' }} class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                        <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Status Aktif</span>
                    </label>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Instrumen</label>
                        <input type="text" name="name" value="{{ old('name', $instrument->name) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Harga (Rp)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 dark:text-slate-400 text-sm">Rp</span>
                            <input type="number" name="price" value="{{ old('price', $instrument->price) }}" class="w-full pl-10 rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" step="0.01" required>
                        </div>
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Deskripsi</label>
                        <textarea name="description" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" rows="4">{{ old('description', $instrument->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                    <i data-lucide="list-checks" class="w-5 h-5 text-teal-500"></i>
                    Pilih Pertanyaan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($questions as $q)
                        <label class="relative flex items-start gap-3 p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-blue-500 dark:hover:border-blue-500 bg-slate-50 dark:bg-slate-900/50 cursor-pointer transition-all hover:shadow-md group">
                            <div class="flex items-center h-5">
                                <input type="checkbox" name="question_ids[]" value="{{ $q->id }}" {{ in_array($q->id, $selected) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-900 dark:text-white line-clamp-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ Str::limit($q->content, 100) }}
                                </p>
                                <span class="inline-flex mt-2 items-center rounded-md bg-slate-200 dark:bg-slate-700 px-2 py-1 text-xs font-medium text-slate-600 dark:text-slate-300 ring-1 ring-inset ring-slate-500/10">
                                    {{ ucfirst($q->type) }}
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4">
                <a href="{{ route('admin.instruments.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium transition-all">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/30 font-bold transition-all transform hover:scale-105">
                    Perbarui Instrumen
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
