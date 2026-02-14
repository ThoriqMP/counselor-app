# MindBridge - Platform Kolaborasi Kesehatan Mental

## 1. Product Overview
MindBridge adalah platform kolaborasi medis/mental health yang menghubungkan Admin, Psikolog Senior, dan Konselor Trainee untuk menangani kasus pengguna secara berjenjang. Sistem ini memungkinkan asesmen digital, konseling berbasis panduan, serta eskalasi kasus yang terstruktur.

Platform ini dirancang untuk meningkatkan kualitas layanan kesehatan mental melalui kolaborasi tim yang terintegrasi dan sistem manajemen kasus yang efisien.

## 2. Core Features

### 2.1 User Roles
| Role | Registration Method | Core Permissions |
|------|---------------------|------------------|
| Admin | Manual registration by system | Full system access, manage bank soal & paket asesmen, monitoring sistem |
| Psikolog | Admin registration only | Review hasil asesmen, input poin konseling, manage jadwal intervensi berat |
| Konselor | Admin registration only | Daftarkan user ke asesmen, konseling berbasis panduan, eskalasi kasus |
| User | Self-registration | Isi asesmen digital, terima sesi konseling |

### 2.2 Feature Module
Aplikasi MindBridge terdiri dari halaman-halaman utama berikut:

1. **Login Page**: Autentikasi multi-role untuk semua pengguna
2. **Dashboard Admin**: Manajemen bank soal, paket instrumen, monitoring sistem, manajemen user (Psikolog & Konselor)
3. **Dashboard Psikolog**: Review asesmen, input poin konseling, jadwal intervensi
4. **Dashboard Konselor**: Pendaftaran user, checklist konseling, eskalasi kasus
5. **Dashboard User**: Asesmen digital, jadwal konseling
6. **Assessment View**: Tampilan hasil asesmen untuk Psikolog & Konselor
7. **Schedule Management**: Booking jadwal eskalasi (Selasa-Kamis, 09:00-16:00)
8. **User Management**: CRUD akun Psikolog & Konselor (Admin only)
9. **Payroll Report**: Laporan gaji bulanan konselor

### 2.3 Page Details
| Page Name | Module Name | Feature description |
|-----------|-------------|---------------------|
| Login Page | Authentication Form | Login multi-role dengan validasi, redirect berdasarkan role |
| Dashboard Admin | Bank Soal Management | CRUD pertanyaan (Likert/multiple choice/essay), kategori soal |
| Dashboard Admin | Paket Instrumen | Susun paket asesmen dari bank soal, atur deskripsi & ketentuan |
| Dashboard Admin | System Monitoring | Lihat statistik penggunaan, aktivitas sistem |
| Dashboard Admin | User Management | CRUD akun Psikolog & Konselor, atur status aktif/non-aktif |
| Dashboard Admin | User Registration Staff | Form pendaftaran akun baru untuk Psikolog & Konselor |
| Dashboard Psikolog | Assessment Review | Lihat ringkasan hasil asesmen digital user, filter by date/status |
| Dashboard Psikolog | Counseling Points | Input poin intervensi berdasarkan hasil asesmen, tandai selesai |
| Dashboard Psikolog | Heavy Intervention Schedule | Kelola jadwal intervensi berat, konfirmasi booking eskalasi |
| Dashboard Konselor | User Registration | Daftarkan user ke paket asesmen tertentu, kirim notifikasi |
| Dashboard Konselor | Counseling Checklist | Tampilan real-time poin konseling dari psikolog, checklist progress |
| Dashboard Konselor | Case Escalation | Tombol eskalasi dengan alasan, pilih jadwal psikolog |
| Dashboard User | Digital Assessment | Isi asesmen berdasarkan paket yang didaftarkan, progress indicator |
| Dashboard User | Counseling Schedule | Lihat jadwal konseling, konfirmasi kehadiran |
| Assessment View | Integrated Summary | Tampilan unified hasil asesmen untuk psikolog & konselor |
| Schedule Management | Booking System | Pilih slot waktu eskalasi, validasi hari & jam operasional |
| Payroll Report | Monthly Calculation | Hitung otomatis: 30% biaya asesmen + 30% biaya oper kasus |
| Payroll Report | Report Generation | Export PDF/Excel laporan gaji bulanan per konselor |

## 3. Core Process

### User Flow
1. User mendaftar melalui form registrasi (self-registration)
2. Konselor mendaftarkan user ke paket asesmen tertentu
3. User mengisi asesmen digital sesuai instrumen
4. Psikolog & Konselor melihat hasil asesmen secara real-time
5. Psikolog membuat poin-poin konseling berdasarkan hasil
6. Konselor melakukan sesi konseling berdasarkan panduan
7. Jika diperlukan, konselor melakukan eskalasi ke psikolog
8. Psikolog menangani kasus eskalasi pada jadwal yang tersedia

### Admin Flow
1. Admin login ke sistem
2. Admin mendaftarkan akun Psikolog & Konselor baru
3. Admin mengelola bank soal (tambah/edit/hapus pertanyaan)
4. Admin menyusun paket instrumen dari bank soal
5. Admin memantau aktivitas sistem dan generate laporan

### Payroll Flow
1. Sistem menghitung otomatis fee konselor (30% biaya asesmen + 30% biaya oper)
2. Admin dapat melihat laporan gaji bulanan per konselor
3. Export laporan dalam format PDF/Excel

```mermaid
graph TD
    A[Login Page] --> B{Role Selection}
    B --> C[Admin Dashboard]
    B --> D[Psikolog Dashboard]
    B --> E[Konselor Dashboard]
    B --> F[User Dashboard]
    
    C --> C1[Bank Soal]
    C --> C2[Paket Instrumen]
    C --> C3[Monitoring]
    
    D --> D1[Review Asesmen]
    D --> D2[Poin Konseling]
    D --> D3[Jadwal Intervensi]
    
    E --> E1[Daftar User]
    E --> E2[Checklist Konseling]
    E --> E3[Escalation]
    E3 --> D3
    
    F --> F1[Isi Asesmen]
    F --> F2[Jadwal Konseling]
    
    D1 --> G[Assessment View]
    E2 --> G
```

## 4. User Interface Design

### 4.1 Design Style
- **Primary Color**: Biru medis (#2563eb) untuk elemen utama
- **Secondary Color**: Abu-abu netral (#6b7280) untuk teks sekunder
- **Accent Color**: Hijau sukses (#10b981) untuk status selesai
- **Button Style**: Rounded-lg dengan shadow-sm, hover state yang jelas
- **Font**: Inter untuk heading, system-ui untuk body text
- **Layout Style**: Card-based dengan grid system, sidebar navigation untuk dashboard
- **Icon Style**: Heroicons outline untuk konsistensi

### 4.2 Page Design Overview
| Page Name | Module Name | UI Elements |
|-----------|-------------|-------------|
| Login Page | Auth Form | Form card center dengan logo, input fields dengan icon, tombol login besar, link forgot password |
| Dashboard Admin | Bank Soal | Tabel responsive dengan search & filter, modal CRUD, pagination, action buttons |
| Dashboard Admin | Paket Instrumen | Drag-drop soal ke paket, preview paket, status aktif/non-aktif |
| Dashboard Admin | User Management | Tabel staff dengan role filter, form tambah/edit user, status aktif/non-aktif, reset password |
| Dashboard Psikolog | Assessment Review | Card layout untuk setiap asesmen, badge status, filter dropdown, quick actions |
| Dashboard Psikolog | Counseling Points | Form checklist dengan textarea, save draft, mark complete, history timeline |
| Dashboard Konselor | User Registration | Form multi-step dengan progress bar, validasi real-time, dropdown paket |
| Dashboard Konselor | Checklist | Two-column layout: poin konseling vs checklist, progress indicator, notes field |
| Dashboard User | Assessment | Progress bar atas, satu pertanyaan per halaman, navigation buttons, timer |
| Assessment View | Summary | Tabbed interface: overview, detail jawaban, rekomendasi, export options |
| Schedule Management | Calendar | Weekly view Selasa-Kamis, time slots 09:00-16:00, booking confirmation |
| Payroll Report | Monthly | Date picker, summary card, detailed table, export buttons PDF/Excel |

### 4.3 Responsiveness
- **Desktop-first approach** dengan breakpoint 1024px
- **Mobile adaptation** dengan hamburger menu untuk navigasi
- **Touch optimization** untuk button size minimum 44px
- **Responsive tables** dengan horizontal scroll pada mobile
- **Flexible grid** yang menyesuaikan jumlah kolom

### 4.4 Technical Requirements
- **Mobile-Ready API**: RESTful API dengan Laravel Sanctum untuk autentikasi token-based
- **API Versioning**: Semua endpoint menggunakan prefix `/api/v1/` untuk future compatibility
- **Standard Response Format**: JSON response dengan struktur success/error yang konsisten
- **Cross-Platform Support**: API yang dapat digunakan oleh web app dan mobile app

### 4.4 Accessibility
- **Contrast ratio minimum 4.5:1** untuk semua teks
- **Keyboard navigation** yang lengkap untuk semua interaktif element
- **Screen reader support** dengan proper ARIA labels
- **Focus indicators** yang jelas untuk semua interactive elements
- **Error messages** yang deskriptif dan helpful