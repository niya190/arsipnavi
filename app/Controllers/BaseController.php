<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController
 * 
 * BaseController menyediakan tempat yang nyaman untuk loading components
 * dan melakukan functions yang dibutuhkan oleh semua controllers.
 *
 * Extend class ini dalam controller baru:
 * 
 * ```
 *     class Home extends BaseController
 * ```
 * 
 * Properties yang perlu dideklarasikan untuk property fetch yang di-initialize.
 * Deklarasi dynamic property sudah deprecated di PHP 8.2.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance dari Request interface
     * 
     * @var RequestInterface
     */
    protected $request;

    /**
     * Instance dari Response interface
     * 
     * @var ResponseInterface
     */
    protected $response;

    /**
     * Instance dari Logger interface
     * 
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * Helper yang akan di-load
     * 
     * @var array
     */
    protected $helpers = [];

    /**
     * Initialize controller dengan request, response, dan logger
     * 
     * @param RequestInterface $request Instance Request
     * @param ResponseInterface $response Instance Response
     * @param LoggerInterface $logger Instance Logger
     * 
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load helpers yang didefinisikan
        if (!empty($this->helpers)) {
            helper($this->helpers);
        }

        // Jangan edit line ini
        parent::initController($request, $response, $logger);
    }

    /**
     * Kembalikan response JSON dengan format yang konsisten
     * 
     * @param bool $success Status success
     * @param string $message Pesan response
     * @param array $data Data tambahan
     * @param int $statusCode HTTP status code
     * 
     * @return ResponseInterface
     */
    protected function jsonResponse(bool $success, string $message = '', array $data = [], int $statusCode = 200): ResponseInterface
    {
        return $this->response->setJSON([
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ])->setStatusCode($statusCode);
    }

    /**
     * Redirect dengan flash message
     * 
     * @param string $url URL tujuan
     * @param string $type Tipe message (success, error, warning, info)
     * @param string $message Pesan
     * 
     * @return RedirectResponse
     */
    protected function redirectWithMessage(string $url, string $type = 'info', string $message = '')
    {
        return redirect()->to($url)->with($type, $message);
    }

    /**
     * Check apakah user sudah login
     * 
     * @return bool
     */
    protected function isLoggedIn(): bool
    {
        return session()->has('logged_in');
    }

    /**
     * Get current user ID
     * 
     * @return int|null
     */
    protected function getCurrentUserId(): ?int
    {
        return session()->get('user_id');
    }

    /**
     * Get current user role
     * 
     * @return string|null
     */
    protected function getCurrentUserRole(): ?string
    {
        return session()->get('user_role');
    }
}

