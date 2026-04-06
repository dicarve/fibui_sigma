<?php
date_default_timezone_set('Asia/Jakarta');

class Kegiatan extends Trongate {

	/**
	 * Tampilkan halaman depan.
	 *
	 * @return void
	 */
	public function index(): void {
		$this->security->make_sure_allowed();
		
	    $this->view('form_kegiatan');
	}


	/**
	 * Tampilkan halaman kelola kegiatan.
	 *
	 * @return void
	 */
    public function manage(): void {
        $this->security->make_sure_allowed();
        
        $limit = $this->get_limit();
        $offset = $this->get_offset();
        
        // Get search criteria from GET parameters
        $search_criteria = $this->_get_search_criteria();
        
        // Fetch filtered and paginated records
        $rows = $this->model->get_filtered_paginated($search_criteria, $limit, $offset);
        $rows = $this->model->prepare_records_for_display($rows);
        $total_rows = $this->model->count_filtered($search_criteria);
  
        $data = [
            'rows' => $rows,
            'pagination_data' => $this->get_pagination_data($limit, $total_rows),
            'view_module' => $this->module_name,
            'view_file' => 'manage',
            'per_page_options' => $this->per_page_options,
            'selected_per_page' => $this->get_selected_per_page(),
            'page_title' => 'Data Kegiatan Mahasiswa',
            'page_description' => 'Kelola data kegiatan mahasiswa.',
            'search_criteria' => $search_criteria // Pass search criteria to view
        ];
        
        $this->view('../../administrators/views/admin', $data);
    }

    /**
     * Ambil kriteria pencarian dari parameter GET.
     * Kunci array harus sesuai dengan nama kolom pada tabel `kegiatan`.
     *
     * @return array Kriteria pencarian yang sudah disanitasi
     */
    private function _get_search_criteria(): array {
        $criteria = [
            // Nomor kegiatan — pencarian exact match
            'no_kegiatan'          => trim(strip_tags($_GET['no_kegiatan'] ?? '')),
            // Nama kegiatan — pencarian LIKE (sebagian teks)
            'nama_kegiatan'        => trim(strip_tags($_GET['nama_kegiatan'] ?? '')),
            // Nama organisasi — pencarian LIKE (sebagian teks)
            'organisasi'      => trim(strip_tags($_GET['organisasi'] ?? '')),
            // Status persetujuan Kemahasiswaan — exact match (ENUM)
            'status_kemahasiswaan' => trim(strip_tags($_GET['status_kemahasiswaan'] ?? ''))
        ];
        return $criteria;
    }

	/**
	 * Proses pengiriman form pengajuan kegiatan ke database.
	 *
	 * Melakukan validasi field wajib, upload dokumen proposal,
	 * menyimpan data ke tabel `kegiatan`, dan menghasilkan nomor kegiatan.
	 *
	 * @return void
	 */
	public function kirim(): void {

		// ---------------------------------------------------------------
		// Validasi field teks wajib (sesuai kolom tabel `kegiatan`)
		// ---------------------------------------------------------------
		$validasi = [
			'nama_kegiatan'        => ['label' => 'Nama kegiatan',           'required' => true],
			'organisasi'      => ['label' => 'Nama organisasi',          'required' => true],
			'nama_ketua_pelaksana' => ['label' => 'Nama ketua pelaksana',     'required' => true],
			'lokasi'               => ['label' => 'Lokasi kegiatan',          'required' => true],
			'tanggal_mulai'        => ['label' => 'Tanggal mulai',            'required' => true],
			'tanggal_selesai'      => ['label' => 'Tanggal selesai',          'required' => true],
			'waktu_mulai'          => ['label' => 'Jam mulai',                'required' => true],
			'waktu_selesai'        => ['label' => 'Jam selesai',              'required' => true],
		];

		if ($this->validation->run($validasi) !== true) {
			set_flashdata('Maaf, data yang Anda masukkan tidak lengkap. Harap isi semua field yang wajib.');
			redirect('kegiatan');
		}

		// ---------------------------------------------------------------
		// Validasi file dokumen proposal (PDF/DOC, maks 10MB = 10000KB)
		// ---------------------------------------------------------------
		$this->validation->set_rules(
			'dokumen_proposal',
			'Dokumen proposal',
			'required|max_size[10000]'
		);

		if ($this->validation->run() !== true) {
			set_flashdata('Maaf, dokumen proposal belum dipilih atau ukuran file melebihi 10MB.');
			redirect('kegiatan');
		}

		// ---------------------------------------------------------------
		// Susun data kegiatan sesuai kolom tabel `kegiatan`
		// ---------------------------------------------------------------
		$data_kegiatan = [
			'no_kegiatan'          => null,                               // Diisi setelah insert
			'nama_kegiatan'        => post('nama_kegiatan',        true),
			'organisasi'      	   => post('organisasi',      true),
			'nama_ketua_pelaksana' => post('nama_ketua_pelaksana', true),
			'lokasi'               => post('lokasi',               true),
			'fasilitas_dipinjam'   => post('fasilitas_dipinjam',   true) ?: null, // Opsional
			'tanggal_mulai'        => post('tanggal_mulai',        true),
			'tanggal_selesai'      => post('tanggal_selesai',      true),
			'waktu_mulai'          => post('waktu_mulai',          true),
			'waktu_selesai'        => post('waktu_selesai',        true),
			'dokumen_proposal'     => null,                               // Diisi setelah upload
			'user_id'              => $this->tokens->get_user_id(),       // ID pengguna yang login
			'status_kemahasiswaan' => 'menunggu',                         // Default: menunggu persetujuan
			'status_umum'          => 'menunggu',                         // Default: menunggu persetujuan
		];

		// ---------------------------------------------------------------
		// Upload dokumen proposal ke folder uploads/dokumen_proposal/
		// ---------------------------------------------------------------
		$config_upload = [
			'make_rand_name' => true,                    // Nama file diacak untuk menghindari konflik
			'destination'    => 'dokumen_proposal',      // Folder tujuan upload
		];
		$file_info = $this->file->upload($config_upload);

		// Simpan path file hasil upload ke data kegiatan
		$data_kegiatan['dokumen_proposal'] = $file_info['file_path'];

		// ---------------------------------------------------------------
		// Simpan data kegiatan ke database dan dapatkan ID baris baru
		// ---------------------------------------------------------------
		$id_kegiatan = $this->db->insert($data_kegiatan, 'kegiatan');

		// ---------------------------------------------------------------
		// Buat nomor kegiatan unik berformat YYYYMMDD + ID
		// Contoh: 20260406001
		// ---------------------------------------------------------------
		$nomor_kegiatan = self::buatNomorKegiatan($id_kegiatan);
		$sql_update     = 'UPDATE `kegiatan` SET `no_kegiatan` = :no_kegiatan WHERE `id` = :auto_id';
		$params_update  = [
			'no_kegiatan' => $nomor_kegiatan,
			'auto_id'     => $id_kegiatan,
		];
		$this->db->query_bind($sql_update, $params_update);

		// ---------------------------------------------------------------
		// Tampilkan halaman notifikasi keberhasilan
		// ---------------------------------------------------------------
		$view_data['judul'] = 'Pengajuan Berhasil Dikirim';
		$view_data['pesan'] = 'Pengajuan kegiatan <em><strong>'
			. htmlspecialchars($data_kegiatan['nama_kegiatan'], ENT_QUOTES, 'UTF-8')
			. '</strong></em> oleh organisasi <strong>'
			. htmlspecialchars($data_kegiatan['organisasi'], ENT_QUOTES, 'UTF-8')
			. '</strong> telah berhasil disimpan dan sedang menunggu persetujuan.'
			. '<br>Nomor Kegiatan Anda: <strong>' . $nomor_kegiatan . '</strong>.';
		$this->view('notifikasi', $view_data);
	}

	/**
	 * Fungsi statik untuk membuat nomor kegiatan unik.
	 *
	 * Format nomor: YYYYMMDD + ID rekaman (tanpa pemisah).
	 * Contoh: 202604060001 untuk kegiatan ID 1 pada 6 April 2026.
	 *
	 * @param  int    $nomor ID rekaman kegiatan yang baru dibuat
	 * @return string Nomor kegiatan dalam format YYYYMMDDID
	 */
	public static function buatNomorKegiatan(int $nomor): string {
		$tahun   = date('Y');
		$bulan   = date('m');
		$tanggal = date('d');

		// Gabungkan tanggal dan nomor ID tanpa pemisah
		return $tahun . $bulan . $tanggal . $nomor;
	}
}