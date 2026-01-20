<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * NotaDinas Model
 * 
 * Model untuk tabel nota_dinas
 * Menangani semua operasi database terkait nota dinas
 */
class NotaDinas extends Model
{
    /**
     * @var string Nama tabel
     */
    protected $table = 'nota_dinas';

    /**
     * @var string Primary key
     */
    protected $primaryKey = 'id';

    /**
     * @var bool Gunakan auto increment
     */
    protected $useAutoIncrement = true;

    /**
     * @var string Return type
     */
    protected $returnType = 'array';

    /**
     * @var bool Gunakan soft deletes
     */
    protected $useSoftDeletes = true;

    /**
     * @var array Fields yang boleh diisi
     */
    protected $allowedFields = [
        'nomor_nota',
        'tanggal_nota',
        'pengirim',
        'tujuan',
        'perihal',
        'isi_nota',
        'file_path',
        'status',
        'kategori',
        'urgensi',
        'created_by',
        'updated_by'
    ];

    /**
     * @var bool Gunakan timestamps
     */
    protected $useTimestamps = true;

    /**
     * @var string Format date
     */
    protected $dateFormat = 'datetime';

    /**
     * @var string Created field
     */
    protected $createdField = 'created_at';

    /**
     * @var string Updated field
     */
    protected $updatedField = 'updated_at';

    /**
     * @var string Deleted field
     */
    protected $deletedField = 'deleted_at';

    /**
     * @var array Validation rules
     */
    protected $validationRules = [
        'nomor_nota' => 'required|is_unique[nota_dinas.nomor_nota]',
        'tanggal_nota' => 'required|valid_date[Y-m-d]',
        'pengirim' => 'required|string|max_length[255]',
        'tujuan' => 'required|string|max_length[255]',
        'perihal' => 'required|string|max_length[255]',
        'isi_nota' => 'required|string|min_length[20]',
        'status' => 'required|in_list[draft,terkirim,diterima,diproses,selesai]',
        'kategori' => 'required|string|max_length[100]',
        'urgensi' => 'required|in_list[rendah,sedang,tinggi,sangat_tinggi]'
    ];

    /**
     * @var array Validation messages
     */
    protected $validationMessages = [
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

    /**
     * @var bool Allow callbacks
     */
    protected $allowCallbacks = true;

    /**
     * @var array Before insert callbacks
     */
    protected $beforeInsert = ['setDefaults'];

    /**
     * Set default values sebelum insert
     * 
     * @param array $data Data yang akan diinsert
     * 
     * @return array
     */
    protected function setDefaults(array $data): array
    {
        if (!isset($data['data']['status'])) {
            $data['data']['status'] = 'draft';
        }
        if (!isset($data['data']['created_by']) && session()->has('user_id')) {
            $data['data']['created_by'] = session()->get('user_id');
        }
        return $data;
    }

    /**
     * Get nota berdasarkan kategori
     * 
     * @param string $category Kategori nota
     * 
     * @return array
     */
    public function getNoteByCategory(string $category): array
    {
        return $this->where('kategori', $category)
                    ->orderBy('tanggal_nota', 'DESC')
                    ->findAll();
    }

    /**
     * Get nota berdasarkan status
     * 
     * @param string $status Status nota
     * 
     * @return array
     */
    public function getNoteByStatus(string $status): array
    {
        return $this->where('status', $status)
                    ->orderBy('tanggal_nota', 'DESC')
                    ->findAll();
    }

    /**
     * Get nota urgent yang belum selesai
     * 
     * @return array
     */
    public function getUrgentNotes(): array
    {
        return $this->where('urgensi', 'sangat_tinggi')
                    ->where('status !=', 'selesai')
                    ->orderBy('tanggal_nota', 'DESC')
                    ->findAll();
    }

    /**
     * Search nota berdasarkan keyword
     * 
     * @param string $keyword Keyword pencarian
     * 
     * @return array
     */
    public function searchNotes(string $keyword): array
    {
        return $this->groupStart()
                        ->like('nomor_nota', $keyword)
                        ->orLike('perihal', $keyword)
                        ->orLike('pengirim', $keyword)
                        ->orLike('tujuan', $keyword)
                    ->groupEnd()
                    ->orderBy('tanggal_nota', 'DESC')
                    ->findAll();
    }

    /**
     * Get nota terbaru
     * 
     * @param int $limit Jumlah nota
     * 
     * @return array
     */
    public function getLatestNotes(int $limit = 10): array
    {
        return $this->orderBy('tanggal_nota', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Get total nota aktif
     * 
     * @return int
     */
    public function getTotalActive(): int
    {
        return $this->where('status !=', 'selesai')->countAllResults();
    }

    /**
     * Get total nota berdasarkan status
     * 
     * @param string $status Status nota
     * 
     * @return int
     */
    public function getTotalByStatus(string $status): int
    {
        return $this->where('status', $status)->countAllResults();
    }

    /**
     * Get nota statistics
     * 
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'total' => $this->countAllResults(),
            'by_status' => $this->selectCount('id', 'total')
                                ->select('status')
                                ->groupBy('status')
                                ->findAll(),
            'by_urgency' => $this->selectCount('id', 'total')
                                ->select('urgensi')
                                ->groupBy('urgensi')
                                ->findAll(),
        ];
    }
}

