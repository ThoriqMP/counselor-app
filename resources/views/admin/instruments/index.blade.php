<x-admin-layout>
    <x-slot name="header">Paket Instrumen</x-slot>

    <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg p-4 sm:p-6 mb-6 border border-gray-100 dark:border-slate-700">
        <form method="GET" action="{{ route('admin.instruments.index') }}" class="flex flex-col gap-3">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari instrumen..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all text-sm">
                </div>
                
                <a href="{{ route('admin.instruments.create') }}" class="flex items-center justify-center p-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 transition-all duration-300 transform hover:scale-105">
                    <i data-lucide="plus" class="w-5 h-5"></i>
                    <span class="hidden sm:inline ml-2 font-medium">Tambah</span>
                </a>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600 text-white font-medium rounded-xl shadow-md transition-colors text-sm whitespace-nowrap">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        @foreach($instruments as $ins)
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-6 flex flex-col hover:shadow-lg transition-all duration-300 relative group">
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2 line-clamp-1">{{ $ins->name }}</h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 line-clamp-3">{{ Str::limit($ins->description, 120) }}</p>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
                            Rp {{ number_format($ins->price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="pt-4 mt-auto border-t border-gray-100 dark:border-slate-700 grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.instruments.preview', $ins->id) }}" class="col-span-2 flex items-center justify-center py-2 px-3 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/35 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-medium transition-colors">
                        Preview
                    </a>
                    <a href="{{ route('admin.instruments.edit', $ins->id) }}" class="flex items-center justify-center py-2 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-lg text-sm font-medium transition-colors">
                        Edit
                    </a>
                    <form action="{{ route('admin.instruments.destroy', $ins->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus instrumen ini?');">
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
        {{ $instruments->withQueryString()->links() }}
    </div>
</x-admin-layout>
