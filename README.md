# Laundry Melati - Management System

Laundry Melati adalah aplikasi manajemen operasional laundry berbasis web yang dirancang untuk mempercepat proses administrasi, mulai dari pencatatan transaksi, manajemen pelanggan, hingga pelaporan keuangan otomatis. 

Dibuat dengan **Laravel 12** dan **Tailwind CSS** untuk performa yang optimal dan antarmuka yang modern (Clean UI).

## Fitur Utama

- **📊 Dashboard Interaktif**: Monitoring uang masuk, piutang, pengeluaran, dan status cucian secara real-time.
- **🧾 Smart Invoicing**: Generate kode invoice otomatis dengan format serial tahunan dan urutan alfabet (Contoh: `INV-20260405-0001AA`).
- **⏳ Flexible Estimation**: Perhitungan estimasi selesai otomatis berdasarkan jam atau hari sesuai jenis layanan.
- **💸 Financial Reporting**: Laporan laba bersih harian, mingguan, dan bulanan yang dapat diekspor ke **PDF** atau **Excel**.
- **📉 Expense Tracking**: Pencatatan pengeluaran operasional untuk memantau arus kas secara akurat.
- **👥 Customer Management**: Database pelanggan dengan riwayat transaksi, statistik berat cucian (Kg), dan layanan favorit.
- **📱 Responsive Design**: Tampilan yang nyaman digunakan baik di perangkat desktop maupun smartphone.

## Tech Stack

- **Framework:** [Laravel 12](https://laravel.com)
- **Styling:** [Tailwind CSS](https://tailwindcss.com)
- **Database:** MySQL / MariaDB
- **Icons:** [Heroicons](https://heroicons.com)
- **Library Tambahan:** - `DomPDF` (Cetak Resi & Laporan PDF)
  - `Flatpickr` (Custom Date Picker)
  - `Alpine.js` (Interaktivitas Dashboard)

## 📸 Tampilan Aplikasi

| Dashboard | Daftar Transaksi | Laporan Keuangan |
| :---: | :---: | :---: |
| <img src="https://github.com/user-attachments/assets/20be9b5b-f6f3-4581-bdc1-cd84a7d8b211" width="300" alt="Dashboard"> | <img src="https://github.com/user-attachments/assets/19e2e7c6-0372-41c4-8161-16c660a6cb27" width="300" alt="Daftar Transaksi"> | <img src="https://github.com/user-attachments/assets/c34b0946-7531-4bc7-95e5-9d73c270b8c8" width="300" alt="Laporan Keuangan"> |

---

## Instalasi Project

Jika ingin menjalankan project ini secara lokal:

1. **Clone repository**
   `git clone` [https://github.com/claci-re/laundry-admin.git](https://github.com/claci-re/laundry-admin.git)
   `cd laundry-admin`

2. **Install dependencies**
   `composer install`
   `npm install && npm run dev`

4. **Konfigurasi Environment**
   Copy file `.env.example` menjadi `.env`
   Atur koneksi database di dalam file `.env`
   `php artisan key:generate`

5. **Migrate & Database Setup**
   `php artisan migrate`
   
7. **Jalankan Server**
   `php artisan serve`


## Preview
<img width="1919" height="897" alt="image" src="https://github.com/user-attachments/assets/da24bf52-877b-456a-962e-2ae6e72e27a6" />
<img width="1919" height="896" alt="image" src="https://github.com/user-attachments/assets/74a389fc-52a0-4869-abd1-53853386a128" />
<img width="1901" height="898" alt="image" src="https://github.com/user-attachments/assets/b0f4be00-06f2-4c92-b6e7-293addae2415" />
<img width="1919" height="897" alt="image" src="https://github.com/user-attachments/assets/da81f35d-3626-454a-bd92-3b6a5d1ea9cc" />
<img width="1919" height="897" alt="image" src="https://github.com/user-attachments/assets/0f130c67-d74e-48de-8f5e-183825ea8138" />
<img width="1919" height="902" alt="image" src="https://github.com/user-attachments/assets/d98b4294-ae5f-4c7f-a511-b2d2fde27687" />

**========================================**

Dibuat dan Developed by **ME** karena gaada kegiatan dirumah


Butuh bantuan instalasi? `DM IG:@wump.as`

Butuh bantuan ngerjain project laravel buat tugas kuliah? Sekali lagi `DM IG:@wump.as`



[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/wump.as)
