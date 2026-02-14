<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Laporan Hasil Asesmen') }}
            </h2>
            <a href="{{ route('counselor.checklist.pdf', $ticket->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow flex items-center transition duration-150 ease-in-out">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Unduh PDF
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 border-t-4 border-blue-500">
                <!-- Header Laporan -->
                <div class="border-b pb-6 mb-6 flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div class="mb-4 md:mb-0">
                        <div class="flex items-center gap-3 mb-2">
                             <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                             </div>
                             <h1 class="text-2xl font-bold text-gray-900">Laporan Hasil Asesmen</h1>
                        </div>
                        <p class="text-gray-500 ml-13">Kode Akses: <span class="font-mono bg-gray-100 px-2 py-1 rounded text-gray-700 font-bold tracking-wider">{{ $ticket->access_code }}</span></p>
                    </div>
                    <div class="text-left md:text-right bg-gray-50 p-3 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Tanggal Selesai</p>
                        <p class="font-semibold text-gray-900 text-lg">{{ $ticket->completed_at ? $ticket->completed_at->translatedFormat('d F Y') : '-' }}</p>
                        <p class="text-sm text-gray-500">{{ $ticket->completed_at ? $ticket->completed_at->translatedFormat('H:i') . ' WIB' : '' }}</p>
                    </div>
                </div>

                <!-- Informasi Peserta & Instrumen -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <!-- Kartu Profil -->
                    <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b">
                            <h3 class="text-base font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Profil Peserta
                            </h3>
                        </div>
                        <div class="p-6">
                            <dl class="space-y-4 text-sm">
                                <div>
                                    <dt class="text-gray-500 text-xs uppercase font-semibold">Nama Lengkap</dt>
                                    <dd class="font-medium text-gray-900 text-lg">{{ $ticket->full_name }}</dd>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <dt class="text-gray-500 text-xs uppercase font-semibold">Jenis Kelamin</dt>
                                        <dd class="font-medium text-gray-900">{{ $ticket->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-gray-500 text-xs uppercase font-semibold">Usia</dt>
                                        <dd class="font-medium text-gray-900">{{ $ticket->birth_date ? \Carbon\Carbon::parse($ticket->birth_date)->age . ' Tahun' : '-' }}</dd>
                                    </div>
                                </div>
                                <div>
                                    <dt class="text-gray-500 text-xs uppercase font-semibold">Alamat</dt>
                                    <dd class="font-medium text-gray-900">{{ $ticket->address ?? '-' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Kartu Ringkasan Hasil -->
                    <div class="bg-white border rounded-xl shadow-sm overflow-hidden flex flex-col">
                         <div class="bg-blue-50 px-6 py-4 border-b border-blue-100">
                            <h3 class="text-base font-semibold text-blue-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                Ringkasan Hasil
                            </h3>
                        </div>
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div class="mb-4">
                                <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Instrumen</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $ticket->instrument->name }}</p>
                            </div>
                            
                            @php
                                $summary = $ticket->summary_data;
                                $kategori = $summary['kategori'] ?? 'Tidak Diketahui';
                                $warnaClass = match(strtolower($summary['warna'] ?? '')) {
                                    'merah' => 'bg-red-100 text-red-800 border-red-200',
                                    'kuning' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'hijau' => 'bg-green-100 text-green-800 border-green-200',
                                    default => 'bg-gray-100 text-gray-800 border-gray-200'
                                };
                            @endphp

                            <div class="text-center py-5 {{ $warnaClass }} border rounded-lg mb-4">
                                <p class="text-xs uppercase tracking-widest opacity-75 mb-1">Kategori Risiko</p>
                                <span class="text-2xl font-extrabold tracking-tight">
                                    {{ $kategori }}
                                </span>
                            </div>

                            <div class="flex justify-between items-end border-t pt-4">
                                 <span class="text-sm text-gray-500">Total Skor</span>
                                 <span class="font-mono text-2xl font-bold text-gray-700 leading-none">{{ $ticket->total_score }} <span class="text-sm text-gray-400 font-normal">/ {{ $ticket->max_score }}</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interpretasi Detail -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <span class="bg-gray-200 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm font-bold text-gray-600">1</span>
                        Interpretasi Hasil
                    </h3>
                    <div class="prose max-w-none text-gray-700 bg-gray-50 p-6 border border-gray-100 rounded-xl leading-relaxed">
                        @if(isset($summary['ringkasan']))
                            <p>{{ $summary['ringkasan'] }}</p>
                        @else
                            <p class="italic text-gray-400">Tidak ada ringkasan tersedia.</p>
                        @endif
                    </div>
                </div>

                <!-- Rekomendasi -->
                <div class="mb-10">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <span class="bg-green-200 w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm font-bold text-green-700">2</span>
                        Rekomendasi Tindak Lanjut
                    </h3>
                    <div class="bg-green-50 border border-green-100 p-6 rounded-xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-2 -mr-2 w-16 h-16 bg-green-100 rounded-full opacity-50 blur-xl"></div>
                        @if(isset($summary['rekomendasi']))
                            <p class="text-green-900 font-medium whitespace-pre-line relative z-10">{{ $summary['rekomendasi'] }}</p>
                        @else
                             <p class="text-green-800 relative z-10">Silakan konsultasikan hasil ini dengan konselor untuk langkah selanjutnya.</p>
                        @endif
                    </div>
                </div>
                
                <div class="flex justify-center border-t pt-8">
                     <a href="{{ route('counselor.checklist.show', $ticket->id) }}" class="text-gray-500 hover:text-gray-900 font-medium flex items-center transition duration-150">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Halaman Checklist
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
