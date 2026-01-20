<?php

namespace App\Services;

use CodeIgniter\Validation\Validation;

/**
 * ValidationService
 * 
 * Menangani validasi data dengan pesan error yang konsisten
 */
class ValidationService
{
    protected $validation;
    protected $errors = [];

    public function __construct()
    {
        $this->validation = \Config\Services::validation();
    }

    /**
     * Validasi login credentials
     *
     * @param array $data Data yang akan divalidasi
     * 
     * @return bool
     */
    public function validateLogin(array $data): bool
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        $messages = [
            'email' => [
                'required' => 'Email harus diisi',
                'valid_email' => 'Format email tidak valid',
            ],
            'password' => [
                'required' => 'Password harus diisi',
                'min_length' => 'Password minimal 6 karakter',
            ],
        ];

        return $this->validate($data, $rules, $messages);
    }

    /**
     * Validasi register credentials
     *
     * @param array $data Data yang akan divalidasi
     * 
     * @return bool
     */
    public function validateRegister(array $data): bool
    {
        $rules = [
            'nama' => 'required|min_length[3]|max_length[255]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'nama' => [
                'required' => 'Nama harus diisi',
                'min_length' => 'Nama minimal 3 karakter',
                'max_length' => 'Nama maksimal 255 karakter',
            ],
            'email' => [
                'required' => 'Email harus diisi',
                'valid_email' => 'Format email tidak valid',
                'is_unique' => 'Email sudah terdaftar',
            ],
            'password' => [
                'required' => 'Password harus diisi',
                'min_length' => 'Password minimal 8 karakter',
                'max_length' => 'Password maksimal 255 karakter',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password harus diisi',
                'matches' => 'Password tidak cocok',
            ],
        ];

        return $this->validate($data, $rules, $messages);
    }

    /**
     * Validasi dokumen arsip
     *
     * @param array $data Data yang akan divalidasi
     * @param bool $isUpdate Apakah ini update atau create
     * 
     * @return bool
     */
    public function validateArsipDocument(array $data, bool $isUpdate = false): bool
    {
        $rules = [
            'nama_file' => 'required|string|max_length[255]',
            'tipe_dokumen' => 'required|in_list[nota_dinas,laporan,manual,panduan,memo]',
            'deskripsi' => 'required|string|min_length[10]',
            'tanggal_dokumen' => 'required|valid_date[Y-m-d]',
            'kategori' => 'required|string|max_length[100]',
            'format_file' => 'required|in_list[pdf,doc,docx,xls,xlsx,txt,jpg,png]',
            'status' => 'required|in_list[aktif,arsip,revisi]',
            'akses_level' => 'required|in_list[publik,internal,rahasia]',
        ];

        if (!$isUpdate) {
            $rules['file_path'] = 'required|string';
        }

        $messages = [
            'nama_file' => [
                'required' => 'Nama file harus diisi',
                'max_length' => 'Nama file maksimal 255 karakter',
            ],
            'tipe_dokumen' => [
                'required' => 'Tipe dokumen harus dipilih',
                'in_list' => 'Tipe dokumen tidak valid',
            ],
            'deskripsi' => [
                'required' => 'Deskripsi harus diisi',
                'min_length' => 'Deskripsi minimal 10 karakter',
            ],
            'tanggal_dokumen' => [
                'required' => 'Tanggal dokumen harus diisi',
                'valid_date' => 'Format tanggal tidak valid (Y-m-d)',
            ],
            'kategori' => [
                'required' => 'Kategori harus diisi',
                'max_length' => 'Kategori maksimal 100 karakter',
            ],
            'format_file' => [
                'required' => 'Format file harus dipilih',
                'in_list' => 'Format file tidak didukung',
            ],
            'status' => [
                'required' => 'Status harus dipilih',
                'in_list' => 'Status tidak valid',
            ],
            'akses_level' => [
                'required' => 'Level akses harus dipilih',
                'in_list' => 'Level akses tidak valid',
            ],
        ];

        return $this->validate($data, $rules, $messages);
    }

    /**
     * Validasi nota dinas
     *
     * @param array $data Data yang akan divalidasi
     * @param bool $isUpdate Apakah ini update atau create
     * 
     * @return bool
     */
    public function validateNotaDinas(array $data, bool $isUpdate = false): bool
    {
        $rules = [
            'nomor_nota' => 'required|string|max_length[50]',
            'tanggal_nota' => 'required|valid_date[Y-m-d]',
            'pengirim' => 'required|string|max_length[255]',
            'tujuan' => 'required|string|max_length[255]',
            'perihal' => 'required|string|max_length[255]',
            'isi_nota' => 'required|string|min_length[20]',
            'status' => 'required|in_list[draft,terkirim,diterima,diproses,selesai]',
            'urgensi' => 'required|in_list[rendah,sedang,tinggi,sangat_tinggi]',
        ];

        if (!$isUpdate) {
            $rules['nomor_nota'] .= '|is_unique[nota_dinas.nomor_nota]';
        }

        $messages = [
            'nomor_nota' => [
                'required' => 'Nomor nota harus diisi',
                'is_unique' => 'Nomor nota sudah terdaftar',
            ],
            'tanggal_nota' => [
                'required' => 'Tanggal nota harus diisi',
                'valid_date' => 'Format tanggal tidak valid',
            ],
            'pengirim' => [
                'required' => 'Pengirim harus diisi',
            ],
            'tujuan' => [
                'required' => 'Tujuan harus diisi',
            ],
            'perihal' => [
                'required' => 'Perihal harus diisi',
            ],
            'isi_nota' => [
                'required' => 'Isi nota harus diisi',
                'min_length' => 'Isi nota minimal 20 karakter',
            ],
            'status' => [
                'required' => 'Status harus dipilih',
                'in_list' => 'Status tidak valid',
            ],
            'urgensi' => [
                'required' => 'Urgensi harus dipilih',
                'in_list' => 'Urgensi tidak valid',
            ],
        ];

        return $this->validate($data, $rules, $messages);
    }

    /**
     * Validasi generic dengan rules dan messages custom
     *
     * @param array $data Data yang akan divalidasi
     * @param array $rules Rules validasi
     * @param array $messages Custom messages
     * 
     * @return bool
     */
    public function validate(array $data, array $rules, array $messages = []): bool
    {
        if ($messages) {
            $this->validation->setRules($rules, $messages);
        } else {
            $this->validation->setRules($rules);
        }

        if (!$this->validation->run($data)) {
            $this->errors = $this->validation->getErrors();
            return false;
        }

        return true;
    }

    /**
     * Get validation errors
     *
     * @return array
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Get error message untuk single field
     *
     * @param string $field Field name
     * 
     * @return string|null
     */
    public function getError(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    /**
     * Check apakah ada errors
     *
     * @return bool
     */
    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }
}
