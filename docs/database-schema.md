# Database Schema Design
## Sistem Informasi Manajemen Laboratorium (LIMS) — Bidang Kesmas Laboratorium Kimia
**DBMS:** MySQL 8.0+ (`InnoDB`, Charset `utf8mb4`, Collation `utf8mb4_unicode_ci`)  
**ORM Target:** Laravel Eloquent + Laravel Sanctum  

---

## 1. Diagram Relasi Konseptual (ERD)

    roles ──< users
                |
                +──< sampling_schedules (officer_id)
                +──< sample_test_parameters (assigned_analyst_id)
                +──< verification_logs (actor_id)
                +──< audit_logs (user_id)

    customers ──< test_requests (FPPS) ──< sampling_schedules
                        |
                        +──< samples ──< sample_test_parameters ──< verification_logs
                                |                   ^
                                v                   |
                        sample_categories ──< sample_category_parameters >── parameters

    (Tabel pendukung sistem: integration_logs, personal_access_tokens)

---

## 2. Daftar Tabel & Spesifikasi Kolom

### 2.1 `roles`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID unik role |
| `slug` | `VARCHAR(50)` | UNIQUE, NOT NULL | `admin_sistem`, `analis`, `penyelia`, `manajer_teknis`, `manajer_mutu`, `kasi_kesmas` |
| `name` | `VARCHAR(100)` | NOT NULL | Nama tampilan role |
| `description` | `TEXT` | NULL | Deskripsi hak akses |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |

### 2.2 `users`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID unik user |
| `role_id` | `BIGINT UNSIGNED` | FK -> `roles.id`, NOT NULL | Peran utama pengguna |
| `name` | `VARCHAR(150)` | NOT NULL | Nama lengkap beserta gelar |
| `username` | `VARCHAR(80)` | UNIQUE, NOT NULL | Username login |
| `email` | `VARCHAR(150)` | UNIQUE, NULL | Email kantor |
| `nip` | `VARCHAR(50)` | NULL | NIP / Nomor pegawai |
| `position_title` | `VARCHAR(150)` | NULL | Jabatan resmi (tampil di LHU) |
| `password` | `VARCHAR(255)` | NOT NULL | Hash password |
| `is_active` | `BOOLEAN` | DEFAULT `1` | Status aktif akun |
| `remember_token` | `VARCHAR(100)` | NULL | Token sesi Laravel |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |
| `deleted_at` | `TIMESTAMP` | NULL | Soft delete |

### 2.3 `customers`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID customer |
| `name` | `VARCHAR(200)` | NOT NULL, INDEX | Nama customer / instansi |
| `origin_type` | `ENUM` | NOT NULL, INDEX | `'PT/CV'`, `'RSUD'`, `'Klinik'`, `'Puskesmas'`, `'Rumah Makan'`, `'Hotel'`, `'Lain-lain'` |
| `address` | `TEXT` | NOT NULL | Alamat customer |
| `phone` | `VARCHAR(50)` | NULL | Nomor kontak (opsional) |
| `external_ref_id` | `VARCHAR(100)` | NULL, INDEX | Referensi ID dari Web Mikrobiologi |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |
| `deleted_at` | `TIMESTAMP` | NULL | Soft delete |

### 2.4 `sample_categories`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID kategori sampel |
| `code` | `VARCHAR(50)` | UNIQUE, NOT NULL | Kode kategori |
| `name` | `VARCHAR(150)` | UNIQUE, NOT NULL | Nama kategori (21 kategori awal) |
| `has_quality_standard` | `BOOLEAN` | DEFAULT `1` | `0` untuk *Air Limbah Tanpa Baku Mutu* |
| `description` | `TEXT` | NULL | Keterangan / acuan umum |
| `is_active` | `BOOLEAN` | DEFAULT `1` | Status aktif |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |

### 2.5 `parameters`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID parameter |
| `code` | `VARCHAR(50)` | UNIQUE, NOT NULL | Kode parameter |
| `name` | `VARCHAR(150)` | NOT NULL, INDEX | Nama parameter kimia |
| `default_unit` | `VARCHAR(50)` | NULL | Satuan default |
| `test_method` | `VARCHAR(150)` | NULL | Metode uji (SNI/APHA/dll.) |
| `default_formula_type` | `ENUM` | DEFAULT `'direct'` | `'direct'`, `'dilution'`, `'titration'`, `'gravimetry'`, `'spectrophotometry'`, `'custom'` |
| `formula_schema` | `JSON` | NULL | Definisi variabel input *raw data* & ekspresi rumus |
| `is_active` | `BOOLEAN` | DEFAULT `1` | Status aktif |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |

### 2.6 `sample_category_parameters`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID pemetaan |
| `sample_category_id` | `BIGINT UNSIGNED` | FK -> `sample_categories.id`, NOT NULL | Kategori sampel |
| `parameter_id` | `BIGINT UNSIGNED` | FK -> `parameters.id`, NOT NULL | Parameter uji |
| `unit` | `VARCHAR(50)` | NULL | Satuan spesifik kategori |
| `comparison_type` | `ENUM` | DEFAULT `'max'`, NOT NULL | `'range'`, `'max'`, `'min'`, `'exact'`, `'none'` |
| `min_value` | `DECIMAL(15,4)` | NULL | Batas bawah (`range` / `min`) |
| `max_value` | `DECIMAL(15,4)` | NULL | Batas atas (`range` / `max`) |
| `exact_value` | `VARCHAR(255)` | NULL | Nilai teks standar (`exact`) |
| `standard_label` | `VARCHAR(255)` | NOT NULL | Teks tampilan di LHU |
| `tariff` | `DECIMAL(15,2)` | DEFAULT `0.00`, NOT NULL | Tarif uji (IDR) |
| `regulation_ref` | `VARCHAR(255)` | NULL | Acuan regulasi baku mutu |
| `is_active` | `BOOLEAN` | DEFAULT `1` | Status aktif |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |

### 2.7 `test_requests`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID FPPS |
| `fpps_number` | `VARCHAR(100)` | UNIQUE, NOT NULL | No. FPPS manual mengikuti loket depan |
| `lhu_number` | `VARCHAR(100)` | UNIQUE, NULL | No. LHU (generate/manual saat approved) |
| `customer_id` | `BIGINT UNSIGNED` | FK -> `customers.id`, NOT NULL | Relasi customer |
| `request_date` | `DATE` | NOT NULL, INDEX | Tanggal input di web (otomatis) |
| `delivery_type` | `ENUM` | NOT NULL | `'antar_sendiri'`, `'sampling_lokasi'` |
| `sampling_date` | `DATE` | NULL, INDEX | Tanggal pengambilan sampel |
| `total_samples` | `INT UNSIGNED` | DEFAULT `1`, NOT NULL | Jumlah sampel |
| `total_tariff` | `DECIMAL(15,2)` | DEFAULT `0.00`, NOT NULL | Akumulasi tarif parameter |
| `status` | `ENUM` | NOT NULL, INDEX | `'scheduled_sampling'`, `'registered'`, `'in_testing'`, `'pending_penyelia'`, `'pending_manajer_teknis'`, `'pending_kasi'`, `'approved'`, `'revision'` |
| `source_system` | `ENUM` | DEFAULT `'internal'` | `'internal'`, `'mikrobiologi_api'` |
| `external_fpps_ref` | `VARCHAR(100)` | NULL, INDEX | Referensi FPPS dari Web Mikrobiologi |
| `notes` | `TEXT` | NULL | Catatan permohonan |
| `created_by` | `BIGINT UNSIGNED` | FK -> `users.id`, NOT NULL | Admin yang menginput |
| `approved_at` | `DATETIME` | NULL | Waktu verifikasi akhir Kasi Kesmas |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |
| `deleted_at` | `TIMESTAMP` | NULL | Soft delete |

### 2.8 `sampling_schedules`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID jadwal |
| `test_request_id` | `BIGINT UNSIGNED` | FK -> `test_requests.id`, NOT NULL | Relasi FPPS |
| `planned_date` | `DATE` | NOT NULL, INDEX | Tanggal rencana sampling |
| `actual_date` | `DATETIME` | NULL | Tanggal realisasi sampling |
| `location_address` | `TEXT` | NOT NULL | Alamat lokasi sampling |
| `officer_id` | `BIGINT UNSIGNED` | FK -> `users.id`, NULL | Petugas sampling internal |
| `officer_name` | `VARCHAR(150)` | NULL | Nama petugas (teks/tim) |
| `status` | `ENUM` | DEFAULT `'scheduled'`, INDEX | `'scheduled'`, `'in_progress'`, `'completed'`, `'cancelled'` |
| `notes` | `TEXT` | NULL | Catatan lapangan |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |

### 2.9 `samples`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID sampel |
| `test_request_id` | `BIGINT UNSIGNED` | FK -> `test_requests.id`, NOT NULL | Relasi FPPS |
| `sample_category_id` | `BIGINT UNSIGNED` | FK -> `sample_categories.id`, NOT NULL | Kategori sampel |
| `sample_code` | `VARCHAR(100)` | UNIQUE, NOT NULL | Kode unik sampel lab |
| `sample_label` | `VARCHAR(150)` | NULL | Nama/titik sampling |
| `condition_notes` | `TEXT` | NULL | Kondisi fisik sampel |
| `status` | `ENUM` | NOT NULL, INDEX | `'pending'`, `'in_testing'`, `'pending_penyelia'`, `'pending_manajer_teknis'`, `'pending_kasi'`, `'approved'`, `'revision'` |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |
| `deleted_at` | `TIMESTAMP` | NULL | Soft delete |

### 2.10 `sample_test_parameters`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID item parameter |
| `sample_id` | `BIGINT UNSIGNED` | FK -> `samples.id`, NOT NULL | Relasi sampel |
| `sample_category_parameter_id` | `BIGINT UNSIGNED` | FK -> `sample_category_parameters.id`, NOT NULL | Relasi master baku mutu |
| `assigned_analyst_id` | `BIGINT UNSIGNED` | FK -> `users.id`, NULL, INDEX | Analis penanggung jawab |
| `analysis_date` | `DATE` | NULL, INDEX | Tanggal analisis |
| `input_mode` | `ENUM` | DEFAULT `'direct'` | `'direct'`, `'formula'` |
| `formula_type_used` | `VARCHAR(50)` | NULL | Tipe rumus yang digunakan |
| `raw_data` | `JSON` | NULL | Data mentah input rumus |
| `calculated_value` | `DECIMAL(15,4)` | NULL | Hasil kalkulasi rumus |
| `final_value_numeric` | `DECIMAL(15,4)` | NULL | Hasil akhir numerik (untuk pembanding) |
| `final_value_text` | `VARCHAR(255)` | NULL | Hasil akhir tampilan/teks |
| `compliance_status` | `ENUM` | DEFAULT `'PENDING'`, INDEX | `'PENDING'`, `'MS'`, `'TMS'`, `'N/A'` |
| `item_status` | `ENUM` | DEFAULT `'assigned'`, INDEX | `'assigned'`, `'submitted'`, `'revision_requested'`, `'verified_penyelia'`, `'validated_mt'`, `'approved'` |
| `revision_notes` | `TEXT` | NULL | Catatan pengembalian (*re-test*) |
| `unit_snapshot` | `VARCHAR(50)` | NULL | Snapshot satuan |
| `comparison_type_snapshot` | `ENUM` | NOT NULL | `'range'`, `'max'`, `'min'`, `'exact'`, `'none'` |
| `min_value_snapshot` | `DECIMAL(15,4)` | NULL | Snapshot batas bawah |
| `max_value_snapshot` | `DECIMAL(15,4)` | NULL | Snapshot batas atas |
| `exact_value_snapshot` | `VARCHAR(255)` | NULL | Snapshot teks standar |
| `standard_label_snapshot` | `VARCHAR(255)` | NOT NULL | Snapshot teks baku mutu |
| `tariff_snapshot` | `DECIMAL(15,2)` | DEFAULT `0.00`, NOT NULL | Snapshot tarif parameter |
| `submitted_at` | `DATETIME` | NULL | Waktu submit oleh analis |
| `created_at` | `TIMESTAMP` | NULL | |
| `updated_at` | `TIMESTAMP` | NULL | |

### 2.11 `verification_logs`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID log |
| `test_request_id` | `BIGINT UNSIGNED` | FK -> `test_requests.id`, NOT NULL | Relasi FPPS |
| `sample_id` | `BIGINT UNSIGNED` | FK -> `samples.id`, NULL | Relasi sampel |
| `sample_test_parameter_id` | `BIGINT UNSIGNED` | FK -> `sample_test_parameters.id`, NULL | Relasi parameter |
| `actor_id` | `BIGINT UNSIGNED` | FK -> `users.id`, NOT NULL | User pelaku aksi |
| `role_snapshot` | `VARCHAR(50)` | NOT NULL | Role saat verifikasi |
| `stage` | `ENUM` | NOT NULL, INDEX | `'analis_submit'`, `'penyelia_verify'`, `'manajer_teknis_validate'`, `'kasi_approve'` |
| `action` | `ENUM` | NOT NULL | `'submit'`, `'approve'`, `'reject_revision'` |
| `notes` | `TEXT` | NULL | Catatan verifikasi / alasan revisi |
| `created_at` | `TIMESTAMP` | NOT NULL | Timestamp verifikasi |

### 2.12 `integration_logs`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID log API |
| `partner_system` | `VARCHAR(100)` | DEFAULT `'mikrobiologi'`, NOT NULL | Sistem mitra |
| `direction` | `ENUM` | NOT NULL | `'inbound'`, `'outbound'` |
| `endpoint` | `VARCHAR(255)` | NOT NULL | Endpoint API |
| `fpps_number` | `VARCHAR(100)` | NULL, INDEX | No. FPPS terkait |
| `http_status` | `SMALLINT UNSIGNED` | NULL | Kode HTTP |
| `request_payload` | `JSON` | NULL | Body request |
| `response_payload` | `JSON` | NULL | Body response |
| `status` | `ENUM` | NOT NULL | `'success'`, `'failed'` |
| `created_at` | `TIMESTAMP` | NOT NULL | |

### 2.13 `audit_logs`
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | ID audit |
| `user_id` | `BIGINT UNSIGNED` | FK -> `users.id`, NULL | Pelaku |
| `event` | `VARCHAR(50)` | NOT NULL | Jenis aksi |
| `auditable_type` | `VARCHAR(150)` | NOT NULL | Nama model |
| `auditable_id` | `BIGINT UNSIGNED` | NOT NULL | ID record |
| `old_values` | `JSON` | NULL | Nilai lama |
| `new_values` | `JSON` | NULL | Nilai baru |
| `ip_address` | `VARCHAR(45)` | NULL | IP address |
| `created_at` | `TIMESTAMP` | NOT NULL | |

### 2.14 `personal_access_tokens` (Standar Laravel Sanctum untuk API)
Menyimpan Bearer Token untuk autentikasi integrasi REST API dari Web Bidang Mikrobiologi (`tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `timestamps`).

---

## 3. SQL DDL Lengkap (MySQL 8.0+)

~~~sql
CREATE TABLE roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(150) NULL UNIQUE,
    nip VARCHAR(50) NULL,
    position_title VARCHAR(150) NULL,
    password VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE customers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    origin_type ENUM('PT/CV','RSUD','Klinik','Puskesmas','Rumah Makan','Hotel','Lain-lain') NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(50) NULL,
    external_ref_id VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX idx_customers_name (name),
    INDEX idx_customers_origin (origin_type),
    INDEX idx_customers_ext (external_ref_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sample_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL UNIQUE,
    has_quality_standard TINYINT(1) NOT NULL DEFAULT 1,
    description TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE parameters (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    default_unit VARCHAR(50) NULL,
    test_method VARCHAR(150) NULL,
    default_formula_type ENUM('direct','dilution','titration','gravimetry','spectrophotometry','custom') NOT NULL DEFAULT 'direct',
    formula_schema JSON NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_parameters_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sample_category_parameters (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sample_category_id BIGINT UNSIGNED NOT NULL,
    parameter_id BIGINT UNSIGNED NOT NULL,
    unit VARCHAR(50) NULL,
    comparison_type ENUM('range','max','min','exact','none') NOT NULL DEFAULT 'max',
    min_value DECIMAL(15,4) NULL,
    max_value DECIMAL(15,4) NULL,
    exact_value VARCHAR(255) NULL,
    standard_label VARCHAR(255) NOT NULL,
    tariff DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    regulation_ref VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY uq_category_parameter (sample_category_id, parameter_id),
    CONSTRAINT fk_scp_category FOREIGN KEY (sample_category_id) REFERENCES sample_categories(id),
    CONSTRAINT fk_scp_parameter FOREIGN KEY (parameter_id) REFERENCES parameters(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE test_requests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fpps_number VARCHAR(100) NOT NULL UNIQUE,
    lhu_number VARCHAR(100) NULL UNIQUE,
    customer_id BIGINT UNSIGNED NOT NULL,
    request_date DATE NOT NULL,
    delivery_type ENUM('antar_sendiri','sampling_lokasi') NOT NULL,
    sampling_date DATE NULL,
    total_samples INT UNSIGNED NOT NULL DEFAULT 1,
    total_tariff DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    status ENUM('scheduled_sampling','registered','in_testing','pending_penyelia','pending_manajer_teknis','pending_kasi','approved','revision') NOT NULL,
    source_system ENUM('internal','mikrobiologi_api') NOT NULL DEFAULT 'internal',
    external_fpps_ref VARCHAR(100) NULL,
    notes TEXT NULL,
    created_by BIGINT UNSIGNED NOT NULL,
    approved_at DATETIME NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX idx_tr_request_date (request_date),
    INDEX idx_tr_sampling_date (sampling_date),
    INDEX idx_tr_status (status),
    INDEX idx_tr_ext_fpps (external_fpps_ref),
    CONSTRAINT fk_tr_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
    CONSTRAINT fk_tr_created_by FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sampling_schedules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    test_request_id BIGINT UNSIGNED NOT NULL,
    planned_date DATE NOT NULL,
    actual_date DATETIME NULL,
    location_address TEXT NOT NULL,
    officer_id BIGINT UNSIGNED NULL,
    officer_name VARCHAR(150) NULL,
    status ENUM('scheduled','in_progress','completed','cancelled') NOT NULL DEFAULT 'scheduled',
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_ss_planned_date (planned_date),
    INDEX idx_ss_status (status),
    CONSTRAINT fk_ss_request FOREIGN KEY (test_request_id) REFERENCES test_requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_ss_officer FOREIGN KEY (officer_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE samples (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    test_request_id BIGINT UNSIGNED NOT NULL,
    sample_category_id BIGINT UNSIGNED NOT NULL,
    sample_code VARCHAR(100) NOT NULL UNIQUE,
    sample_label VARCHAR(150) NULL,
    condition_notes TEXT NULL,
    status ENUM('pending','in_testing','pending_penyelia','pending_manajer_teknis','pending_kasi','approved','revision') NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX idx_samples_status (status),
    CONSTRAINT fk_samples_request FOREIGN KEY (test_request_id) REFERENCES test_requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_samples_category FOREIGN KEY (sample_category_id) REFERENCES sample_categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sample_test_parameters (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sample_id BIGINT UNSIGNED NOT NULL,
    sample_category_parameter_id BIGINT UNSIGNED NOT NULL,
    assigned_analyst_id BIGINT UNSIGNED NULL,
    analysis_date DATE NULL,
    input_mode ENUM('direct','formula') NOT NULL DEFAULT 'direct',
    formula_type_used VARCHAR(50) NULL,
    raw_data JSON NULL,
    calculated_value DECIMAL(15,4) NULL,
    final_value_numeric DECIMAL(15,4) NULL,
    final_value_text VARCHAR(255) NULL,
    compliance_status ENUM('PENDING','MS','TMS','N/A') NOT NULL DEFAULT 'PENDING',
    item_status ENUM('assigned','submitted','revision_requested','verified_penyelia','validated_mt','approved') NOT NULL DEFAULT 'assigned',
    revision_notes TEXT NULL,
    unit_snapshot VARCHAR(50) NULL,
    comparison_type_snapshot ENUM('range','max','min','exact','none') NOT NULL,
    min_value_snapshot DECIMAL(15,4) NULL,
    max_value_snapshot DECIMAL(15,4) NULL,
    exact_value_snapshot VARCHAR(255) NULL,
    standard_label_snapshot VARCHAR(255) NOT NULL,
    tariff_snapshot DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    submitted_at DATETIME NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_stp_analyst (assigned_analyst_id),
    INDEX idx_stp_analysis_date (analysis_date),
    INDEX idx_stp_compliance (compliance_status),
    INDEX idx_stp_item_status (item_status),
    CONSTRAINT fk_stp_sample FOREIGN KEY (sample_id) REFERENCES samples(id) ON DELETE CASCADE,
    CONSTRAINT fk_stp_scp FOREIGN KEY (sample_category_parameter_id) REFERENCES sample_category_parameters(id),
    CONSTRAINT fk_stp_analyst FOREIGN KEY (assigned_analyst_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE verification_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    test_request_id BIGINT UNSIGNED NOT NULL,
    sample_id BIGINT UNSIGNED NULL,
    sample_test_parameter_id BIGINT UNSIGNED NULL,
    actor_id BIGINT UNSIGNED NOT NULL,
    role_snapshot VARCHAR(50) NOT NULL,
    stage ENUM('analis_submit','penyelia_verify','manajer_teknis_validate','kasi_approve') NOT NULL,
    action ENUM('submit','approve','reject_revision') NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_vl_stage (stage),
    CONSTRAINT fk_vl_request FOREIGN KEY (test_request_id) REFERENCES test_requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_vl_sample FOREIGN KEY (sample_id) REFERENCES samples(id) ON DELETE SET NULL,
    CONSTRAINT fk_vl_stp FOREIGN KEY (sample_test_parameter_id) REFERENCES sample_test_parameters(id) ON DELETE SET NULL,
    CONSTRAINT fk_vl_actor FOREIGN KEY (actor_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE integration_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    partner_system VARCHAR(100) NOT NULL DEFAULT 'mikrobiologi',
    direction ENUM('inbound','outbound') NOT NULL,
    endpoint VARCHAR(255) NOT NULL,
    fpps_number VARCHAR(100) NULL,
    http_status SMALLINT UNSIGNED NULL,
    request_payload JSON NULL,
    response_payload JSON NULL,
    status ENUM('success','failed') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_il_fpps (fpps_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    event VARCHAR(50) NOT NULL,
    auditable_type VARCHAR(150) NOT NULL,
    auditable_id BIGINT UNSIGNED NOT NULL,
    old_values JSON NULL,
    new_values JSON NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_al_auditable (auditable_type, auditable_id),
    CONSTRAINT fk_al_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
~~~

---

## 4. Spesifikasi Data Awal (*Database Seeder*)

### 4.1 Seeder `roles`
- `admin_sistem` — Admin Sistem
- `analis` — Analis Laboratorium Kimia
- `penyelia` — Penyelia
- `manajer_teknis` — Manajer Teknis
- `manajer_mutu` — Manajer Mutu
- `kasi_kesmas` — Kasi Kesmas / Kepala Lab

### 4.2 Seeder `sample_categories` (21 Kategori Awal)
| Kode | Nama Kategori | `has_quality_standard` |
| :--- | :--- | :---: |
| `AIR-MINUM` | Air Minum | `1` |
| `AIR-BERSIH` | Air Bersih / Hygiene Sanitasi | `1` |
| `SUNGAI-K1` | Air Sungai Kelas 1 | `1` |
| `SUNGAI-K2` | Air Sungai Kelas 2 | `1` |
| `SUNGAI-K3` | Air Sungai Kelas 3 | `1` |
| `LIMBAH-FASYANKES` | Air Limbah Fasyankes | `1` |
| `LIMBAH-DOMESTIK` | Air Limbah Domestik | `1` |
| `LIMBAH-DRAINASE` | Air Limbah Drainase | `1` |
| `LIMBAH-MEDIA` | Air Limbah Media Air | `1` |
| `LIMBAH-PENYIRAMAN` | Air Limbah Penyiraman | `1` |
| `LIMBAH-OLITRAP` | Air Limbah Oli Trap | `1` |
| `LIMBAH-SPBU` | Air Limbah SPBU | `1` |
| `LIMBAH-NON-BM` | Air Limbah Tanpa Baku Mutu | `0` |
| `LIMBAH-PERIKANAN` | Air Limbah Hasil Perikanan | `1` |
| `LIMBAH-TAMBANG-BAUKSIT` | Air Limbah Penambangan Bauksit | `1` |
| `LIMBAH-CUCI-BAUKSIT` | Air Limbah Pencucian Bauksit | `1` |
| `KEBISINGAN` | Kebisingan Lingkungan | `1` |
| `LINGKUNGAN-KERJA` | Lingkungan Kerja | `1` |
| `EMISI-GENSET` | Emisi Genset | `1` |
| `UDARA-AMBIEN` | Udara Ambien | `1` |
| `AIR-HEMODIALISIS` | Air Hemodialisis / RO | `1` |

---

## 5. Aturan Integritas & Evaluasi Otomatis
1. **Evaluasi Otomatis `compliance_status`:**
   - `none`: langsung set `N/A`.
   - `range`: `MS` jika `final_value_numeric >= min_value_snapshot && final_value_numeric <= max_value_snapshot`, selain itu `TMS`.
   - `max`: `MS` jika `final_value_numeric <= max_value_snapshot`, selain itu `TMS`.
   - `min`: `MS` jika `final_value_numeric >= min_value_snapshot`, selain itu `TMS`.
   - `exact`: `MS` jika `LOWER(TRIM(final_value_text)) == LOWER(TRIM(exact_value_snapshot))`, selain itu `TMS`.
2. **Konsistensi Tarif:** Setiap kali parameter ditambah/dihapus dari sampel, `test_requests.total_tariff` wajib dihitung ulang dari `SUM(sample_test_parameters.tariff_snapshot)`.