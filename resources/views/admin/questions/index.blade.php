<x-admin-layout>
    <x-slot name="header">Bank Soal</x-slot>

    <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg p-4 sm:p-6 mb-6 border border-gray-100 dark:border-slate-700">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="flex flex-col gap-3">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari konten soal..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all text-sm">
                </div>
                
                <a href="{{ route('admin.questions.create') }}" class="flex items-center justify-center p-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 transition-all duration-300 transform hover:scale-105">
                    <i data-lucide="plus" class="w-5 h-5"></i>
                    <span class="hidden sm:inline ml-2 font-medium">Tambah</span>
                </a>
            </div>

            <div class="flex gap-2">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="filter" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <select name="type" class="w-full pl-10 pr-8 py-2.5 rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm appearance-none">
                        <option value="">Semua Tipe</option>
                        <option value="likert" {{ request('type')==='likert'?'selected':'' }}>Likert Scale</option>
                        <option value="multiple_choice" {{ request('type')==='multiple_choice'?'selected':'' }}>Pilihan Ganda</option>
                        <option value="essay" {{ request('type')==='essay'?'selected':'' }}>Esai</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
                    </div>
                </div>

                <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600 text-white font-medium rounded-xl shadow-md transition-colors text-sm whitespace-nowrap">
                    Terapkan
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        @foreach($questions as $q)
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-6 flex flex-col hover:shadow-lg transition-all duration-300 relative group">
                <div class="absolute top-4 right-4">
                    @php
                        $badgeColor = match($q->type) {
                            'likert' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300',
                            'multiple_choice' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
                            'essay' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
                            default => 'bg-gray-100 text-gray-700'
                        };
                        $typeLabel = match($q->type) {
                            'likert' => 'Likert',
                            'multiple_choice' => 'Pilihan',
                            'essay' => 'Esai',
                            default => $q->type
                        };
                    @endphp
                    <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $badgeColor }}">
                        {{ $typeLabel }}
                    </span>
                </div>

                <div class="flex-1 mt-6">
                    <p class="text-slate-700 dark:text-slate-300 text-sm mb-4 line-clamp-4 leading-relaxed">
                        {{ Str::limit($q->content, 120) }}
                    </p>
                </div>

                <div class="pt-4 mt-auto border-t border-gray-100 dark:border-slate-700 flex gap-2">
                    <a href="{{ route('admin.questions.edit', $q->id) }}" class="flex-1 flex items-center justify-center py-2 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-lg text-sm font-medium transition-colors">
                        Edit
                    </a>
                    <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex items-center justify-center py-2 px-3 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg text-sm font-medium transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $questions->withQueryString()->links() }}
    </div>
</x-admin-layout>
