<x-admin-layout>
    <x-slot name="header">Checklist</x-slot>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        @foreach($tickets as $t)
            @php
                $badge = match($t->status) {
                    'pending' => 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
                    'in_progress' => 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
                    'completed' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300',
                    default => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200',
                };
            @endphp
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-6 flex flex-col hover:shadow-lg transition-all duration-300">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $t->full_name }}</div>
                        <div class="mt-1 text-xs text-slate-500 dark:text-slate-400 truncate">{{ $t->instrument?->name ?? '-' }}</div>
                    </div>
                    <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $badge }}">{{ strtoupper($t->status) }}</span>
                </div>

                <div class="mt-4 flex items-end justify-between">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Poin: <span class="font-bold text-slate-900 dark:text-white">{{ $t->counseling_points_count }}</span></div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">Skor: <span class="font-bold text-slate-900 dark:text-white">{{ $t->total_score ?? '-' }}</span></div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-700">
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('counselor.checklist.show', $t->id) }}" class="col-span-2 flex items-center justify-center py-2.5 px-3 bg-slate-900 hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl shadow-md font-bold transition-all">
                            Buka
                        </a>

                        <button
                            type="button"
                            class="col-span-2 flex items-center justify-center py-2.5 px-3 bg-amber-50 hover:bg-amber-100 dark:bg-amber-900/20 dark:hover:bg-amber-900/35 text-amber-700 dark:text-amber-300 rounded-xl font-extrabold transition-all {{ $t->escalation ? 'opacity-60 cursor-not-allowed' : '' }}"
                            data-oper-btn="1"
                            data-ticket-id="{{ $t->id }}"
                            {{ $t->escalation ? 'disabled' : '' }}
                        >
                            Oper ke Psikolog
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $tickets->links() }}
    </div>

    <!-- Modal Oper dengan Kalender -->
    <div id="modalOper" class="fixed inset-0 z-50 hidden items-center justify-center p-4" x-data="calendarModal()">
        <div class="absolute inset-0 bg-black/50" @click="closeModal"></div>
        <div class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-800 p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Oper ke Psikolog</div>
                    <div class="mt-1 text-lg font-extrabold text-slate-900 dark:text-white">Pilih Tanggal & Jam Konseling</div>
                </div>
                <button type="button" @click="closeModal" class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300">
                    ✕
                </button>
            </div>

            <form id="formOper" method="POST" action="" class="mt-4 space-y-6">
                @csrf
                <input type="hidden" name="escalation_date" x-model="selectedDate">
                <input type="hidden" name="escalation_time" x-model="selectedTime">

                <!-- Calendar Component -->
                <div class="bg-slate-50 dark:bg-slate-950/50 rounded-xl p-4 border border-slate-200 dark:border-slate-800">
                    <div class="flex items-center justify-between mb-4">
                        <button type="button" @click="prevMonth" class="p-1 hover:bg-white dark:hover:bg-slate-800 rounded-lg text-slate-700 dark:text-slate-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <span class="font-bold text-slate-900 dark:text-white" x-text="`${monthName} ${year}`"></span>
                        <button type="button" @click="nextMonth" class="p-1 hover:bg-white dark:hover:bg-slate-800 rounded-lg text-slate-700 dark:text-slate-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 mb-2">
                        <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                    </div>

                    <div class="grid grid-cols-7 gap-1">
                        <template x-for="blank in blanks">
                            <div class="h-14"></div>
                        </template>
                        <template x-for="(date, index) in days" :key="index">
                            <button 
                                type="button"
                                @click="selectDate(date)"
                                :class="{
                                    'bg-gray-100 dark:bg-slate-800 text-slate-300 dark:text-slate-600 cursor-not-allowed': date.status === 'gray',
                                    'bg-red-500 dark:bg-red-600 text-white cursor-not-allowed': date.status === 'red',
                                    'bg-yellow-400 dark:bg-yellow-500 text-slate-900 hover:ring-2 ring-yellow-600 cursor-pointer': date.status === 'yellow',
                                    'bg-green-500 dark:bg-green-600 text-white hover:ring-2 ring-green-600 cursor-pointer': date.status === 'green',
                                    'ring-4 ring-blue-500 dark:ring-blue-400 ring-offset-2 dark:ring-offset-slate-900 z-10': isSelected(date.dateString)
                                }"
                                class="h-14 rounded-lg flex flex-col items-center justify-center transition-all relative overflow-hidden"
                                :disabled="date.status === 'gray' || date.status === 'red'"
                            >
                                <span class="text-sm font-bold" x-text="date.day"></span>
                                <!-- Indikator Slot Kosong untuk Status Kuning -->
                                <template x-if="date.status === 'yellow'">
                                    <div class="text-[9px] leading-tight mt-0.5 bg-white/50 dark:bg-black/20 px-1 rounded-full text-slate-900 dark:text-slate-900 font-bold">
                                        <span x-text="date.availableCount"></span> Slot
                                    </div>
                                </template>
                                <!-- Label Penuh untuk Status Merah -->
                                <template x-if="date.status === 'red'">
                                    <div class="text-[8px] leading-tight mt-0.5 text-white/90 font-medium">
                                        Penuh
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                    
                    <!-- Legenda Warna -->
                    <div class="flex items-center gap-3 mt-4 text-[10px] text-slate-500 dark:text-slate-400 justify-center">
                        <div class="flex items-center gap-1"><div class="w-3 h-3 rounded bg-gray-200 dark:bg-slate-700"></div>Tutup/Lewat</div>
                        <div class="flex items-center gap-1"><div class="w-3 h-3 rounded bg-green-500 dark:bg-green-600"></div>Kosong</div>
                        <div class="flex items-center gap-1"><div class="w-3 h-3 rounded bg-yellow-400 dark:bg-yellow-500"></div>Terisi Sebagian</div>
                        <div class="flex items-center gap-1"><div class="w-3 h-3 rounded bg-red-500 dark:bg-red-600"></div>Penuh</div>
                    </div>
                </div>

                <!-- Time Slots -->
                <div x-show="selectedDate" class="space-y-4" x-transition>
                    <div class="flex items-center justify-between">
                        <div class="text-sm font-bold text-slate-900 dark:text-white">Pilih Jam Konseling</div>
                        <div x-show="isLoadingSlots" class="text-xs text-teal-600 animate-pulse">Memuat jadwal...</div>
                    </div>

                    <div x-show="isLoadingSlots" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <template x-for="i in 6">
                            <div class="h-14 bg-slate-100 dark:bg-slate-800 rounded-xl animate-pulse"></div>
                        </template>
                    </div>

                    <div x-show="!isLoadingSlots" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <template x-for="slot in availableSlots" :key="slot.time">
                            <button 
                                type="button"
                                @click="selectSlot(slot)"
                                :disabled="slot.is_booked"
                                class="relative group flex flex-col items-center justify-center py-3 px-2 rounded-xl border-2 transition-all duration-200"
                                :class="{
                                    'border-blue-600 bg-blue-600 text-white shadow-md scale-105': selectedTime === slot.time,
                                    'border-green-500 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:scale-105 hover:shadow-lg cursor-pointer hover:border-green-600': !slot.is_booked && selectedTime !== slot.time,
                                    'border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800/50 text-slate-400 dark:text-slate-500 cursor-not-allowed opacity-80': slot.is_booked
                                }"
                            >
                                <div class="text-base font-bold" x-text="slot.label_short"></div>
                                <div class="text-[10px] font-medium opacity-90" x-text="slot.is_booked ? 'Terisi' : 'Tersedia'"></div>
                                
                                <template x-if="slot.is_booked">
                                    <div class="absolute top-1 right-1 text-slate-400">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </div>
                                </template>
                                
                                <template x-if="selectedTime === slot.time">
                                    <div class="absolute top-1 right-1 text-white">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                </template>
                            </button>
                        </template>
                        
                        <div x-show="availableSlots.length > 0 && availableSlots.every(s => s.is_booked)" class="col-span-full text-sm text-red-500 italic flex items-center gap-2 bg-red-50 dark:bg-red-900/10 p-3 rounded-xl border border-red-100 dark:border-red-900/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Mohon maaf, semua slot jadwal pada tanggal ini sudah penuh.</span>
                        </div>
                    </div>

                    <div x-show="!isLoadingSlots && availableSlots.length > 0" class="flex flex-wrap items-center justify-center gap-4 text-[10px] text-slate-500 dark:text-slate-400 pt-2 border-t border-slate-100 dark:border-slate-800 mt-4">
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-3 rounded border-2 border-green-500 bg-white dark:border-green-600 dark:bg-slate-800"></div>
                            <span>Tersedia</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-3 rounded bg-blue-600 border border-blue-600"></div>
                            <span>Terpilih</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-3 rounded border border-slate-200 bg-slate-100 dark:border-slate-700 dark:bg-slate-800/50"></div>
                            <span>Terisi</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-200">Alasan</label>
                    <textarea name="reason" rows="3" class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-teal-500 focus:ring-teal-500" placeholder="Tuliskan alasan oper ke psikolog..." required></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="closeModal" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-bold hover:bg-slate-50 dark:hover:bg-slate-800">
                        Batal
                    </button>
                    <button type="button" @click="submitBooking" :disabled="!selectedDate || !selectedTime || isSubmitting" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-extrabold shadow-lg shadow-teal-500/20 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <span x-show="isSubmitting" class="animate-spin h-4 w-4 border-2 border-white border-t-transparent rounded-full"></span>
                        <span x-text="isSubmitting ? 'Memproses...' : 'Oper Sekarang'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function calendarModal() {
            return {
                psychologistId: '{{ $psychologistId ?? "" }}',
                month: new Date().getMonth(),
                year: new Date().getFullYear(),
                days: [],
                blanks: [],
                monthName: '',
                selectedDate: '',
                selectedTime: '',
                availableSlots: [],
                availableDatesList: [],
                isLoadingSlots: false,
                isSubmitting: false,
                ticketId: null,
                reason: '',

                init() {
                    console.log('Calendar initialized. Psychologist ID:', this.psychologistId);
                    if (this.psychologistId) {
                        this.fetchAvailableDates();
                    } else {
                        console.warn('No psychologist ID found.');
                    }
                },

                fetchAvailableDates() {
                    const url = '{{ route("counselor.psychologists.available-dates", ":id") }}'.replace(':id', this.psychologistId);
                    window.axios.get(url)
                        .then(resp => {
                            this.availableDatesList = resp.data || [];
                            this.getDays();
                        })
                        .catch(err => {
                            console.error('Failed to fetch dates:', err);
                            // Fallback to local generation if needed, but per req, rely on backend.
                            this.getDays(); 
                        });
                },

                getDays() {
                    const firstDay = new Date(this.year, this.month, 1);
                    const lastDay = new Date(this.year, this.month + 1, 0);
                    const totalDays = lastDay.getDate();
                    const startingDay = firstDay.getDay(); // 0 = Sunday
                    
                    this.monthName = firstDay.toLocaleString('id-ID', { month: 'long' });
                    this.blanks = Array.from({ length: startingDay });
                    this.days = [];

                    for (let i = 1; i <= totalDays; i++) {
                        const date = new Date(this.year, this.month, i);
                        const dayOfWeek = date.getDay(); // 0=Sun, 1=Mon, 2=Tue, 3=Wed, 4=Thu, 5=Fri, 6=Sat
                        const dateString = `${this.year}-${String(this.month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                        
                        let status = 'gray';
                        let availableCount = 0; // Not used for now as API doesn't return counts yet
                        
                        // Rule: Tue(2), Wed(3), Thu(4) are active days
                        const isActiveDay = [2, 3, 4].includes(dayOfWeek);
                        
                        const today = new Date();
                        today.setHours(0,0,0,0);
                        
                        if (date.getTime() < today.getTime()) {
                            status = 'gray'; 
                        } else if (!isActiveDay) {
                            status = 'gray';
                        } else {
                            if (this.availableDatesList.includes(dateString)) {
                                status = 'green';
                            } else {
                                // Active day but not in available list -> Full
                                status = 'red';
                            }
                        }

                        this.days.push({
                            day: i,
                            dateString: dateString,
                            status: status,
                            availableCount: availableCount
                        });
                    }
                },

                prevMonth() {
                    if (this.month === 0) {
                        this.month = 11;
                        this.year--;
                    } else {
                        this.month--;
                    }
                    this.getDays(); // Should ideally re-fetch dates if they span months, but for now assume list covers range
                    // Note: API implementation fetched 2 months. If user navigates far, might need re-fetch.
                    // For now, simple navigation.
                },

                nextMonth() {
                    if (this.month === 11) {
                        this.month = 0;
                        this.year++;
                    } else {
                        this.month++;
                    }
                    this.getDays();
                },

                selectDate(dateObj) {
                    if (dateObj.status === 'gray' || dateObj.status === 'red') return;
                    
                    this.selectedDate = dateObj.dateString;
                    this.selectedTime = '';
                    this.availableSlots = [];
                    this.isLoadingSlots = true;

                    const url = '{{ route("counselor.psychologists.available-slots", ":id") }}'.replace(':id', this.psychologistId);
                    window.axios
                        .get(url, { params: { date: dateObj.dateString } })
                        .then((resp) => {
                            const slots = resp?.data?.slots ?? [];
                            this.availableSlots = Array.isArray(slots) ? slots : [];
                        })
                        .catch((err) => {
                            console.error(err);
                            alert('Gagal memuat slot jadwal.');
                        })
                        .finally(() => {
                            this.isLoadingSlots = false;
                        });
                },

                selectSlot(slot) {
                     if (slot.is_booked) return;
                     this.selectedTime = slot.time;
                },

                isSelected(dateString) {
                    return this.selectedDate === dateString;
                },

                submitBooking() {
                    if (!this.ticketId || !this.psychologistId || !this.selectedDate || !this.selectedTime) {
                        alert('Mohon lengkapi data booking.');
                        return;
                    }
                    
                    this.reason = document.querySelector('[name="reason"]').value;
                    if (!this.reason) {
                         alert('Mohon isi alasan oper ke psikolog.');
                         return;
                    }

                    this.isSubmitting = true;

                    window.axios.post('{{ route("counselor.booking.operate") }}', {
                        ticket_id: this.ticketId,
                        psychologist_id: this.psychologistId,
                        date: this.selectedDate,
                        time: this.selectedTime,
                        reason: this.reason
                    })
                    .then(resp => {
                        alert('Booking berhasil!');
                        window.location.reload();
                    })
                    .catch(err => {
                        const msg = err.response?.data?.message || 'Terjadi kesalahan saat booking.';
                        alert(msg);
                    })
                    .finally(() => {
                        this.isSubmitting = false;
                    });
                },

                closeModal() {
                    document.getElementById('modalOper').classList.add('hidden');
                    document.getElementById('modalOper').classList.remove('flex');
                }
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            const btns = document.querySelectorAll('[data-oper-btn]');
            const modal = document.getElementById('modalOper');
            
            btns.forEach(btn => {
                btn.addEventListener('click', () => {
                    if (btn.hasAttribute('disabled')) return;
                    
                    // Set ticket ID to Alpine component if possible, or use a global var, 
                    // or access the Alpine component instance.
                    // Easiest way with Alpine x-data on modal:
                    // dispatch event or modify state directly if we can access it.
                    // But standard way:
                    
                    const ticketId = btn.dataset.ticketId;
                    
                    // Access Alpine data
                    const modalEl = document.getElementById('modalOper');
                    const alpineData = Alpine.$data(modalEl);
                    alpineData.ticketId = ticketId;
                    alpineData.selectedDate = '';
                    alpineData.selectedTime = '';
                    alpineData.reason = '';
                    document.querySelector('[name="reason"]').value = ''; // Reset textarea
                    
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });
        });
    </script>
</x-admin-layout>
