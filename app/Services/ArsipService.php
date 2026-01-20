<?php

namespace App\Services;

use App\Models\ArsipNavigasi;
use CodeIgniter\Files\File;
use Exception;

/**
 * ArsipService
 * 
 * Menangani semua business logic terkait manajemen arsip
 */
class ArsipService
{
    protected $arsipModel;
    protected $fileService;
    protected $validationService;

    public function __construct()
    {
        $this->arsipModel = new ArsipNavigasi();
        $this->fileService = new FileService();
        $this->validationService = new ValidationService();
    }

    /**
     * Create dokumen arsip baru dengan upload file
     *
     * @param array $data Data dokumen
     * @param File $file File yang akan diupload
     * 
     * @return array|false Array dokumen data atau false jika gagal
     */
    public function createDocument(array $data, ?File $file = null)
    {
        try {
            // Validasi data
            if (!$this->validationService->validateArsipDocument($data)) {
                return false;
            }

            // Upload file jika ada
            $filePath = $data['file_path'] ?? null;

            if ($file && $file->isValid()) {
                $uploadResult = $this->fileService->uploadFile($file, 'arsip');

                if (!$uploadResult) {
                    return false;
                }

                $filePath = $uploadResult['file_path'];
            }

            // Prepare data untuk insert
            $docData = [
                'nama_file' => $data['nama_file'],
                'file_path' => $filePath,
                'tipe_dokumen' => $data['tipe_dokumen'],
                'deskripsi' => $data['deskripsi'],
                'tanggal_dokumen' => $data['tanggal_dokumen'],
                'tahun_dokumen' => date('Y', strtotime($data['tanggal_dokumen'])),
                'kategori' => $data['kategori'],
                'tag' => $data['tag'] ?? null,
                'penulis' => $data['penulis'] ?? null,
                'format_file' => $data['format_file'],
                'status' => $data['status'] ?? 'aktif',
                'akses_level' => $data['akses_level'] ?? 'internal',
                'created_by' => session()->get('user_id'),
            ];

            // Add file size jika file diupload
            if ($file && $file->isValid()) {
                $docData['ukuran_file'] = $file->getSize();
            }

            // Insert ke database
            $insertId = $this->arsipModel->insert($docData);

            if (!$insertId) {
                // Hapus file jika insert gagal
                if ($filePath) {
                    $this->fileService->deleteFile($filePath);
                }
                return false;
            }

            return $this->arsipModel->find($insertId);
        } catch (Exception $e) {
            log_message('error', 'Create document failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update dokumen arsip
     *
     * @param int $id Document ID
     * @param array $data Data yang akan diupdate
     * @param File|null $file File baru (optional)
     * 
     * @return bool
     */
    public function updateDocument(int $id, array $data, ?File $file = null): bool
    {
        try {
            // Validasi data
            if (!$this->validationService->validateArsipDocument($data, true)) {
                return false;
            }

            // Get dokumen lama
            $oldDoc = $this->arsipModel->find($id);

            if (!$oldDoc) {
                return false;
            }

            // Upload file baru jika ada
            $filePath = $oldDoc['file_path'];

            if ($file && $file->isValid()) {
                // Delete file lama
                $this->fileService->deleteFile($oldDoc['file_path']);

                // Upload file baru
                $uploadResult = $this->fileService->uploadFile($file, 'arsip');

                if (!$uploadResult) {
                    return false;
                }

                $filePath = $uploadResult['file_path'];
            }

            // Prepare data untuk update
            $updateData = [
                'nama_file' => $data['nama_file'],
                'file_path' => $filePath,
                'tipe_dokumen' => $data['tipe_dokumen'],
                'deskripsi' => $data['deskripsi'],
                'tanggal_dokumen' => $data['tanggal_dokumen'],
                'tahun_dokumen' => date('Y', strtotime($data['tanggal_dokumen'])),
                'kategori' => $data['kategori'],
                'tag' => $data['tag'] ?? null,
                'penulis' => $data['penulis'] ?? $oldDoc['penulis'],
                'format_file' => $data['format_file'],
                'status' => $data['status'] ?? 'aktif',
                'akses_level' => $data['akses_level'] ?? 'internal',
                'updated_by' => session()->get('user_id'),
            ];

            // Update ukuran file jika file diupload
            if ($file && $file->isValid()) {
                $updateData['ukuran_file'] = $file->getSize();
            }

            return $this->arsipModel->update($id, $updateData);
        } catch (Exception $e) {
            log_message('error', 'Update document failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete dokumen (soft delete)
     *
     * @param int $id Document ID
     * 
     * @return bool
     */
    public function deleteDocument(int $id): bool
    {
        try {
            return $this->arsipModel->delete($id);
        } catch (Exception $e) {
            log_message('error', 'Delete document failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get dokumen by ID
     *
     * @param int $id Document ID
     * 
     * @return array|null
     */
    public function getDocument(int $id): ?array
    {
        return $this->arsipModel->find($id);
    }

    /**
     * Get dokumen dengan pagination
     *
     * @param int $perPage Items per page
     * @param array $filters Filter conditions
     * 
     * @return array Array berisi dokumen dan pager
     */
    public function getDocumentsWithPagination(int $perPage = 20, array $filters = []): array
    {
        $query = $this->arsipModel->where('status !=', 'revisi');

        // Apply filters
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query = $query->groupStart()
                          ->like('nama_file', $search)
                          ->orLike('deskripsi', $search)
                          ->orLike('tag', $search)
                          ->groupEnd();
        }

        if (!empty($filters['type'])) {
            $query = $query->where('tipe_dokumen', $filters['type']);
        }

        if (!empty($filters['category'])) {
            $query = $query->where('kategori', $filters['category']);
        }

        if (!empty($filters['year'])) {
            $query = $query->where('tahun_dokumen', $filters['year']);
        }

        if (!empty($filters['access_level'])) {
            $query = $query->where('akses_level', $filters['access_level']);
        }

        return [
            'documents' => $query->orderBy('tanggal_dokumen', 'DESC')
                                ->paginate($perPage),
            'pager' => $this->arsipModel->pager,
        ];
    }

    /**
     * Search dokumen
     *
     * @param string $keyword Keyword pencarian
     * 
     * @return array
     */
    public function searchDocuments(string $keyword): array
    {
        return $this->arsipModel->searchDocuments($keyword);
    }

    /**
     * Get dokumen by kategori
     *
     * @param string $category Kategori
     * 
     * @return array
     */
    public function getByCategory(string $category): array
    {
        return $this->arsipModel->getByCategory($category);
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
        return $this->arsipModel->getByType($type);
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
        return $this->arsipModel->getByYear($year);
    }

    /**
     * Get arsip statistics
     *
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'total_documents' => $this->arsipModel->countAllResults(),
            'by_type' => $this->arsipModel->selectCount('id', 'total')
                                        ->select('tipe_dokumen')
                                        ->where('status !=', 'revisi')
                                        ->groupBy('tipe_dokumen')
                                        ->findAll(),
            'by_category' => $this->arsipModel->selectCount('id', 'total')
                                            ->select('kategori')
                                            ->where('status !=', 'revisi')
                                            ->groupBy('kategori')
                                            ->findAll(),
            'by_year' => $this->arsipModel->selectCount('id', 'total')
                                        ->select('tahun_dokumen')
                                        ->where('status !=', 'revisi')
                                        ->groupBy('tahun_dokumen')
                                        ->orderBy('tahun_dokumen', 'DESC')
                                        ->findAll(),
        ];
    }

    /**
     * Get latest documents
     *
     * @param int $limit Jumlah dokumen
     * 
     * @return array
     */
    public function getLatestDocuments(int $limit = 10): array
    {
        return $this->arsipModel->getLatestDocuments($limit);
    }

    /**
     * Update status dokumen
     *
     * @param int $id Document ID
     * @param string $status Status baru
     * 
     * @return bool
     */
    public function updateStatus(int $id, string $status): bool
    {
        try {
            $allowedStatus = ['aktif', 'arsip', 'revisi'];

            if (!in_array($status, $allowedStatus)) {
                return false;
            }

            return $this->arsipModel->update($id, [
                'status' => $status,
                'updated_by' => session()->get('user_id'),
            ]);
        } catch (Exception $e) {
            log_message('error', 'Update status failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get file service
     *
     * @return FileService
     */
    public function getFileService(): FileService
    {
        return $this->fileService;
    }
}
