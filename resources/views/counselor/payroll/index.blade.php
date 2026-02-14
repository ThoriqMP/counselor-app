<x-admin-layout>
    <x-slot name="header">Monthly Report</x-slot>
    <div class="max-w-xl">
        <x-card :title="'Pendapatan Bulan ' . $record->month_year">
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-xl bg-teal-50 p-4">
                    <div class="text-xs text-teal-700">Fee Asesmen (30%)</div>
                    <div class="text-2xl font-bold text-teal-900">Rp {{ number_format($record->assessment_fee,0,',','.') }}</div>
                </div>
                <div class="rounded-xl bg-blue-50 p-4">
                    <div class="text-xs text-blue-700">Fee Referral (30%)</div>
                    <div class="text-2xl font-bold text-blue-900">Rp {{ number_format($record->escalation_fee,0,',','.') }}</div>
                </div>
            </div>
            <div class="mt-4 rounded-2xl bg-slate-900 p-4 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <div class="text-xs text-slate-400">Total Pendapatan</div>
                        <div class="text-3xl font-bold">Rp {{ number_format($record->total_amount,0,',','.') }}</div>
                    </div>
                    <div>
                         @php
                            $statusColor = match($record->status) {
                                'paid' => 'bg-green-500 text-white',
                                'requested' => 'bg-yellow-500 text-white',
                                'rejected' => 'bg-red-500 text-white',
                                default => 'bg-slate-700 text-slate-300'
                            };
                            $statusLabel = match($record->status) {
                                'paid' => 'Sudah Dibayar',
                                'requested' => 'Menunggu Konfirmasi',
                                'rejected' => 'Ditolak',
                                default => 'Belum Diajukan'
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>
            </div>

            @if(($record->status === 'pending' || $record->status === 'rejected') && $record->total_amount > 0)
                <div class="mt-6">
                    <form action="{{ route('counselor.payroll.request') }}" method="POST">
                        @csrf
                        <input type="hidden" name="payroll_id" value="{{ $record->id }}">
                        <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition duration-200 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Ajukan Transfer Gaji
                        </button>
                    </form>
                </div>
            @endif

            @if($record->status === 'paid')
                <div class="mt-4 p-4 bg-green-50 rounded-xl border border-green-200">
                    <div class="flex items-center gap-2 text-green-800">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                         <span class="font-bold">Pembayaran Selesai</span>
                    </div>
                    <p class="text-sm text-green-700 mt-1">
                        Diterima pada: {{ $record->paid_at ? \Carbon\Carbon::parse($record->paid_at)->translatedFormat('d F Y H:i') : '-' }}
                    </p>
                    @if($record->admin_notes)
                        <div class="mt-2 text-sm text-green-700 border-t border-green-200 pt-2">
                            <strong>Catatan Admin:</strong> {{ $record->admin_notes }}
                        </div>
                    @endif
                </div>
            @endif
        </x-card>
    </div>
</x-admin-layout>
