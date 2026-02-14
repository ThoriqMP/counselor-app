<x-public-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 dark:bg-red-900/20 dark:border-red-900/40 p-4">
                <div class="text-sm font-extrabold text-red-700 dark:text-red-300">Tidak bisa melanjutkan</div>
                <div class="mt-1 text-sm text-red-600 dark:text-red-300">{{ $errors->first() }}</div>
            </div>
        @endif

        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="text-sm font-semibold text-slate-600 dark:text-slate-400">Selamat datang</div>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">
                Halo, {{ $ticket->full_name }}
            </h1>
            <p class="mt-2 text-slate-600 dark:text-slate-400">
                Anda akan mengerjakan asesmen <span class="font-semibold text-slate-900 dark:text-white">{{ $instrument->name }}</span>.
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Jumlah Soal</div>
                    <div class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">{{ $total }}</div>
                </div>
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Durasi</div>
                    <div class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">{{ $durationMinutes }} menit</div>
                </div>
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Saran</div>
                    <div class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">Cari tempat yang tenang</div>
                </div>
            </div>

            <div class="pt-2 space-y-3">
                <div class="text-sm font-bold text-slate-900 dark:text-white">Instruksi Pengerjaan</div>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li>Jawablah dengan jujur sesuai kondisi Anda saat ini.</li>
                    <li>Setiap jawaban akan tersimpan otomatis.</li>
                    <li>Gunakan tombol navigasi untuk berpindah soal.</li>
                    <li>Jika Anda keluar dari halaman, Anda bisa melanjutkan melalui link yang sama.</li>
                </ul>
            </div>

            <div class="pt-2 space-y-3">
                <div class="text-sm font-bold text-slate-900 dark:text-white">Syarat & Ketentuan</div>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li>Hasil asesmen digunakan untuk kebutuhan layanan konseling.</li>
                    <li>Jaga kerahasiaan kode akses dan tautan asesmen Anda.</li>
                    <li>Dengan menekan Mulai, Anda menyetujui ketentuan ini.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="fixed bottom-6 left-6 right-6 rounded-2xl bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl shadow-lg border border-white/20 dark:border-slate-700/50 z-40 transition-all duration-300">
        <div class="p-3 flex items-center gap-3">
            <button type="button" id="btnMulai" class="flex-1 w-full flex items-center justify-center px-4 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-extrabold shadow-lg shadow-teal-500/20 transition-all">
                Mulai
            </button>
        </div>
    </div>

    <div id="modalKode" class="fixed inset-0 z-50 hidden items-center justify-center p-4" data-error-access-code="{{ $errors->has('access_code') ? 1 : 0 }}">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative w-full max-w-md bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-700 p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Verifikasi</div>
                    <div class="mt-1 text-lg font-extrabold text-slate-900 dark:text-white">Masukkan Kode Akses</div>
                </div>
                <button type="button" id="tutupModalKode" class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300">
                    ✕
                </button>
            </div>

            <form method="POST" action="{{ route('ticket.start', $ticket->access_token) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-200">Kode Akses</label>
                    <input name="access_code" value="{{ old('access_code') }}" class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500 px-4 py-3" placeholder="Contoh: MB-2026-ABCD" required>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" id="batalKode" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-bold">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-extrabold shadow-lg shadow-teal-500/20">
                        Lanjut
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('modalKode');
            const buka = document.getElementById('btnMulai');
            const tutup = document.getElementById('tutupModalKode');
            const batal = document.getElementById('batalKode');

            function bukaModal() {
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                const input = modal.querySelector('input[name="access_code"]');
                if (input) input.focus();
            }

            function tutupModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            if (buka) buka.addEventListener('click', bukaModal);
            if (tutup) tutup.addEventListener('click', tutupModal);
            if (batal) batal.addEventListener('click', tutupModal);
            if (modal) modal.addEventListener('click', (e) => {
                if (e.target === modal.firstElementChild) tutupModal();
            });

            const adaErrorAccessCode = Number(modal ? modal.dataset.errorAccessCode : 0) === 1;
            if (adaErrorAccessCode) bukaModal();
        })();
    </script>
</x-public-layout>
