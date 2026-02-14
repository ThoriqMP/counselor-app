<x-admin-layout>
    <x-slot name="header">Daftarkan User ke Instrumen</x-slot>
    <form method="POST" action="{{ route('counselor.registrations.store') }}" class="space-y-4 max-w-xl">
        @csrf
        @if (session('error'))
            <div class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif
        <div>
            <label class="block text-sm font-medium text-slate-700">User</label>
            <select name="user_id" class="mt-1 w-full rounded-md border-slate-300" required>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Instrumen</label>
            <select name="instrument_id" class="mt-1 w-full rounded-md border-slate-300" required>
                @foreach($instruments as $i)
                    <option value="{{ $i->id }}">{{ $i->name }} - Rp {{ number_format($i->price,0,',','.') }}</option>
                @endforeach
            </select>
        </div>
        <button class="px-4 py-2 bg-teal-600 text-white rounded-md">Simpan</button>
    </form>
</x-admin-layout>
