<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Asesmen</title>
    <style>
        body {
            font-family: sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0 0;
            color: #7f8c8d;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 8px 0;
        }
        .info-label {
            font-weight: bold;
            width: 150px;
        }
        .result-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 20px;
            text-align: center;
        }
        .score-large {
            font-size: 36px;
            font-weight: bold;
            color: #3498db;
        }
        .category-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 15px;
            color: white;
            font-weight: bold;
            margin-top: 10px;
        }
        .cat-merah { background-color: #e74c3c; }
        .cat-kuning { background-color: #f1c40f; color: #333; }
        .cat-hijau { background-color: #2ecc71; }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #95a5a6;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MindBridge</h1>
        <p>Laporan Hasil Asesmen Kesehatan Mental</p>
    </div>

    <div class="section">
        <div class="section-title">Profil Peserta</div>
        <table class="info-table">
            <tr>
                <td class="info-label">Nama</td>
                <td>: {{ $ticket->full_name }}</td>
            </tr>
            <tr>
                <td class="info-label">Tanggal Lahir</td>
                <td>: {{ $ticket->birth_date ? $ticket->birth_date->format('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Jenis Kelamin</td>
                <td>: {{ $ticket->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td class="info-label">Tanggal Asesmen</td>
                <td>: {{ $ticket->completed_at ? $ticket->completed_at->format('d F Y H:i') : now()->format('d F Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Hasil Analisis</div>
        <div class="result-box">
            <div>{{ $interpretasi['instrumen'] }}</div>
            <div class="score-large">{{ $interpretasi['persentase'] * 100 }}%</div>
            <div class="category-badge cat-{{ $interpretasi['warna'] }}">
                {{ $interpretasi['kategori'] }}
            </div>
            <p style="margin-top: 20px;">
                {{ $interpretasi['ringkasan'] }}
            </p>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Rekomendasi</div>
        <p>
            Berdasarkan hasil asesmen di atas, berikut adalah rekomendasi awal:
        </p>
        <ul>
            @if($interpretasi['kategori'] == 'Tinggi')
                <li>Disarankan untuk segera melakukan sesi konseling dengan profesional.</li>
                <li>Lakukan teknik relaksasi pernapasan saat merasa tertekan.</li>
                <li>Hubungi orang terdekat untuk mendapatkan dukungan emosional.</li>
            @elseif($interpretasi['kategori'] == 'Sedang')
                <li>Pertimbangkan untuk menjadwalkan sesi konseling.</li>
                <li>Luangkan waktu untuk hobi dan aktivitas yang menyenangkan.</li>
                <li>Jaga pola tidur dan makan yang teratur.</li>
            @else
                <li>Pertahankan kondisi kesehatan mental Anda saat ini.</li>
                <li>Tetap lakukan aktivitas positif dan produktif.</li>
                <li>Jangan ragu bercerita jika mulai merasakan beban pikiran.</li>
            @endif
        </ul>
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} MindBridge. Dokumen ini digenerate secara otomatis oleh sistem.</p>
        <p>Dokumen ini bersifat rahasia dan hanya untuk keperluan konseling.</p>
    </div>
</body>
</html>
