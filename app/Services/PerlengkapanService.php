<?php

namespace App\Services;

use App\Models\PerlengkapanNavigasi;
use Exception;

/**
 * PerlengkapanService
 * 
 * Menangani semua business logic terkait manajemen perlengkapan navigasi
 */
class PerlengkapanService
{
    /**
     * @var PerlengkapanNavigasi
     */
    protected $perlengkapanModel;

    /**
     * @var ValidationService
     */
    protected $validationService;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->perlengkapanModel = new PerlengkapanNavigasi();
        $this->validationService = new ValidationService();
    }

    /**
     * Create perlengkapan baru
     *
     * @param array $data Data perlengkapan
     * 
     * @return array|false Array perlengkapan data atau false jika gagal
     */
    public function createItem(array $data)
    {
        try {
            // Insert ke database
            $insertId = $this->perlengkapanModel->insert($data);

            if (!$insertId) {
                return false;
            }

            return $this->perlengkapanModel->find($insertId);
        } catch (Exception $e) {
            log_message('error', 'Create item failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update perlengkapan
     *
     * @param int $id Item ID
     * @param array $data Data yang akan diupdate
     * 
     * @return bool
     */
    public function updateItem(int $id, array $data): bool
    {
        try {
            $item = $this->perlengkapanModel->find($id);

            if (!$item) {
                return false;
            }

            return $this->perlengkapanModel->update($id, $data);
        } catch (Exception $e) {
            log_message('error', 'Update item failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete perlengkapan
     *
     * @param int $id Item ID
     * 
     * @return bool
     */
    public function deleteItem(int $id): bool
    {
        try {
            return $this->perlengkapanModel->delete($id);
        } catch (Exception $e) {
            log_message('error', 'Delete item failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get perlengkapan by ID
     *
     * @param int $id Item ID
     * 
     * @return array|null
     */
    public function getItem(int $id): ?array
    {
        return $this->perlengkapanModel->find($id);
    }

    /**
     * Get perlengkapan dengan pagination
     *
     * @param int $perPage Items per page
     * @param array $filters Filter conditions
     * 
     * @return array Array berisi items dan pager
     */
    public function getItemsWithPagination(int $perPage = 20, array $filters = []): array
    {
        $query = $this->perlengkapanModel;

        // Apply filters
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query = $query->groupStart()
                          ->like('nama_perlengkapan', $search)
                          ->orLike('deskripsi', $search)
                          ->groupEnd();
        }

        if (!empty($filters['status'])) {
            $query = $query->where('status', $filters['status']);
        }

        if (!empty($filters['type'])) {
            $query = $query->where('tipe_perlengkapan', $filters['type']);
        }

        if (!empty($filters['lokasi'])) {
            $query = $query->where('lokasi', $filters['lokasi']);
        }

        return [
            'items' => $query->orderBy('created_at', 'DESC')
                            ->paginate($perPage),
            'pager' => $this->perlengkapanModel->pager,
        ];
    }

    /**
     * Search perlengkapan
     *
     * @param string $keyword Keyword pencarian
     * 
     * @return array
     */
    public function searchItems(string $keyword): array
    {
        return $this->perlengkapanModel->searchItems($keyword);
    }

    /**
     * Get perlengkapan by status
     *
     * @param string $status Status perlengkapan
     * 
     * @return array
     */
    public function getByStatus(string $status): array
    {
        return $this->perlengkapanModel->getByStatus($status);
    }

    /**
     * Get perlengkapan by lokasi
     *
     * @param string $lokasi Lokasi perlengkapan
     * 
     * @return array
     */
    public function getByLokasi(string $lokasi): array
    {
        return $this->perlengkapanModel->getByLokasi($lokasi);
    }

    /**
     * Update status perlengkapan
     *
     * @param int $id Item ID
     * @param string $status Status baru
     * 
     * @return bool
     */
    public function updateStatus(int $id, string $status): bool
    {
        try {
            $allowedStatus = ['aktif', 'tidak_aktif', 'perbaikan'];

            if (!in_array($status, $allowedStatus)) {
                return false;
            }

            return $this->perlengkapanModel->update($id, [
                'status' => $status,
            ]);
        } catch (Exception $e) {
            log_message('error', 'Update status failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get perlengkapan statistics
     *
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'total' => $this->perlengkapanModel->countAllResults(),
            'aktif' => $this->perlengkapanModel->where('status', 'aktif')->countAllResults(),
            'tidak_aktif' => $this->perlengkapanModel->where('status', 'tidak_aktif')->countAllResults(),
            'perbaikan' => $this->perlengkapanModel->where('status', 'perbaikan')->countAllResults(),
        ];
    }

    /**
     * Get validation service
     *
     * @return ValidationService
     */
    public function getValidationService(): ValidationService
    {
        return $this->validationService;
    }
}
