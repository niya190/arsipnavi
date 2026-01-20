<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * User Model
 * 
 * Model untuk tabel users
 * Menangani semua operasi database terkait user management
 */
class User extends Model
{
    /**
     * @var string Nama tabel
     */
    protected $table = 'users';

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
    protected $useSoftDeletes = false;

    /**
     * @var array Fields yang boleh diisi
     */
    protected $allowedFields = [
        'nama',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * @var bool Gunakan timestamps
     */
    protected $useTimestamps = true;

    /**
     * @var string Created field
     */
    protected $createdField = 'created_at';

    /**
     * @var string Updated field
     */
    protected $updatedField = 'updated_at';

    /**
     * @var array Validation rules
     */
    protected $validationRules = [
        'nama' => 'required|string|min_length[3]|max_length[255]',
        'email' => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[8]|max_length[255]',
        'role' => 'required|in_list[admin,pegawai]',
        'status' => 'required|in_list[aktif,tidak_aktif]',
    ];

    /**
     * @var array Validation messages
     */
    protected $validationMessages = [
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
        'role' => [
            'required' => 'Role harus dipilih',
            'in_list' => 'Role tidak valid',
        ],
        'status' => [
            'required' => 'Status harus dipilih',
            'in_list' => 'Status tidak valid',
        ],
    ];

    /**
     * Get user berdasarkan email
     * 
     * @param string $email Email user
     * 
     * @return array|null
     */
    public function getUserByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Get semua user aktif
     * 
     * @return array
     */
    public function getActiveUsers(): array
    {
        return $this->where('status', 'aktif')
                    ->orderBy('nama', 'ASC')
                    ->findAll();
    }

    /**
     * Get user berdasarkan role
     * 
     * @param string $role Role user
     * 
     * @return array
     */
    public function getUsersByRole(string $role): array
    {
        return $this->where('role', $role)
                    ->where('status', 'aktif')
                    ->orderBy('nama', 'ASC')
                    ->findAll();
    }

    /**
     * Check apakah user adalah admin
     * 
     * @param int $userId User ID
     * 
     * @return bool
     */
    public function isAdmin(int $userId): bool
    {
        $user = $this->find($userId);
        return $user && $user['role'] === 'admin' && $user['status'] === 'aktif';
    }

    /**
     * Get jumlah user berdasarkan role
     * 
     * @param string $role Role user
     * 
     * @return int
     */
    public function getCountByRole(string $role): int
    {
        return $this->where('role', $role)
                    ->where('status', 'aktif')
                    ->countAllResults();
    }

    /**
     * Get total user aktif
     * 
     * @return int
     */
    public function getTotalActive(): int
    {
        return $this->where('status', 'aktif')->countAllResults();
    }

    /**
     * Search user berdasarkan keyword
     * 
     * @param string $keyword Keyword pencarian
     * 
     * @return array
     */
    public function searchUsers(string $keyword): array
    {
        return $this->where('status', 'aktif')
                    ->groupStart()
                        ->like('nama', $keyword)
                        ->orLike('email', $keyword)
                    ->groupEnd()
                    ->orderBy('nama', 'ASC')
                    ->findAll();
    }

    /**
     * Deactivate user
     * 
     * @param int $userId User ID
     * 
     * @return bool
     */
    public function deactivateUser(int $userId): bool
    {
        return $this->update($userId, ['status' => 'tidak_aktif']);
    }

    /**
     * Activate user
     * 
     * @param int $userId User ID
     * 
     * @return bool
     */
    public function activateUser(int $userId): bool
    {
        return $this->update($userId, ['status' => 'aktif']);
    }

    /**
     * Change user role
     * 
     * @param int $userId User ID
     * @param string $newRole Role baru
     * 
     * @return bool
     */
    public function changeRole(int $userId, string $newRole): bool
    {
        $allowedRoles = ['admin', 'pegawai'];
        
        if (!in_array($newRole, $allowedRoles)) {
            return false;
        }

        return $this->update($userId, ['role' => $newRole]);
    }
}

