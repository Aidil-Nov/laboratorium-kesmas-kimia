# Product Requirements Document (PRD)
## Sistem Informasi Manajemen Laboratorium (LIMS) — Bidang Kesmas Laboratorium Kimia
**Instansi:** Laboratorium Kesehatan Masyarakat (Labkesmas) Provinsi Kalimantan Barat  
**Versi Dokumen:** 1.0 (Final)  
**Status:** Disepakati (*Deal*)  
**Tech Stack:** Laravel (PHP 8.2+), MySQL 8.0+, Node.js (Vite), Tailwind CSS  

---

## 1. Latar Belakang & Tujuan Produk

### 1.1 Latar Belakang
Saat ini pencatatan pengujian di Bidang Kesmas Laboratorium Kimia masih dilakukan secara manual (tulis tangan pada lembar kerja, disalin ulang ke Excel, lalu disalin kembali ke template Laporan Hasil Uji/LHU). Alur berlapis ini memakan waktu lama, rentan kesalahan ketik (*human error*), menyulitkan pemantauan status verifikasi, dan menyebabkan keterlambatan pengisian rekap Excel hingga 1 tahun.

### 1.2 Tujuan Utama
1. Mendigitalisasi seluruh alur internal pengujian kimia dari registrasi sampel (berbasis No. FPPS dari loket depan) hingga cetak LHU (PDF).
2. Mempercepat input hasil uji oleh Analis dengan dukungan kalkulator rumus otomatis (*raw data*) maupun input nilai akhir langsung.
3. Memberikan evaluasi otomatis perbandingan hasil uji terhadap Nilai Baku Mutu (**Memenuhi Syarat / MS** vs **Tidak Memenuhi Syarat / TMS**).
4. Menerapkan verifikasi berjenjang secara digital menggunakan tombol verifikasi dan alur pengembalian (*re-test* / revisi) beserta catatan wajib.
5. Menghasilkan laporan operasional **MS/TMS** dan laporan **Rekapitulasi Bulanan/Tahunan** (termasuk estimasi total pendapatan dari tarif parameter) dalam format **PDF** dan **Excel**.
6. Menyediakan REST API untuk integrasi pertukaran data FPPS & Customer dengan Web Bidang Mikrobiologi (pengembang berbeda).

### 1.3 Batasan Ruang Lingkup (*Out of Scope* v1.0)
- Tidak ada portal/akun pelanggan eksternal (100% sistem internal kantor).
- Tidak ada modul transaksi pembayaran, kasir, *payment gateway*, atau kuitansi (sistem hanya mencatat tarif per parameter untuk kalkulasi rekap estimasi pendapatan).
- Tidak ada fitur tanda tangan digital berupa gambar/stempel atau integrasi TTE BSrE pada LHU (pengesahan menggunakan catatan verifikasi digital per role beserta *timestamp*).
- Manajemen stok reagen/bahan kimia, kalibrasi alat laboratorium, dan survei kepuasan pelanggan ditunda ke v2.0.

---

## 2. Profil Pengguna & Matriks Hak Akses (RBAC)

### 2.1 Daftar Role
1. **Admin Sistem**: Mengelola seluruh fitur, akun pengguna, master data (kategori sampel, parameter, baku mutu, tarif, rumus), input registrasi awal FPPS/sampel, jadwal sampling, penugasan analis, dan seluruh laporan.
2. **Analis Lab Kimia**: Dapat melihat identitas customer/sampel (tidak di-*blind*). Mengisi tanggal analisis, *raw data*/rumus atau nilai akhir langsung, mengirim hasil ke Penyelia, serta memperbaiki hasil saat diminta uji ulang (*re-test*).
3. **Penyelia**: Memverifikasi hasil uji dari Analis (Tahap 1). Dapat menyetujui atau mengembalikan ke Analis dengan catatan revisi wajib.
4. **Manajer Teknis**: Memvalidasi teknis hasil uji setelah Penyelia (Tahap 2). Dapat menyetujui ke Kasi Kesmas atau mengembalikan untuk revisi.
5. **Kasi Kesmas / Kepala Lab**: Kepala Seksi Laboratorium Kesmas. Melakukan verifikasi/pengesahan akhir LHU (Tahap 3) sehingga LHU siap dicetak PDF, atau mengembalikan jika ada koreksi.
6. **Manajer Mutu**: Akses baca saja (*read-only*) terhadap seluruh hasil uji, riwayat revisi/*re-test*, audit trail, serta laporan MS/TMS dan rekapitulasi, **tanpa** ikut alur verifikasi/pengesahan LHU.

### 2.2 Matriks Hak Akses per Modul

| Modul / Fitur | Admin Sistem | Analis | Penyelia | Manajer Teknis | Kasi Kesmas | Manajer Mutu |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| Manajemen Akun & Role | CRUD | - | - | - | - | - |
| Master Kategori, Parameter, Baku Mutu, Tarif | CRUD | R | R | R | R | R |
| Master Customer | CRUD | R | R | R | R | R |
| Input Registrasi FPPS & Sampel | CRUD | R | R | R | R | R |
| Penjadwalan Sampling Lokasi | CRUD | R / Update Status | R | R | R | R |
| Penugasan Analis | CRUD | R | R | R | R | R |
| Input Hasil Uji & Raw Data | CRUD | Create/Update (Tugas Sendiri) | R | R | R | R |
| Verifikasi Tahap 1 (Penyelia) | Override/Read | - | Approve / Re-test | - | - | R |
| Validasi Tahap 2 (Manajer Teknis) | Override/Read | - | - | Approve / Return | - | R |
| Pengesahan Akhir LHU (Kasi Kesmas) | Override/Read | - | - | - | Approve / Return | R |
| Cetak LHU (PDF) setelah Approved | Ya | Ya (Read) | Ya | Ya | Ya | Ya |
| Laporan MS/TMS & Rekapitulasi (PDF/Excel) | Ya | - | Ya | Ya | Ya | Ya |
| Audit Trail & Riwayat Revisi | Ya | Riwayat Sendiri | Ya | Ya | Ya | Ya |

*(Keterangan: C = Create, R = Read, U = Update, D = Delete)*

---

## 3. Data Master & Aturan Baku Mutu

### 3.1 Daftar 21 Kategori Sampel Awal
1. Air Minum
2. Air Bersih / Hygiene Sanitasi
3. Air Sungai Kelas 1
4. Air Sungai Kelas 2
5. Air Sungai Kelas 3
6. Air Limbah Fasyankes
7. Air Limbah Domestik
8. Air Limbah Drainase
9. Air Limbah Media Air
10. Air Limbah Penyiraman
11. Air Limbah Oli Trap
12. Air Limbah SPBU
13. Air Limbah Tanpa Baku Mutu
14. Air Limbah Hasil Perikanan
15. Air Limbah Penambangan Bauksit
16. Air Limbah Pencucian Bauksit
17. Kebisingan Lingkungan
18. Lingkungan Kerja
19. Emisi Genset
20. Udara Ambien
21. Air Hemodialisis / RO

### 3.2 Kategori Asal Sampel
`PT/CV`, `RSUD`, `Klinik`, `Puskesmas`, `Rumah Makan`, `Hotel`, `Lain-lain`.

### 3.3 Aturan Pemetaan Baku Mutu & Tarif
Satu parameter yang sama (contoh: `pH`, `TSS`, `Besi/Fe`) memiliki Nilai Baku Mutu dan Tarif berbeda bergantung pada Kategori Sampel. Tipe evaluasi otomatis yang didukung:
1. `range`: Nilai harus berada di antara batas bawah dan atas (`min_value <= hasil <= max_value`, misal `6.5 - 8.5`).
2. `max`: Nilai maksimal (`hasil <= max_value`, misal `<= 0.3 mg/L`).
3. `min`: Nilai minimal (`hasil >= min_value`, misal `>= 4.0 mg/L`).
4. `exact`: Kesesuaian teks kualitatif (`hasil == exact_value`, misal `Tidak Berbau`, `Negatif`).
5. `none`: Tanpa Baku Mutu (khusus *Air Limbah Tanpa Baku Mutu* atau parameter tanpa regulasi); status otomatis `N/A`.

**Aturan Snapshot Historis:** Ketika sampel didaftarkan pada FPPS, sistem menyalin (*snapshot*) nilai baku mutu, satuan, dan tarif ke baris transaksi pengujian agar perubahan regulasi atau tarif di masa mendatang tidak mengubah data LHU maupun laporan keuangan historis.

---

## 4. Alur Proses Bisnis (*End-to-End Workflow*)

    [1. Admin Sistem Input FPPS & Sampel]
           |
           +--- (Jika Sampling Lokasi) ---> [1b. Penjadwalan Sampling] ---> Selesai Sampling
           v
    [2. Penugasan Analis & Pengujian]
           |  Analis input Tanggal Analisis + (Opsional Raw Data / Rumus) + Nilai Akhir
           |  Sistem otomatis evaluasi status: MS / TMS / N/A
           v
    [3. Verifikasi Penyelia] --- (Tombol Tolak / Re-test + Catatan Wajib) ---> Kembali ke Analis
           | (Tombol Verifikasi)
           v
    [4. Validasi Manajer Teknis] --- (Tombol Kembalikan + Catatan Wajib) ---> Kembali ke Penyelia / Analis
           | (Tombol Validasi)
           v
    [5. Pengesahan Kasi Kesmas / Kepala Lab] --- (Tombol Kembalikan + Catatan) ---> Kembali ke Tahap Sebelumnya
           | (Tombol Verifikasi Akhir + Generate / Input Manual No. LHU)
           v
    [6. Status Approved: LHU Siap Cetak PDF & Masuk Laporan MS/TMS serta Rekapitulasi]

---

## 5. Kebutuhan Fungsional Detail (*Functional Requirements*)

### FR-01: Autentikasi & Manajemen Pengguna
- Login menggunakan `username` atau `email` + `password`.
- Admin Sistem mengelola CRUD akun, role, NIP, jabatan resmi (yang akan tercetak pada blok status verifikasi LHU), serta status aktif/nonaktif.

### FR-02: Dashboard Operasional
- Menampilkan ringkasan metrik sesuai role:
  - Total sampel bulan berjalan & tahun berjalan.
  - Antrean tugas Analis, antrean verifikasi Penyelia, antrean validasi Manajer Teknis, antrean pengesahan Kasi Kesmas.
  - Daftar sampel berstatus Revisi/*Re-test*.
  - Grafik/rasio parameter `MS` vs `TMS`.
  - Daftar jadwal sampling lokasi terdekat.

### FR-03: Manajemen Master Data & Rumus (Admin Sistem)
- CRUD Kategori Sampel, Parameter Uji, Pemetaan Baku Mutu & Tarif per Kategori Sampel, dan Data Customer.
- Konfigurasi template rumus default pada setiap parameter uji.

### FR-04: Registrasi FPPS & Penjadwalan Sampling
- Form input permohonan oleh Admin Sistem:
  - **Tanggal Input**: otomatis tanggal hari ini (`CURDATE()`).
  - **No. FPPS**: input manual mengikuti nomor dari loket depan (validasi unik).
  - **Customer**: pilih customer eksisting atau input baru (*Nama Customer*, *Alamat Customer*, *Asal Sampel*).
  - **Jenis Pengantaran**: `Antar Sendiri` atau `Sampling Lokasi`.
  - **Tanggal Sampling**: tanggal pengambilan sampel.
  - **Jumlah Sampel & Detail Sampel**: 1 FPPS bisa memiliki $\ge 1$ sampel; tiap sampel memiliki Kategori Sampel, Kode Sampel, Label/Titik Sampling, dan daftar Parameter Uji + penugasan Analis (1 sampel boleh ditugaskan ke lebih dari 1 analis berdasarkan parameternya).
- Jika `Sampling Lokasi`, Admin membuat jadwal pada modul **Penjadwalan Sampling**: tanggal rencana sampling, lokasi/alamat, petugas pengambil sampel, status (`Terjadwal`, `Dalam Proses`, `Selesai`, `Dibatalkan`), dan tanggal aktual sampling.

### FR-05: Input Hasil Pengujian & Daftar Rumus Otomatis (Analis)
- Analis dapat memilih 2 mode input per parameter:
  1. **Mode Input Langsung (`direct`)**: langsung mengetik nilai hasil akhir (numerik atau teks, misal `0.12` atau `< 0.01`).
  2. **Mode Rumus Otomatis (`formula`)**: mengisi *raw data* pada form kalkulator sesuai tipe rumus, sistem menghitung nilai akhir otomatis dan menyimpan JSON *raw data*-nya.
- Daftar tipe rumus awal yang didukung sistem:
  - `dilution` (Faktor Pengenceran): `Hasil = Nilai_Terbaca * Faktor_Pengenceran`
  - `titration` (Titrasi Umum): `Hasil = ((V_titran - V_blanko) * Normalitas * BE * 1000) / V_sampel`
  - `gravimetry` (Gravimetri / TSS / TDS): `Hasil = ((Berat_Akhir_g - Berat_Awal_g) * 1000000) / V_sampel_mL`
  - `spectrophotometry` (Kurva Kalibrasi Linear): `Hasil = ((Absorbansi - Intercept) / Slope) * Faktor_Pengenceran`
  - `custom` (Ekspresi rumus kustom terparameterisasi JSON oleh Admin).
- Analis wajib mengisi **Tanggal Analisis**, lalu sistem otomatis menampilkan pratinjau status `MS`, `TMS`, atau `N/A`.

### FR-06: Verifikasi Berjenjang & Pengembalian (*Re-test*)
- Setiap tahap verifikasi (`Penyelia` $\rightarrow$ `Manajer Teknis` $\rightarrow$ `Kasi Kesmas`) hanya menampilkan tombol aksi **Verifikasi/Setujui** atau **Kembalikan/Re-test** (tanpa upload/gambar tanda tangan).
- Tombol **Kembalikan/Re-test** mewajibkan pengisian catatan alasan revisi.
- Semua aksi tercatat pada `verification_logs` (aktor, jabatan, tahap, aksi, catatan, dan tanggal-jam).

### FR-07: Penomoran & Cetak LHU (PDF)
- Saat Kasi Kesmas menekan **Verifikasi Akhir**, No. LHU dapat di-*generate* otomatis oleh sistem (misal format `{urut}/LHU-KIM/LABKESMAS/{bulan_romawi}/{tahun}`) ATAU diubah/diisi manual oleh petugas/Kasi.
- Dokumen **LHU PDF** memuat:
  1. Kop resmi Labkesmas Provinsi Kalimantan Barat — Bidang Kesmas Laboratorium Kimia.
  2. Identitas: No. LHU, No. FPPS, Tanggal Input/Terima, Tanggal Sampling, Tanggal Analisis, Nama Customer, Alamat Customer, Asal Sampel.
  3. Rincian per Sampel (Kode Sampel, Kategori Sampel, Titik/Label Sampel).
  4. Tabel Hasil Uji: Nama Parameter, Satuan, Metode Uji, Hasil Uji, Baku Mutu, Keterangan (`Memenuhi Syarat` / `Tidak Memenuhi Syarat` / `-`).
  5. Blok Pengesahan Sistem (tanpa gambar tanda tangan): daftar status *Terverifikasi Secara Elektronik Internal* oleh **Penyelia**, **Manajer Teknis**, dan **Kasi Kesmas** beserta Nama, NIP, Jabatan, dan Waktu Verifikasi.

### FR-08: Laporan Operasional & Rekapitulasi (PDF & Excel)
1. **Laporan Sampel & Parameter MS / TMS** (Format: PDF & `.xlsx`):
   - Filter: Rentang Tanggal (`request_date` / `sampling_date`), Kategori Sampel, Asal Sampel, Status (`Semua`, `MS`, `TMS`).
   - Kolom: No, Tanggal Input, Tanggal Sampling, No. FPPS, No. LHU, Nama Customer, Alamat, Asal Sampel, Kategori Sampel, Kode Sampel, Nama Parameter, Satuan, Hasil Uji, Baku Mutu, Status (`MS`/`TMS`).
2. **Laporan Rekapitulasi Bulanan & Tahunan** (Format: PDF & `.xlsx`):
   - Filter: Tahun & Bulan (atau Tahunan penuh).
   - Bagian 1: Ringkasan Total Permohonan (FPPS), Total Sampel, Total Parameter Diuji, Total `MS`, Total `TMS`, dan **Total Estimasi Pendapatan (Rp)** dari penjumlahan tarif.
   - Bagian 2: Rekap Jumlah Sampel & Estimasi Pendapatan per **Kategori Sampel**.
   - Bagian 3: Rekap Jumlah Sampel & Estimasi Pendapatan per **Asal Sampel** (`PT/CV`, `RSUD`, `Klinik`, `Puskesmas`, `Rumah Makan`, `Hotel`, `Lain-lain`).

### FR-09: Kontrak REST API Integrasi Web Mikrobiologi
- Autentikasi menggunakan `Authorization: Bearer <token>` (Laravel Sanctum).
- Karena 1 No. FPPS dapat memiliki pesanan berbeda dan sampel berbeda antar bidang serta LHU terpisah per bidang, pertukaran data dibatasi pada sinkronisasi referensi FPPS & Customer:

1. **Endpoint Tarik Data FPPS (`GET /api/v1/integration/fpps/{fpps_number}`)**
   - Mengembalikan status keberadaan FPPS di Lab Kimia dan metadata customer.
   - Contoh Response `200 OK`:
     - `fpps_number`, `request_date`, `status`, `customer` (`name`, `origin_type`, `address`), `total_samples`, `lhu_number`.
2. **Endpoint Kirim/Sinkronisasi FPPS (`POST /api/v1/integration/fpps-sync`)**
   - Menerima payload dari Web Mikrobiologi untuk mendaftarkan/menyamakan data customer dan referensi `external_fpps_ref`:
   - Field JSON Request:
     - `fpps_number` (string, required)
     - `request_date` (YYYY-MM-DD, required)
     - `customer.name` (string, required)
     - `customer.origin_type` (enum, required)
     - `customer.address` (string, required)
     - `customer.external_ref_id` (string, optional)
     - `notes` (string, optional)
   - Response `201 Created` / `200 OK`: mengembalikan ID referensi lokal beserta status sinkronisasi.

---

## 6. Kebutuhan Non-Fungsional & Acceptance Criteria

### 6.1 Non-Fungsional
- **Skalabilitas:** Dioptimalkan untuk $< 1.000$ hingga $> 10.000$ sampel/tahun dengan indeks database pada kolom tanggal, status, dan kategori.
- **Keamanan:** Enkripsi password (`bcrypt`/`argon2`), proteksi CSRF & SQL Injection (Eloquent ORM), RBAC middleware di setiap route, serta *audit trail* permanen.
- **UI/UX:** Antarmuka bersih berbasis Tailwind CSS dengan indikator badge warna jelas (`MS` = hijau, `TMS` = merah, `Revisi` = kuning/oranye, `Approved` = biru/emerald).

### 6.2 Acceptance Criteria Utama
1. Admin dapat menambah/mengubah baku mutu dan tarif per kategori sampel tanpa mengubah data LHU lama yang sudah diterbitkan.
2. Analis dapat menginput *raw data* untuk menghitung otomatis hasil uji maupun input nilai langsung, dan status `MS`/`TMS` langsung terevaluasi akurat.
3. Penyelia dapat mengembalikan hasil uji ke Analis dengan catatan revisi wajib, dan seluruh riwayatnya terlihat oleh Manajer Mutu.
4. Kasi Kesmas dapat mengesahkan LHU hanya dengan tombol verifikasi, mengisi/men-generate No. LHU, dan dokumen PDF LHU dapat langsung dicetak.
5. Laporan MS/TMS dan Rekapitulasi Bulanan/Tahunan dapat diunduh dalam format PDF dan Excel dengan perhitungan tarif yang akurat.

### 6.3 Rincian Teknis & Arsitektur Implementasi

**Struktur Vertical Fitur ( Dari Route → Validasi → Controller → View ):**

**1. Routing (`routes/web.php` & `routes/api.php`):**
- Auth routes: login/logout dengan role-based access
- Resource routes modul master (Admin): roles, users, customers, sample-categories, parameters, sample-category-parameters
- Resource routes modul pengujian: test-requests, sampling-schedules, samples, sample-test-parameters
- Route verifikasi berjenjang: POST verification-logs
- Route laporan: laporan MS/TMS, rekapitulasi, cetak LHU PDF
- Route integrasi REST API: endpoint mikrobiologi dengan Sanctum token

**2. Form Requests (Validasi Input):**
- LoginRequest, RegisterUserRequest, CreateTestRequestRequest
- CreateSampleCategoryParameterRequest, InputHasilUjiRequest
- VerifikasiRequest, GenerateLHURequest

**3. Controllers (Logika Bisnis):**
- AuthenticatedSessionController: login/logout dengan cek role
- DashboardController: metrik per role
- RoleController/UserController/CustomerController: CRUD master data
- SampleCategoryController/ParameterController: master data kimia
- SampleCategoryParameterController: pemetaan baku mutu & tarif
- TestRequestController: registrasi FPPS + workflow verifikasi
- SamplingScheduleController: jadwal sampling lokasi
- SampleController: manajemen sampel
- SampleTestParameterController: input hasil uji (mode direct/formula) + evaluasi MS/TMS otomatis
- VerificationLogController: catat setiap aksi verifikasi ke audit trail
- LaporanController: generate laporan MS/TMS, rekapitulasi, cetak LHU PDF
- ApiIntegrationController: endpoint GET/POST untuk sinkronisasi mikrobiologi

**4. Blade Views (Antarmuka Tailwind CSS):**
- auth/login.blade.php - Form login username/email
- dashboard.blade.php - Grid ringkasan metrik per role
- Master data views: CRUD untuk semua tabel master
- test-requests/create/show.blade.php - Form registrasi FPPS + detail
- penyelia/verify/manajer_teknis/validate/kasi/approve.blade.php - Verifikasi berjenjang
- sample-test-parameters/create-edit.blade.php - Dua tab: Mode Direct & Mode Formula
- laporan/ms-tms.blade.php, laporan/rekapitulasi.blade.php, laporan/lhu-pdf.blade.php - Export PDF/Excel
- integrasi.blade.php - Form sinkronisasi FPPS ke Web Mikrobiologi

**5. Eloquent Accessors & Mutators:**
- SampleTestParameter: getComplianceStatusAttribute() - otomatis MS/TMS/N/A
- TestRequest: getTotalTariffAttribute() - SUM(tariff_snapshot)
- Sample: getStatusBadgeAttribute() - warna per status

**6. Middleware RBAC:**
- role middleware: cek hak akses per role (admin_sistem, analis, penyelia, manajer_teknis, kasi_kesmas, manajer_mutu)
- permission middleware: cek modul tertentu sesuai matriks RBAC PRD

**7. Audit Trail Setup:**
- Setiap aksi penting merecat ke `audit_logs`: user, event, auditable_type & ID, old_values (JSON), new_values (JSON), ip_address

**8. Pol Evaluasi Otomatis `compliance_status`:**
- Logika di SampleTestParameterController berdasarkan comparison_type_snapshot:
  - range: MS jika min_value <= nilai <= max_value, selainnya TMS
  - max: MS jika nilai <= max_value, selainnya TMS
  - min: MS jika nilai >= min_value, selainnya TMS
  - exact: MS jika final_value_text == exact_value_snapshot (case-insensitive), selainnya TMS
  - none: langsung N/A

**9. Penghitungan total_tariff:**
- Setiap save sample_test_parameters: hitung ulang test_requests.total_tariff dari SUM(tariff_snapshot)

### 6.4 Peta Fitur per Role ( Berdasarkan Matriks RBAC PRD )

| Modul / Fitur | Admin | Analis | Penyelia | Manajer Teknis | Kasi Kesmas | Manajer Mutu |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| Manajemen Akun & Role | ✅ CRUD | - | - | - | - | - |
| Master Kategori, Parameter, Baku Mutu, Tarif | ✅ CRUD | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca |
| Master Customer | ✅ CRUD | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca |
| Input Registrasi FPPS & Sampel | ✅ CRUD | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca |
| Penjadwalan Sampling Lokasi | ✅ CRUD | 👁/↕ Update | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca |
| Penugasan Analis | ✅ CRUD | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca |
| Input Hasil Uji & Raw Data | ✅ CRUD | ✅ Create/Update | 👁 Baca | 👁 Baca | 👁 Baca | 👁 Baca |
| Verifikasi Tahap 1 (Penyelia) | 👁 Override | - | ✅ Approve/Re-test | - | - | 👁 Baca |
| Validasi Tahap 2 (Manajer Teknis) | 👁 Override | - | - | ✅ Approve/Return | - | 👁 Baca |
| Pengesahan Akhir LHU (Kasi Kesmas) | 👁 Override | - | - | - | ✅ Approve/Return | 👁 Baca |
| Cetak LHU (PDF) setelah Approved | ✅ Ya | ✅ Baca | ✅ Ya | ✅ Ya | ✅ Ya | ✅ Ya |
| Laporan MS/TMS & Rekapitulasi (PDF/Excel) | ✅ Ya | - | ✅ Ya | ✅ Ya | ✅ Ya | ✅ Ya |
| Audit Trail & Riwayat Revisi | ✅ Ya | 📜 Riwayat Sendiri | ✅ Ya | ✅ Ya | ✅ Ya | ✅ Ya |

*(Keterangan: ✅ = Full Access, 👁 = Read Only, ✅/↕ = Baca/Tulis Tergantung Konteks)*