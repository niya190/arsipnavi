<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ArsipNavigasi Model
 * 
 * Model untuk tabel arsip_navigasi
 * Menangani semua operasi database terkait dokumen arsip
 */
class ArsipNavigasi extends Model
{
    /**
     * @var string Nama tabel
     */
    protected $table = 'arsip_navigasi';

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
        'nama_file',
        'file_path',
        'tipe_dokumen',
        'deskripsi',
        'tanggal_dokumen',
        'tahun_dokumen',
        'kategori',
        'tag',
        'penulis',
        'ukuran_file',
        'format_file',
        'status',
        'akses_level',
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
        'nama_file' => 'required|string|max_length[255]',
        'file_path' => 'required|string',
        'tipe_dokumen' => 'required|in_list[nota_dinas,laporan,manual,panduan,memo]',
        'deskripsi' => 'required|string|min_length[10]',
        'tanggal_dokumen' => 'required|valid_date[Y-m-d]',
        'tahun_dokumen' => 'required|integer|greater_than_equal_to[1900]',
        'kategori' => 'required|string|max_length[100]',
        'format_file' => 'required|in_list[pdf,doc,docx,xls,xlsx,txt,jpg,png]',
        'status' => 'required|in_list[aktif,arsip,revisi]',
        'akses_level' => 'required|in_list[publik,internal,rahasia]'
    ];

    /**
     * @var array Validation messages
     */
    protected $validationMessages = [];

    /**
     * @var bool Skip validation
     */
    protected $skipValidation = false;

    /**
     * @var bool Clean validation rules
     */
    protected $cleanValidationRules = false;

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
            $data['data']['status'] = 'aktif';
        }
        if (!isset($data['data']['akses_level'])) {
            $data['data']['akses_level'] = 'internal';
        }
        if (!isset($data['data']['created_by']) && session()->has('user_id')) {
            $data['data']['created_by'] = session()->get('user_id');
        }
        return $data;
    }

    /**
     * Get dokumen by kategori
     * 
     * @param string $category Nama kategori
     * 
     * @return array
     */
    public function getByCategory(string $category): array
    {
        return $this->where('kategori', $category)
                    ->where('status !=', 'revisi')
                    ->orderBy('tanggal_dokumen', 'DESC')
                    ->findAll();
    }

    /**
     * Get dokumen by tahun
     * 
     * @param int $year Tahun
     * 
     * @return array
     */
    public function getByYear(int $year): array
    {
        return $this->where('tahun_dokumen', $year)
                    ->where('status !=', 'revisi')
                    ->orderBy('tanggal_dokumen', 'DESC')
                    ->findAll();
    }

    /**
     * Get dokumen by tipe
     * 
     * @param string $type Tipe dokumen
     * 
     * @return array
     */
    public function getByType(string $type): array
    {
        return $this->where('tipe_dokumen', $type)
                    ->where('status !=', 'revisi')
                    ->orderBy('tanggal_dokumen', 'DESC')
                    ->findAll();
    }

    /**
     * Search dokumen berdasarkan keyword
     * 
     * @param string $keyword Keyword pencarian
     * 
     * @return array
     */
    public function searchDocuments(string $keyword): array
    {
        return $this->where('status !=', 'revisi')
                    ->groupStart()
                        ->like('nama_file', $keyword)
                        ->orLike('deskripsi', $keyword)
                        ->orLike('kategori', $keyword)
                        ->orLike('tag', $keyword)
                    ->groupEnd()
                    ->orderBy('tanggal_dokumen', 'DESC')
                    ->findAll();
    }

    /**
     * Get dokumentasi statistics
     * 
     * @return array
     */
    public function getArchiveStats(): array
    {
        return $this->select('
                    tipe_dokumen,
                    COUNT(id) as jumlah,
                    tahun_dokumen
                ')
                    ->where('status !=', 'revisi')
                    ->groupBy('tipe_dokumen, tahun_dokumen')
                    ->findAll();
    }

    /**
     * Get dokumen terbaru
     * 
     * @param int $limit Jumlah dokumen
     * 
     * @return array
     */
    public function getLatestDocuments(int $limit = 10): array
    {
        return $this->where('status', 'aktif')
                    ->orderBy('tanggal_dokumen', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Get total dokumen aktif
     * 
     * @return int
     */
    public function getTotalActive(): int
    {
        return $this->where('status', 'aktif')->countAllResults();
    }

    /**
     * Get dokumen by status
     * 
     * @param string $status Status dokumen
     * 
     * @return array
     */
    public function getByStatus(string $status): array
    {
        return $this->where('status', $status)
                    ->orderBy('tanggal_dokumen', 'DESC')
                    ->findAll();
    }
}

