<?php

namespace Database\Seeders;

use App\Models\Instrument;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Database\Seeder;

class InstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $paket = [
            [
                'nama' => 'Deteksi Gejala Depresi, Kecemasan, dan Stres (DASS Ringkas)',
                'deskripsi' => 'Paket untuk mengidentifikasi indikasi depresi, kecemasan, dan stres.',
                'harga' => 150000,
                'soal' => [
                    ['konten' => 'Saya merasa sulit untuk menenangkan diri.', 'bobot' => 0.18],
                    ['konten' => 'Saya merasa sedih dan tertekan tanpa alasan yang jelas.', 'bobot' => 0.22],
                    ['konten' => 'Saya merasa khawatir berlebihan terhadap hal-hal kecil.', 'bobot' => 0.20],
                    ['konten' => 'Saya merasa mudah tersinggung.', 'bobot' => 0.14],
                    ['konten' => 'Saya kesulitan tidur atau sering terbangun.', 'bobot' => 0.16],
                    ['konten' => 'Saya merasa lelah meski tidak banyak beraktivitas.', 'bobot' => 0.10],
                ],
            ],
            [
                'nama' => 'Indeks Motivasi Belajar Siswa',
                'deskripsi' => 'Paket untuk mengetahui tingkat motivasi belajar dan ketekunan siswa.',
                'harga' => 125000,
                'soal' => [
                    ['konten' => 'Saya menetapkan target belajar yang jelas.', 'bobot' => 0.18],
                    ['konten' => 'Saya tetap berusaha meski materi pelajaran sulit.', 'bobot' => 0.22],
                    ['konten' => 'Saya mudah terdistraksi saat belajar.', 'bobot' => 0.16],
                    ['konten' => 'Saya aktif bertanya ketika tidak memahami pelajaran.', 'bobot' => 0.16],
                    ['konten' => 'Saya menunda pekerjaan sekolah hingga mendekati batas waktu.', 'bobot' => 0.14],
                    ['konten' => 'Saya merasa belajar bermanfaat untuk masa depan saya.', 'bobot' => 0.14],
                ],
            ],
            [
                'nama' => 'Profil Minat Karir dan Arah Pilihan Studi',
                'deskripsi' => 'Paket untuk memetakan minat karir dan kesesuaian arah pilihan studi.',
                'harga' => 135000,
                'soal' => [
                    ['konten' => 'Saya tertarik memecahkan masalah logika atau angka.', 'bobot' => 0.20],
                    ['konten' => 'Saya menikmati kegiatan yang melibatkan kreativitas dan ide baru.', 'bobot' => 0.18],
                    ['konten' => 'Saya nyaman berinteraksi dan bekerja sama dengan banyak orang.', 'bobot' => 0.16],
                    ['konten' => 'Saya tertarik memahami cara kerja alat/teknologi.', 'bobot' => 0.16],
                    ['konten' => 'Saya lebih suka pekerjaan yang terstruktur dan rapi.', 'bobot' => 0.14],
                    ['konten' => 'Saya tertarik membantu orang lain mengatasi masalah.', 'bobot' => 0.16],
                ],
            ],
        ];

        foreach ($paket as $idxPaket => $itemPaket) {
            $instrumen = Instrument::updateOrCreate(
                ['name' => $itemPaket['nama']],
                [
                    'description' => $itemPaket['deskripsi'],
                    'price' => $itemPaket['harga'],
                    'is_active' => true,
                ]
            );

            $pivot = [];
            foreach ($itemPaket['soal'] as $idxSoal => $s) {
                $pertanyaan = Question::updateOrCreate(
                    ['content' => $s['konten']],
                    [
                        'bobot' => $s['bobot'],
                        'type' => 'likert',
                        'options' => ['skala' => '1-5'],
                        'is_active' => true,
                    ]
                );

                $pertanyaan->update([
                    'bobot' => $s['bobot'],
                    'type' => 'likert',
                    'options' => ['skala' => '1-5'],
                    'is_active' => true,
                ]);

                $this->seedOpsiLikert($pertanyaan->id);

                $pivot[$pertanyaan->id] = ['question_order' => $idxSoal + 1];
            }

            $instrumen->questions()->syncWithoutDetaching($pivot);
        }
    }

    private function seedOpsiLikert(string $idPertanyaan): void
    {
        $label = ['Sangat Tidak Sesuai', 'Tidak Sesuai', 'Netral', 'Sesuai', 'Sangat Sesuai'];

        foreach ($label as $i => $teks) {
            QuestionOption::updateOrCreate(
                [
                    'question_id' => $idPertanyaan,
                    'option_order' => $i + 1,
                ],
                [
                    'label' => $teks,
                    'value' => (string) ($i + 1),
                    'score' => $i + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
