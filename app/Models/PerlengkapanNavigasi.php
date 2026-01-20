<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PerlengkapanNavigasi Model
 * 
 * Model untuk tabel perlengkapan_navigasi
 * Menangani semua operasi database terkait manajemen perlengkapan navigasi
 */
class PerlengkapanNavigasi extends Model
{
    /**
     * @var string Nama tabel
     */
    protected $table = 'perlengkapan_navigasi';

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
        'nama_perlengkapan',
        'kode_barang',
        'tipe_navigasi',
        'deskripsi',
        'lokasi_penyimpanan',
        'jumlah_total',
        'jumlah_tersedia',
        'kondisi',
        'merk',
        'nomor_seri',
        'tanggal_perolehan',
        'harga_perolehan',
        'tanggal_kalibrasi_terakhir',
        'status',
        'catatan',
        'foto_path',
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
        'nama_perlengkapan' => 'required|string|max_length[255]',
        'kode_barang' => 'required|is_unique[perlengkapan_navigasi.kode_barang]|max_length[50]',
        'tipe_navigasi' => 'required|in_list[gps,kompas,peta,alat_ukur,radar,sonar]',
        'deskripsi' => 'required|string|min_length[10]',
        'lokasi_penyimpanan' => 'required|string|max_length[255]',
        'jumlah_total' => 'required|integer|greater_than[0]',
        'jumlah_tersedia' => 'required|integer|greater_than_equal_to[0]',
        'kondisi' => 'required|in_list[baik,cukup,rusak_ringan,rusak_berat]',
        'merk' => 'required|string|max_length[100]',
        'nomor_seri' => 'string|max_length[100]',
        'tanggal_perolehan' => 'required|valid_date[Y-m-d]',
        'status' => 'required|in_list[aktif,tidak_aktif,perbaikan]'
    ];

    /**
     * @var array Validation messages
     */
    protected $validationMessages = [
        'nama_perlengkapan' => [
            'required' => 'Nama perlengkapan harus diisi',
            'max_length' => 'Nama perlengkapan maksimal 255 karakter',
        ],
        'kode_barang' => [
            'required' => 'Kode barang harus diisi',
            'is_unique' => 'Kode barang sudah terdaftar',
        ],
        'tipe_navigasi' => [
            'required' => 'Tipe navigasi harus dipilih',
            'in_list' => 'Tipe navigasi tidak valid',
        ],
        'deskripsi' => [
            'required' => 'Deskripsi harus diisi',
            'min_length' => 'Deskripsi minimal 10 karakter',
        ],
        'lokasi_penyimpanan' => [
            'required' => 'Lokasi penyimpanan harus diisi',
        ],
        'jumlah_total' => [
            'required' => 'Jumlah total harus diisi',
            'greater_than' => 'Jumlah total harus lebih dari 0',
        ],
        'jumlah_tersedia' => [
            'required' => 'Jumlah tersedia harus diisi',
        ],
        'kondisi' => [
            'required' => 'Kondisi harus dipilih',
            'in_list' => 'Kondisi tidak valid',
        ],
        'merk' => [
            'required' => 'Merk harus diisi',
        ],
        'tanggal_perolehan' => [
            'required' => 'Tanggal perolehan harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
        'status' => [
            'required' => 'Status harus dipilih',
            'in_list' => 'Status tidak valid',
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
            $data['data']['status'] = 'aktif';
        }
        if (!isset($data['data']['created_by']) && session()->has('user_id')) {
            $data['data']['created_by'] = session()->get('user_id');
        }
        return $data;
    }

    /**
     * Get perlengkapan berdasarkan tipe
     * 
     * @param string $type Tipe perlengkapan
     * 
     * @return array
     */
    public function getByType(string $type): array
    {
        return $this->where('tipe_navigasi', $type)
                    ->where('status', 'aktif')
                    ->orderBy('nama_perlengkapan', 'ASC')
                    ->findAll();
    }

    /**
     * Get perlengkapan berdasarkan status
     * 
     * @param string $status Status perlengkapan
     * 
     * @return array
     */
    public function getByStatus(string $status): array
    {
        return $this->where('status', $status)
                    ->orderBy('nama_perlengkapan', 'ASC')
                    ->findAll();
    }

    /**
     * Get perlengkapan berdasarkan lokasi
     * 
     * @param string $lokasi Lokasi penyimpanan
     * 
     * @return array
     */
    public function getByLokasi(string $lokasi): array
    {
        return $this->where('lokasi_penyimpanan', $lokasi)
                    ->where('status', 'aktif')
                    ->orderBy('nama_perlengkapan', 'ASC')
                    ->findAll();
    }

    /**
     * Get perlengkapan yang tersedia
     * 
     * @return array
     */
    public function getAvailableEquipment(): array
    {
        return $this->where('jumlah_tersedia >', 0)
                    ->where('status', 'aktif')
                    ->where('kondisi !=', 'rusak_berat')
                    ->orderBy('nama_perlengkapan', 'ASC')
                    ->findAll();
    }

    /**
     * Get perlengkapan yang perlu kalibrasi
     * 
     * @return array
     */
    public function getNeedCalibration(): array
    {
        // Peralatan yang perlu kalibrasi (>1 tahun atau belum dikalibrasi)
        return $this->select('perlengkapan_navigasi.*')
                    ->where('(tanggal_kalibrasi_terakhir IS NULL OR DATE_SUB(NOW(), INTERVAL 1 YEAR) >= tanggal_kalibrasi_terakhir)', null, false)
                    ->where('status', 'aktif')
                    ->orderBy('nama_perlengkapan', 'ASC')
                    ->findAll();
    }

    /**
     * Get perlengkapan yang rusak
     * 
     * @return array
     */
    public function getDamagedEquipment(): array
    {
        return $this->whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])
                    ->orderBy('kondisi', 'ASC')
                    ->findAll();
    }

    /**
     * Search perlengkapan berdasarkan keyword
     * 
     * @param string $keyword Keyword pencarian
     * 
     * @return array
     */
    public function searchItems(string $keyword): array
    {
        return $this->groupStart()
                        ->like('nama_perlengkapan', $keyword)
                        ->orLike('kode_barang', $keyword)
                        ->orLike('nomor_seri', $keyword)
                    ->groupEnd()
                    ->orderBy('nama_perlengkapan', 'ASC')
                    ->findAll();
    }

    /**
     * Get stock status
     * 
     * @return array
     */
    public function getStockStatus(): array
    {
        return $this->select('
                    tipe_navigasi,
                    COUNT(id) as total_item,
                    SUM(jumlah_total) as total_unit,
                    SUM(jumlah_tersedia) as unit_tersedia
                ')
                    ->groupBy('tipe_navigasi')
                    ->findAll();
    }

    /**
     * Get total perlengkapan
     * 
     * @return int
     */
    public function getTotalItems(): int
    {
        return $this->countAllResults();
    }

    /**
     * Get perlengkapan statistics
     * 
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'total' => $this->countAllResults(),
            'aktif' => $this->where('status', 'aktif')->countAllResults(),
            'tidak_aktif' => $this->where('status', 'tidak_aktif')->countAllResults(),
            'perbaikan' => $this->where('status', 'perbaikan')->countAllResults(),
        ];
    }

    /**
     * Get perlengkapan terbaru
     * 
     * @param int $limit Jumlah item
     * 
     * @return array
     */
    public function getLatestItems(int $limit = 10): array
    {
        return $this->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}

