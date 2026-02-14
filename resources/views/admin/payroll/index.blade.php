<x-admin-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Penggajian') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <!-- Filter Status -->
                <div class="mb-6 flex space-x-2">
                    <a href="{{ route('admin.payroll.index', ['status' => 'requested']) }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === 'requested' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Menunggu Konfirmasi
                    </a>
                    <a href="{{ route('admin.payroll.index', ['status' => 'paid']) }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === 'paid' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Sudah Dibayar
                    </a>
                    <a href="{{ route('admin.payroll.index', ['status' => 'rejected']) }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === 'rejected' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Ditolak
                    </a>
                    <a href="{{ route('admin.payroll.index', ['status' => 'all']) }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium {{ $status === 'all' ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Konselor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Gaji</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($payrolls as $payroll)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $payroll->counselor->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $payroll->counselor->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ \Carbon\Carbon::createFromFormat('Y-m', $payroll->month_year)->translatedFormat('F Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        Rp {{ number_format($payroll->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusColor = match($payroll->status) {
                                                'paid' => 'bg-green-100 text-green-800',
                                                'requested' => 'bg-yellow-100 text-yellow-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                            $statusLabel = match($payroll->status) {
                                                'paid' => 'Sudah Dibayar',
                                                'requested' => 'Menunggu Konfirmasi',
                                                'rejected' => 'Ditolak',
                                                default => 'Belum Diajukan'
                                            };
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        @if($payroll->status === 'requested')
                                            <div class="flex space-x-2">
                                                <form action="{{ route('admin.payroll.confirm', $payroll->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pembayaran ini?')">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900 font-bold">Konfirmasi</button>
                                                </form>
                                                <form action="{{ route('admin.payroll.reject', $payroll->id) }}" method="POST" onsubmit="return confirm('Tolak pengajuan ini?')">
                                                    @csrf
                                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Tolak</button>
                                                </form>
                                            </div>
                                        @elseif($payroll->status === 'paid')
                                            <span class="text-gray-400 text-xs">Selesai pada {{ $payroll->paid_at ? \Carbon\Carbon::parse($payroll->paid_at)->format('d/m/Y') : '-' }}</span>
                                        @else
                                            <span class="text-gray-400 text-xs">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada data penggajian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $payrolls->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
