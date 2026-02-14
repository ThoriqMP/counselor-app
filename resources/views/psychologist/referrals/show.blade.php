<x-admin-layout>
    <x-slot name="header">Detail Operan Konseling</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Kiri -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Data Klien -->
            <div class="bg-white dark:bg-slate-800 shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-white">Data Klien</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Nama Lengkap</div>
                        <div class="font-medium text-gray-900 dark:text-white">{{ $booking->ticket->full_name }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Tanggal Lahir</div>
                        <div class="font-medium text-gray-900 dark:text-white">{{ $booking->ticket->birth_date->format('d M Y') }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Instrumen</div>
                        <div class="font-medium text-gray-900 dark:text-white">{{ $booking->ticket->instrument->name ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Total Skor</div>
                        <div class="font-medium text-gray-900 dark:text-white">{{ $booking->ticket->total_score ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <!-- Alasan Oper -->
            <div class="bg-white dark:bg-slate-800 shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-white">Alasan Operan</h3>
                <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300">
                    <p>{{ $booking->reason }}</p>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Dikirim oleh Konselor: <span class="font-medium text-gray-900 dark:text-white">{{ $booking->counselor->name }}</span></div>
                </div>
            </div>
            
            <!-- Jawaban Asesmen (Optional view) -->
             <div class="bg-white dark:bg-slate-800 shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-white">Hasil Asesmen</h3>
                <!-- Add simple list of high priority points or answers if needed -->
                @if($booking->ticket->counselingPoints->isNotEmpty())
                <h4 class="font-semibold text-sm mb-2 text-gray-500 dark:text-gray-400">Poin Konseling (dari Konselor)</h4>
                <ul class="list-disc list-inside space-y-1 mb-4 text-gray-700 dark:text-gray-300">
                    @foreach($booking->ticket->counselingPoints as $point)
                        <li class="{{ $point->is_completed ? 'line-through text-gray-400' : '' }}">
                            {{ $point->point_text }}
                        </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>

        <!-- Sidebar Kanan -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-slate-800 shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-white">Status Konseling</h3>
                
                <div class="mb-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Jadwal</div>
                    <div class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
                        {{ $booking->booking_date->format('l, d M Y') }}
                    </div>
                    <div class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                    </div>
                </div>

                <form action="{{ route('psychologist.referrals.update', $booking->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Update Status</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-700 dark:text-white">
                            <option value="scheduled" {{ $booking->status == 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            <option value="no_show" {{ $booking->status == 'no_show' ? 'selected' : '' }}>No Show (Tidak Hadir)</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
