<x-admin-layout>
    <x-slot name="header">Tambah Jadwal</x-slot>
    <form method="POST" action="{{ route('psychologist.schedules.store') }}" class="space-y-4 max-w-xl">
        @csrf
        @if (session('error'))
            <div class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif
        <div>
            <label class="block text-sm font-medium text-slate-700">Tanggal</label>
            <input type="date" name="schedule_date" class="mt-1 w-full rounded-md border-slate-300" required>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Mulai</label>
                <input type="time" name="start_time" class="mt-1 w-full rounded-md border-slate-300" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Selesai</label>
                <input type="time" name="end_time" class="mt-1 w-full rounded-md border-slate-300" required>
            </div>
        </div>
        <button class="px-4 py-2 bg-teal-600 text-white rounded-md">Simpan</button>
    </form>
</x-admin-layout>
