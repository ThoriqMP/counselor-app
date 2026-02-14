<x-admin-layout>
    <x-slot name="header">Daftar Operan Konseling</x-slot>

    <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            @if($bookings->isEmpty())
                <div class="text-center py-10">
                    <p class="text-gray-500">Belum ada operan konseling.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="py-3 px-4 font-semibold text-sm">Tanggal & Jam</th>
                                <th class="py-3 px-4 font-semibold text-sm">Klien</th>
                                <th class="py-3 px-4 font-semibold text-sm">Konselor</th>
                                <th class="py-3 px-4 font-semibold text-sm">Status</th>
                                <th class="py-3 px-4 font-semibold text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                                <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <td class="py-3 px-4">
                                        <div class="font-medium">{{ $booking->booking_date->format('d M Y') }}</div>
                                        <div class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-medium">{{ $booking->ticket->full_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $booking->ticket->instrument->name ?? '-' }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        {{ $booking->counselor->name }}
                                    </td>
                                    <td class="py-3 px-4">
                                        @php
                                            $statusClasses = match($booking->status) {
                                                'scheduled' => 'bg-blue-100 text-blue-800',
                                                'completed' => 'bg-green-100 text-green-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                            $statusLabel = match($booking->status) {
                                                'scheduled' => 'Terjadwal',
                                                'completed' => 'Selesai',
                                                'cancelled' => 'Dibatalkan',
                                                default => $booking->status
                                            };
                                        @endphp
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('psychologist.referrals.show', $booking->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
