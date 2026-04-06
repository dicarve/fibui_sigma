-- =============================================================================
-- Migration: Create `kegiatan` table
-- Database : fib_sigma
-- Description: Stores student organization event/activity application data
--              as described in GEMINI.md system specification.
-- =============================================================================

CREATE TABLE IF NOT EXISTS `kegiatan` (

    -- -------------------------------------------------------------------------
    -- Primary key
    -- -------------------------------------------------------------------------
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT
        COMMENT 'Primary key, auto-increment',

    -- -------------------------------------------------------------------------
    -- Nomor kegiatan unik (dibuat otomatis setelah insert)
    -- Format: YYYYMMDD + ID, contoh: 202604060001
    -- -------------------------------------------------------------------------
    `no_kegiatan` VARCHAR(30) NULL DEFAULT NULL
        COMMENT 'Nomor kegiatan unik, diisi otomatis setelah data disimpan',

    -- -------------------------------------------------------------------------
    -- Data kegiatan (dari GEMINI.md: Name of Event)
    -- -------------------------------------------------------------------------
    `nama_kegiatan` VARCHAR(255) NOT NULL
        COMMENT 'Nama / judul kegiatan yang diajukan',

    -- -------------------------------------------------------------------------
    -- Data organisasi mahasiswa (dari GEMINI.md: Name of Student Organization)
    -- -------------------------------------------------------------------------
    `nama_organisasi` VARCHAR(255) NOT NULL
        COMMENT 'Nama organisasi mahasiswa penyelenggara kegiatan',

    -- -------------------------------------------------------------------------
    -- Penanggung jawab kegiatan (dari GEMINI.md: Name of Event\'s Project Officer)
    -- -------------------------------------------------------------------------
    `nama_ketua_pelaksana` VARCHAR(255) NOT NULL
        COMMENT 'Nama ketua pelaksana / project officer kegiatan',

    -- -------------------------------------------------------------------------
    -- Lokasi kegiatan (dari GEMINI.md: Location of Event)
    -- Mencakup peminjaman fasilitas seperti ruang kelas dan auditorium
    -- -------------------------------------------------------------------------
    `lokasi` VARCHAR(255) NOT NULL
        COMMENT 'Lokasi / tempat penyelenggaraan kegiatan',

    `fasilitas_dipinjam` VARCHAR(255) NULL DEFAULT NULL
        COMMENT 'Fasilitas fakultas yang dipinjam, misal: Ruang Kelas 3.1, Auditorium',

    -- -------------------------------------------------------------------------
    -- Tanggal kegiatan (dari GEMINI.md: Date of Event - From and Until)
    -- -------------------------------------------------------------------------
    `tanggal_mulai` DATE NOT NULL
        COMMENT 'Tanggal mulai pelaksanaan kegiatan',

    `tanggal_selesai` DATE NOT NULL
        COMMENT 'Tanggal selesai pelaksanaan kegiatan',

    -- -------------------------------------------------------------------------
    -- Waktu kegiatan (dari GEMINI.md: Time of Event)
    -- -------------------------------------------------------------------------
    `waktu_mulai` TIME NOT NULL
        COMMENT 'Jam mulai pelaksanaan kegiatan (format HH:MM:SS)',

    `waktu_selesai` TIME NOT NULL
        COMMENT 'Jam selesai pelaksanaan kegiatan (format HH:MM:SS)',

    -- -------------------------------------------------------------------------
    -- Dokumen proposal (dari GEMINI.md: Event\'s Proposal Document)
    -- Menyimpan path file proposal yang diunggah
    -- -------------------------------------------------------------------------
    `dokumen_proposal` VARCHAR(500) NULL DEFAULT NULL
        COMMENT 'Path file dokumen proposal kegiatan yang diunggah',

    -- -------------------------------------------------------------------------
    -- Referensi pengguna (harus login untuk submit)
    -- Mengacu pada tabel `users` (Trongate user management)
    -- -------------------------------------------------------------------------
    `user_id` INT(11) UNSIGNED NOT NULL
        COMMENT 'ID pengguna yang mengajukan kegiatan, referensi ke tabel users',

    -- -------------------------------------------------------------------------
    -- Status persetujuan oleh Manajer Kemahasiswaan (Student Affairs)
    -- -------------------------------------------------------------------------
    `status_kemahasiswaan` ENUM('menunggu', 'disetujui', 'ditolak') NOT NULL DEFAULT 'menunggu'
        COMMENT 'Status persetujuan oleh Manajer Kemahasiswaan Fakultas',

    `catatan_kemahasiswaan` TEXT NULL DEFAULT NULL
        COMMENT 'Catatan atau keterangan dari Manajer Kemahasiswaan',

    -- -------------------------------------------------------------------------
    -- Status persetujuan oleh Manajer Umum (General Affairs)
    -- Khusus untuk permohonan peminjaman fasilitas
    -- -------------------------------------------------------------------------
    `status_umum` ENUM('menunggu', 'disetujui', 'ditolak') NOT NULL DEFAULT 'menunggu'
        COMMENT 'Status persetujuan oleh Manajer Umum Fakultas (untuk peminjaman fasilitas)',

    `catatan_umum` TEXT NULL DEFAULT NULL
        COMMENT 'Catatan atau keterangan dari Manajer Umum',

    -- -------------------------------------------------------------------------
    -- Timestamps
    -- -------------------------------------------------------------------------
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        COMMENT 'Waktu data kegiatan dibuat / diajukan',

    `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
        COMMENT 'Waktu data kegiatan terakhir diperbarui',

    -- -------------------------------------------------------------------------
    -- Constraints & Indexes
    -- -------------------------------------------------------------------------
    PRIMARY KEY (`id`),

    -- Index unik untuk nomor kegiatan
    UNIQUE KEY `idx_no_kegiatan` (`no_kegiatan`),

    -- Index untuk mempercepat filter berdasarkan status persetujuan
    KEY `idx_status_kemahasiswaan` (`status_kemahasiswaan`),
    KEY `idx_status_umum` (`status_umum`),

    -- Index untuk filter berdasarkan user/pengirim
    KEY `idx_user_id` (`user_id`),

    -- Index untuk filter berdasarkan tanggal kegiatan
    KEY `idx_tanggal_mulai` (`tanggal_mulai`)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Tabel data pengajuan kegiatan / aktivitas organisasi mahasiswa';
