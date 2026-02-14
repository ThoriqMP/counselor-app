<x-admin-layout>
    <x-slot name="header">Pilih Jadwal Eskalasi</x-slot>
    <form method="POST" action="{{ route('counselor.escalations.store', $registration->id) }}" class="space-y-4">
        @csrf
        @if (session('error'))
            <div class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif
        <div>
            <label class="block text-sm font-medium text-slate-700">Alasan Eskalasi</label>
            <textarea name="reason" class="mt-1 w-full rounded-md border-slate-300" rows="3" required>{{ old('reason') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Pilih Jadwal</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach($schedules as $s)
                    <label class="bg-white rounded-xl border border-slate-200 p-3 flex items-center gap-2">
                        <input type="radio" name="schedule_id" value="{{ $s->id }}" class="rounded border-slate-300" required>
                        <span class="text-sm text-slate-700">{{ $s->schedule_date }} {{ $s->start_time }}-{{ $s->end_time }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <button class="px-4 py-2 bg-teal-600 text-white rounded-md">Kirim</button>
    </form>
</x-admin-layout>
