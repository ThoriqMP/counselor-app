<?php

namespace App\Services;

use App\Models\AssessmentTicket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AssessmentService
{
    public function generatePdf(AssessmentTicket $ticket): array
    {
        $interpretasi = $this->buatInterpretasiTiket($ticket);
        
        // Logic pemilihan template berdasarkan tipe instrumen
        $viewName = 'pdf.result';
        $namaInstrumen = mb_strtolower($ticket->instrument?->name ?? '');

        // Contoh jika ada template khusus untuk minat karir
        // if (str_contains($namaInstrumen, 'karir') || str_contains($namaInstrumen, 'minat')) {
        //    $viewName = 'pdf.career_result';
        // }
        
        $pdf = Pdf::loadView($viewName, [
            'ticket' => $ticket,
            'interpretasi' => $interpretasi
        ]);

        $filename = 'hasil-asesmen-' . $ticket->access_code . '-' . time() . '.pdf';
        
        // Pastikan folder ada
        if (!Storage::disk('local')->exists('assessment-results')) {
            Storage::disk('local')->makeDirectory('assessment-results');
        }

        $path = 'assessment-results/' . $filename;
        
        Storage::disk('local')->put($path, $pdf->output());

        return [
            'path' => $path,
            'interpretasi' => $interpretasi
        ];
    }

    public function hitungSkorAHPUntukTiket(AssessmentTicket $tiket): array
    {
        $instrumen = $tiket->instrument;
        if (! $instrumen) {
            return [
                'nilai_ahp' => 0.0,
                'nilai_maksimum' => 0.0,
                'persentase' => 0.0,
            ];
        }

        $pertanyaan = $instrumen->questions()
            ->with(['choices' => function ($q) {
                $q->where('is_active', true);
            }])
            ->orderBy('instrument_questions.question_order')
            ->get();

        $jawaban = $tiket->answers()->get()->keyBy('question_id');

        $totalBobot = 0.0;
        foreach ($pertanyaan as $p) {
            $bobot = (float) ($p->bobot ?? 1);
            $totalBobot += max(0.0, $bobot);
        }

        if ($totalBobot <= 0) {
            $totalBobot = 1.0;
        }

        $nilaiAHP = 0.0;
        $nilaiMaksimum = 0.0;

        foreach ($pertanyaan as $p) {
            if ($p->type === 'essay') {
                continue;
            }

            $bobot = max(0.0, (float) ($p->bobot ?? 1));
            $bobotNormal = $bobot / $totalBobot;

            $maksSkor = $p->choices->max('score');
            $maksSkor = is_numeric($maksSkor) ? (float) $maksSkor : 0.0;

            $nilaiMaksimum += $bobotNormal * $maksSkor;

            $jawab = $jawaban->get($p->id);
            $skor = $jawab && is_numeric($jawab->numeric_score) ? (float) $jawab->numeric_score : 0.0;

            $nilaiAHP += $bobotNormal * $skor;
        }

        $persentase = $nilaiMaksimum > 0 ? $nilaiAHP / $nilaiMaksimum : 0.0;

        return [
            'nilai_ahp' => round($nilaiAHP, 4),
            'nilai_maksimum' => round($nilaiMaksimum, 4),
            'persentase' => round($persentase, 4),
        ];
    }

    public function buatInterpretasiTiket(AssessmentTicket $tiket): array
    {
        $hasil = $this->hitungSkorAHPUntukTiket($tiket);
        $persentase = (float) $hasil['persentase'];

        $aturan = $this->aturanInterpretasi($tiket->instrument?->name);

        $kategori = $aturan['kategori_default'];
        foreach ($aturan['batas'] as $batas) {
            if ($persentase >= $batas['mulai']) {
                $kategori = $batas['kategori'];
            }
        }

        return [
            'instrumen' => $tiket->instrument?->name,
            'nilai_ahp' => $hasil['nilai_ahp'],
            'nilai_maksimum' => $hasil['nilai_maksimum'],
            'persentase' => $hasil['persentase'],
            'kategori' => $kategori,
            'ringkasan' => $this->ringkasanDariKategori($kategori, $aturan),
            'warna' => $this->warnaDariKategori($kategori),
        ];
    }

    private function aturanInterpretasi(?string $namaInstrumen): array
    {
        $nama = $namaInstrumen ?? '';

        if (str_contains(mb_strtolower($nama), 'depresi') || str_contains(mb_strtolower($nama), 'kecemasan') || str_contains(mb_strtolower($nama), 'stres')) {
            return [
                'judul' => 'Tingkat Risiko',
                'kategori_default' => 'Rendah',
                'batas' => [
                    ['mulai' => 0.00, 'kategori' => 'Rendah'],
                    ['mulai' => 0.45, 'kategori' => 'Sedang'],
                    ['mulai' => 0.75, 'kategori' => 'Tinggi'],
                ],
                'pesan' => [
                    'Rendah' => 'Tingkat gejala terpantau rendah. Tetap jaga pola tidur, aktivitas, dan dukungan sosial.',
                    'Sedang' => 'Terdapat indikasi gejala sedang. Disarankan konseling lanjutan dan pemantauan rutin.',
                    'Tinggi' => 'Tingkat gejala tinggi. Disarankan intervensi segera dan pertimbangkan rujukan ke psikolog.',
                ],
            ];
        }

        return [
            'judul' => 'Tingkat',
            'kategori_default' => 'Rendah',
            'batas' => [
                ['mulai' => 0.00, 'kategori' => 'Rendah'],
                ['mulai' => 0.45, 'kategori' => 'Sedang'],
                ['mulai' => 0.75, 'kategori' => 'Tinggi'],
            ],
            'pesan' => [
                'Rendah' => 'Hasil terpantau rendah.',
                'Sedang' => 'Hasil terpantau sedang.',
                'Tinggi' => 'Hasil terpantau tinggi.',
            ],
        ];
    }

    private function ringkasanDariKategori(string $kategori, array $aturan): string
    {
        $pesan = $aturan['pesan'][$kategori] ?? null;
        if (is_string($pesan) && $pesan !== '') {
            return $pesan;
        }

        return 'Hasil belum dapat diinterpretasikan.';
    }

    private function warnaDariKategori(string $kategori): string
    {
        return match ($kategori) {
            'Tinggi' => 'merah',
            'Sedang' => 'kuning',
            default => 'hijau',
        };
    }
}
