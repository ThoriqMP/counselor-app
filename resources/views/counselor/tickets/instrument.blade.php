<x-admin-layout>
    <x-slot name="header">Pilih Asesmen</x-slot>

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">User</div>
                    <div class="text-xl font-bold text-slate-900 dark:text-white">{{ $ticket->full_name }}</div>
                    <div class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        Lahir {{ $ticket->birth_date->format('d M Y') }}
                    </div>
                </div>
                <a href="{{ route('counselor.tickets.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-bold transition-all">
                    Kembali
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('counselor.tickets.finalize', $ticket->id) }}">
            @csrf

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach($instruments as $ins)
                    <label class="cursor-pointer">
                        <input type="radio" name="instrument_id" value="{{ $ins->id }}" class="peer sr-only" required>
                        <div class="h-full bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-6 flex flex-col hover:shadow-lg transition-all duration-300 peer-checked:ring-2 peer-checked:ring-teal-500">
                            <div class="flex-1">
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white mb-2 line-clamp-2">{{ $ins->name }}</h3>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 line-clamp-3">{{ $ins->description }}</p>
                            </div>
                            <div class="mt-auto">
                                <div class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-xs font-bold">
                                    Rp {{ number_format($ins->price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-end">
                <button class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl shadow-lg shadow-teal-500/20 font-bold transition-all">
                    Buat Tiket & Kode Akses
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>

