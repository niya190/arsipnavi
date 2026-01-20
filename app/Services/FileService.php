<?php

namespace App\Services;

use CodeIgniter\Files\File;
use Exception;

/**
 * FileService
 * 
 * Menangani semua operasi file upload, validasi, dan penyimpanan
 */
class FileService
{
    protected $uploadDir = 'uploads';
    protected $maxFileSize = 50 * 1024 * 1024; // 50MB
    protected $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'jpg', 'png'];

    /**
     * Upload file dengan validasi lengkap
     *
     * @param File $file File yang akan diupload
     * @param string $category Kategori folder penyimpanan
     * @param array $options Opsi tambahan (maxSize, allowedExt)
     * 
     * @return array|false Array berisi file info atau false jika gagal
     */
    public function uploadFile(File $file, string $category = 'arsip', array $options = [])
    {
        try {
            // Validasi file
            if (!$this->validateFile($file, $options)) {
                return false;
            }

            // Generate nama file yang aman
            $newName = $this->generateSafeFileName($file);
            
            // Tentukan path folder
            $uploadPath = WRITEPATH . $this->uploadDir . DIRECTORY_SEPARATOR . $category;
            
            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Move file ke folder tujuan
            $file->move($uploadPath, $newName);

            // Return file info
            return [
                'original_name' => $file->getClientName(),
                'file_name' => $newName,
                'file_path' => $this->uploadDir . '/' . $category . '/' . $newName,
                'file_size' => $file->getSize(),
                'file_type' => $file->getClientMimeType(),
                'file_extension' => $file->getClientExtension(),
            ];
        } catch (Exception $e) {
            log_message('error', 'File upload failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Validasi file sebelum upload
     *
     * @param File $file File yang akan divalidasi
     * @param array $options Opsi validasi
     * 
     * @return bool
     */
    protected function validateFile(File $file, array $options = []): bool
    {
        // Check apakah file valid
        if (!$file || !$file->isValid()) {
            return false;
        }

        // Validate file size
        $maxSize = $options['maxSize'] ?? $this->maxFileSize;
        if ($file->getSize() > $maxSize) {
            return false;
        }

        // Validate file extension
        $allowedExt = $options['allowedExt'] ?? $this->allowedExtensions;
        if (!in_array($file->getClientExtension(), $allowedExt)) {
            return false;
        }

        return true;
    }

    /**
     * Generate nama file yang aman
     *
     * @param File $file
     * 
     * @return string
     */
    protected function generateSafeFileName(File $file): string
    {
        $timestamp = time();
        $random = bin2hex(random_bytes(4));
        $extension = $file->getClientExtension();
        
        return "{$timestamp}_{$random}.{$extension}";
    }

    /**
     * Delete file dari storage
     *
     * @param string $filePath Path file yang akan dihapus
     * 
     * @return bool
     */
    public function deleteFile(string $filePath): bool
    {
        try {
            $fullPath = WRITEPATH . $filePath;
            
            if (file_exists($fullPath) && is_file($fullPath)) {
                return unlink($fullPath);
            }
            
            return true;
        } catch (Exception $e) {
            log_message('error', 'File delete failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get file size dengan format human-readable
     *
     * @param int $bytes Ukuran file dalam bytes
     * 
     * @return string
     */
    public function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Check apakah file exists
     *
     * @param string $filePath Path file
     * 
     * @return bool
     */
    public function fileExists(string $filePath): bool
    {
        return file_exists(WRITEPATH . $filePath) && is_file(WRITEPATH . $filePath);
    }
}
