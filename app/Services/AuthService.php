<?php

namespace App\Services;

use App\Models\User;
use Exception;

/**
 * AuthService
 * 
 * Menangani semua operasi authentication dan user management
 */
class AuthService
{
    protected $userModel;
    protected $validationService;

    public function __construct()
    {
        $this->userModel = new User();
        $this->validationService = new ValidationService();
    }

    /**
     * Login user dengan email dan password
     *
     * @param string $email Email user
     * @param string $password Password user
     * 
     * @return array|false Array user data atau false jika gagal
     */
    public function login(string $email, string $password)
    {
        try {
            // Validasi input
            if (!$this->validationService->validateLogin(['email' => $email, 'password' => $password])) {
                return false;
            }

            // Cari user berdasarkan email
            $user = $this->userModel->getUserByEmail($email);

            if (!$user) {
                return false;
            }

            // Validasi password
            if (!password_verify($password, $user['password'])) {
                return false;
            }

            // Cek status user
            if ($user['status'] !== 'aktif') {
                return false;
            }

            return $user;
        } catch (Exception $e) {
            log_message('error', 'Login failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Register user baru
     *
     * @param array $data Data user (nama, email, password)
     * 
     * @return array|false Array user data atau false jika gagal
     */
    public function register(array $data)
    {
        try {
            // Validasi input
            if (!$this->validationService->validateRegister($data)) {
                return false;
            }

            // Hash password
            $userData = [
                'nama' => trim($data['nama']),
                'email' => strtolower(trim($data['email'])),
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => 'pegawai',
                'status' => 'aktif',
            ];

            // Insert ke database
            if (!$this->userModel->insert($userData)) {
                return false;
            }

            // Return user data tanpa password
            $user = $this->userModel->getUserByEmail($userData['email']);
            unset($user['password']);

            return $user;
        } catch (Exception $e) {
            log_message('error', 'Register failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create session untuk user yang logged in
     *
     * @param array $user User data
     * 
     * @return bool
     */
    public function createSession(array $user): bool
    {
        try {
            session()->set([
                'logged_in' => true,
                'user_id' => $user['id'],
                'user_nama' => $user['nama'],
                'user_email' => $user['email'],
                'user_role' => $user['role'],
            ]);

            return true;
        } catch (Exception $e) {
            log_message('error', 'Create session failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Logout user dan destroy session
     *
     * @return bool
     */
    public function logout(): bool
    {
        try {
            session()->destroy();
            return true;
        } catch (Exception $e) {
            log_message('error', 'Logout failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get current logged in user
     *
     * @return array|null
     */
    public function getCurrentUser(): ?array
    {
        if (!session()->has('logged_in')) {
            return null;
        }

        $userId = session()->get('user_id');
        return $this->userModel->find($userId);
    }

    /**
     * Check apakah user adalah admin
     *
     * @param int|null $userId User ID (optional, default current user)
     * 
     * @return bool
     */
    public function isAdmin(?int $userId = null): bool
    {
        $userId = $userId ?? session()->get('user_id');

        if (!$userId) {
            return false;
        }

        return $this->userModel->isAdmin($userId);
    }

    /**
     * Update user profile
     *
     * @param int $userId User ID
     * @param array $data Data yang akan diupdate
     * 
     * @return bool
     */
    public function updateProfile(int $userId, array $data): bool
    {
        try {
            $allowedFields = ['nama', 'email'];
            $updateData = [];

            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateData[$field] = $data[$field];
                }
            }

            if (empty($updateData)) {
                return true;
            }

            return $this->userModel->update($userId, $updateData);
        } catch (Exception $e) {
            log_message('error', 'Update profile failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Change password user
     *
     * @param int $userId User ID
     * @param string $currentPassword Password saat ini
     * @param string $newPassword Password baru
     * 
     * @return bool
     */
    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        try {
            $user = $this->userModel->find($userId);

            if (!$user || !password_verify($currentPassword, $user['password'])) {
                return false;
            }

            return $this->userModel->update($userId, [
                'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            ]);
        } catch (Exception $e) {
            log_message('error', 'Change password failed: ' . $e->getMessage());
            return false;
        }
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
