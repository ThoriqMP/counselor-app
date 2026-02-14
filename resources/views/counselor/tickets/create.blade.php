<x-admin-layout>
    <x-slot name="header">Pendaftaran User (Buat Tiket)</x-slot>

    <div class="max-w-3xl mx-auto">
        <form method="POST" action="{{ route('counselor.tickets.store') }}" class="space-y-6">
            @csrf

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 dark:bg-red-900/20 dark:border-red-900/50 p-4">
                    <div class="text-red-700 dark:text-red-400 font-bold">Periksa kembali input Anda</div>
                    <ul class="mt-2 list-disc list-inside text-sm text-red-600 dark:text-red-400 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700 space-y-6">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                    <input name="full_name" value="{{ old('full_name') }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500 shadow-sm transition-all px-4 py-3" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500 shadow-sm transition-all px-4 py-3" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500 shadow-sm transition-all px-4 py-3" required>
                            <option value="">Pilih</option>
                            <option value="laki_laki" {{ old('jenis_kelamin') === 'laki_laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ old('jenis_kelamin') === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Orang Tua (wajib jika < 17)</label>
                        <input name="parent_name" value="{{ old('parent_name') }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500 shadow-sm transition-all px-4 py-3">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Alamat Domisili (sesuai KTP)</label>
                    <textarea name="address" rows="4" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500 shadow-sm transition-all px-4 py-3" required>{{ old('address') }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('counselor.tickets.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-bold transition-all">
                    Batal
                </a>
                <button class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl shadow-lg shadow-teal-500/20 font-bold transition-all">
                    Lanjut Pilih Asesmen
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
