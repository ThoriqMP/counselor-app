<x-admin-layout>
    <x-slot name="header">Oper ke Psikolog</x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-6">
            <div class="text-sm text-slate-500 dark:text-slate-400">Tiket</div>
            <div class="mt-1 text-lg font-extrabold text-slate-900 dark:text-white">{{ $ticket->full_name }}</div>
            <div class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $ticket->instrument?->name ?? '-' }}</div>
        </div>

        <form method="POST" action="{{ route('counselor.escalations.ticket.store', $ticket->id) }}" class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-200">Pilih Jadwal (Selasa–Kamis, 09:00–16:00)</label>
                <select name="schedule_id" class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500" required>
                    <option value="">Pilih jadwal</option>
                    @foreach($schedules as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->schedule_date->format('d M Y') }} ({{ $s->start_time }} - {{ $s->end_time }})
                        </option>
                    @endforeach
                </select>
                @error('schedule_id')
                    <div class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-200">Alasan Oper</label>
                <textarea name="reason" rows="4" class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500" placeholder="Tuliskan alasan oper ke psikolog..." required>{{ old('reason') }}</textarea>
                @error('reason')
                    <div class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('counselor.checklist.show', $ticket->id) }}" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-bold">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-extrabold shadow-lg shadow-teal-500/20">
                    Oper Sekarang
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>

