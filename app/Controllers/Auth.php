<?php

namespace App\Controllers;

use App\Services\AuthService;

/**
 * Auth Controller
 * 
 * Controller untuk mengelola authentication (login, register, logout)
 */
class Auth extends BaseController
{
    /**
     * @var AuthService
     */
    protected $authService;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->authService = new AuthService();
    }

    /**
     * Menampilkan halaman login
     * 
     * @return string|RedirectResponse
     */
    public function login()
    {
        if (session()->has('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    /**
     * Proses login
     * 
     * @return RedirectResponse
     */
    public function doLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Login menggunakan service
        $user = $this->authService->login($email, $password);

        if (!$user) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Email atau password salah');
        }

        // Create session
        if (!$this->authService->createSession($user)) {
            return redirect()->back()
                           ->with('error', 'Gagal membuat session');
        }

        return redirect()->to('/')->with('success', 'Login berhasil!');
    }

    /**
     * Menampilkan halaman register
     * 
     * @return string|RedirectResponse
     */
    public function register()
    {
        if (session()->has('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/register');
    }

    /**
     * Proses register
     * 
     * @return RedirectResponse
     */
    public function doRegister()
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'password_confirm' => $this->request->getPost('password_confirm'),
        ];

        // Register menggunakan service
        $user = $this->authService->register($data);

        if (!$user) {
            $validationService = $this->authService->getValidationService();
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $validationService->getErrors());
        }

        return redirect()->to('/auth/login')
                       ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
     * Logout
     * 
     * @return RedirectResponse
     */
    public function logout()
    {
        $this->authService->logout();
        return redirect()->to('/auth/login')->with('success', 'Logout berhasil!');
    }
}

