<x-admin-layout>
    <x-slot name="header">Jadwal Intervensi</x-slot>
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('psychologist.schedules.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-md">Tambah Jadwal</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($schedules as $s)
            <x-card :title="$s->schedule_date">
                <div class="text-slate-700">{{ $s->start_time }} - {{ $s->end_time }}</div>
                <div class="text-xs mt-1 {{ $s->is_booked ? 'text-red-600' : 'text-teal-700' }}">{{ $s->is_booked ? 'Sudah dibooking' : 'Tersedia' }}</div>
            </x-card>
        @endforeach
    </div>
    <div class="mt-4">{{ $schedules->links() }}</div>
</x-admin-layout>
