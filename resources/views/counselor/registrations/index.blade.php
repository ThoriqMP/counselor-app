<x-admin-layout>
    <x-slot name="header">Pendaftaran Asesmen</x-slot>
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('counselor.registrations.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-md">Daftarkan User</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($registrations as $r)
            <x-card :title="$r->user->name">
                <div class="text-slate-700">{{ $r->instrument->name }}</div>
                <div class="text-xs text-slate-500 mt-1">Status: {{ ucfirst(str_replace('_',' ', $r->status)) }}</div>
                <x-slot name="actions">
                    <a href="{{ route('counselor.checklist.show', $r->id) }}" class="px-3 py-1 bg-slate-900 text-white rounded-md">Detail</a>
                </x-slot>
            </x-card>
        @endforeach
    </div>
    <div class="mt-4">{{ $registrations->links() }}</div>
</x-admin-layout>
