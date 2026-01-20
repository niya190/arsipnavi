<?php

namespace App\Controllers;

use App\Services\ArsipService;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * ArsipController
 * 
 * Controller untuk mengelola arsip navigasi
 * Menghandle request pembuatan, pembacaan, pembaruan, dan penghapusan arsip
 */
class ArsipController extends BaseController
{
    /**
     * @var ArsipService
     */
    protected $arsipService;

    /**
     * @var array
     */
    protected $helpers = ['form', 'url', 'date'];

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->arsipService = new ArsipService();
    }

    /**
     * Menampilkan daftar arsip dokumentasi
     * 
     * @return string
     */
    public function index()
    {
        // Ambil filter dari query string
        $filters = [
            'search' => $this->request->getGet('search'),
            'type' => $this->request->getGet('type'),
            'category' => $this->request->getGet('kategori'),
            'year' => $this->request->getGet('tahun'),
        ];

        // Get dokumen dengan pagination
        $result = $this->arsipService->getDocumentsWithPagination(20, $filters);

        $data = [
            'title' => 'Arsip Dokumentasi Navigasi',
            'arsip' => $result['documents'],
            'pager' => $result['pager'],
            'search' => $filters['search'],
            'type_filter' => $filters['type'],
            'kategori_filter' => $filters['category'],
            'tahun_filter' => $filters['year']
        ];

        return view('arsip/index', $data);
    }

    /**
     * Menampilkan dashboard arsip
     */
    public function dashboard()
    {
        $stats = $this->arsipModel->getArchiveStats();
        $latestDocs = $this->arsipModel->getLatestDocuments(10);
        $totalDocs = $this->arsipModel->countAllResults();

        $data = [
            'title' => 'Dashboard Arsip',
            'stats' => $stats,
            'latestDocs' => $latestDocs,
            'totalDocs' => $totalDocs
        ];
 dengan statistik
     * 
     * @return string
     */
    public function dashboard()
    {
       
     * @return string
     */
    public function create()
    {
        $data = [
            'title' => 'Upload Dokumen Baru',
            'latestDocs' => $latestDocs,

        return view('arsip/create', $data);
    }

    /**
     * 
     * @return RedirectResponse
     */
    public function store()
    {
        // Ambil data dari request
        $data = [
            'nama_file' => $this->request->getPost('nama_file'),
            'tipe_dokumen' => $this->request->getPost('tipe_dokumen'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tanggal_dokumen' => $this->request->getPost('tanggal_dokumen'),
            'kategori' => $this->request->getPost('kategori'),
            'tag' => $this->request->getPost('tag'),
            'penulis' => $this->request->getPost('penulis'),
            'format_file' => $this->request->getPost('format_file'),
            'status' => $this->request->getPost('status') ?? 'aktif',
            'akses_level' => $this->request->getPost('akses_level') ?? 'internal',
        ];

        // Ambil file
        $file = $this->request->getFile('file_path');

        // Create dokumen menggunakan service
        $result = $this->arsipService->createDocument($data, $file);

        if ($result) {
            return redirect()->to('/arsip')->with('success', 'Dokumen berhasil diunggah');
        }

        $validationService = $this->arsipService->getFileService();
        return redirect()->back()
                       ->withInput()
                       ->with('error', 'Gagal menyimpan dokumen. Pastikan file valid dan format didukung.
        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan dokumen');
    }

    /**
     * Menampilkan detail dokumen arsip
     * 
     * @param int $id Dokumen ID
     * 
     * @return string|RedirectResponse
     */
    public function show($id)
    {
        $dokumen = $this->arsipService->getDocument($id);

        if (!$dokumen) {
            return redirect()->to('/arsip')->with('error', 'Dokumen tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Dokumen Arsip: ' . $dokumen['nama_file'],
            'dokumen' => $dokumen
        ];

        return view('arsip/show', $data);
    }

    /**
     * Menampilkan form edit dokumen
     * 
     * @param int $id Dokumen ID
     * 
     * @return string|RedirectResponse
     */
    public function edit($id)
    {
        $dokumen = $this->arsipService->getDocument($id);

        if (!$dokumen) {
            return redirect()->to('/arsip')->with('error', 'Dokumen tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Dokumen Arsip',
            'dokumen' => $dokumen,
        ];

        return view('arsip/edit', $data);
    }

    /**
     * Update dokumen di database
     * 
     * @param int $id Dokumen ID
     * 
     * @return RedirectResponse
     */
    public function update($id)
    {
        // Ambil data dari request
        $data = [
            'nama_file' => $this->request->getPost('nama_file'),
            'tipe_dokumen' => $this->request->getPost('tipe_dokumen'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tanggal_dokumen' => $this->request->getPost('tanggal_dokumen'),
            'kategori' => $this->request->getPost('kategori'),
            'tag' => $this->request->getPost('tag'),
            'penulis' => $this->request->getPost('penulis'),
            'format_file' => $this->request->getPost('format_file'),
            'status' => $this->request->getPost('status'),
            'akses_level' => $this->request->getPost('akses_level'),
        ];

        // Ambil file jika ada
        $file = $this->request->getFile('file_path');

        // Update dokumen menggunakan service
        if ($this->arsipService->updateDocument($id, $data, $file)) {
            return redirect()->to('/arsip/' . $id)->with('success', 'Dokumen berhasil diperbarui');
        }

        return redirect()->back()
                       ->withInput()
                       ->with('error', 'Gagal memperbarui dokumen. Pastikan data valid.');
    }

    /**
     * Menghapus dokumen (soft delete)
     */
    public function delete($id)
    {
        $dokumen = $this->arsipModel->find($id);

        if (!$dokumen) {
            return redirect()->to('/arsip')->with('error', 'Dokumen tidak ditemukan');
        }

        if ($this->arsipModel->delete($id)) {
            return redirect()->to('/arsip')->with('success', 'Dokumen berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus dokumen');
    }

    /**
     * Download dokumen
     * 
     * @param int $id Dokumen ID
     * 
     * @return RedirectResponse|ResponseInterface
     */
    public function download($id)
    {
        $dokumen = $this->arsipService->getDocument($id);

        if (!$dokumen) {
            return redirect()->to('/arsip')->with('error', 'Dokumen tidak ditemukan');
        }

        $fileService = $this->arsipService->getFileService();

        if (!$fileService->fileExists($dokumen['file_path'])) {
            return redirect()->to('/arsip')->with('error', 'File tidak ditemukan');
        }
 
     * @param string $category Kategori dokumen
     * 
     * @return string
     */
    public function byCategory($category)
    {
        $dokumen = $this->arsipService->getByCategory($category);

        $data = [
            'title' => 'Arsip Kategori: ' . ucfirst(str_replace('_', ' ', $category)
    {
        $dokumen = $this->arsipModel->getByCategory($category);

        $data = [
            'title' => 'Arsip - ' . ucfirst($category),
            'arsip' => $dokumen,
            'kategori' => $category
        ];

        return view('arsip/by_category', $data);
    } 
     * @param string $type Tipe dokumen
     * 
     * @return string
     */
    public function byType($type)
    {
        $dokumen = $this->arsipService->getByType($type);

        $data = [
            'title' => 'Arsip Tipe: ' . ucfirst(str_replace('_', ' ', $type)
        $dokumen = $this->arsipModel->getByType($type);

        $data = [
            'title' => 'Arsip - ' . ucfirst($type),
            'arsip' => $dokumen,
            'tipe' => $type
        ];

        return view('arsip/by_type', $data);
    } 
     * @param int $year Tahun dokumen
     * 
     * @return string
     */
    public function byYear($year)
    {
        $dokumen = $this->arsipService->getByYear((int)$year);

        $data = [
            'title' => 'Arsip
        $dokumen = $this->arsipModel->getByYear($year);

        $data = [
            'title' => 'Arsip - Tahun ' . $year,
            'arsip' => $dokumen,
            'tahun' => $year
        ];

        return view(' berdasarkan keyword
     * 
     * @return string|RedirectResponse
     */
    public function search()
    {
        $keyword = $this->request->getGet('q');

        if (!$keyword) {
            return redirect()->to('/arsip');
        }

        $results = $this->arsipService
            return redirect()->to('/arsip');
        }

        $results = $this->arsipModel->searchDocuments($keyword);

        $data = [
            'title' => 'Hasil Pencarian: ' . $keyword,
            'arsip' => $results,
            'keyword' => $keyword
        ]; via AJAX
     * 
     * @param int $id Dokumen ID
     * 
     * @return ResponseInterface
     */
    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');

        if (!$this->arsipService->updateStatus($id, $status)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal memperbarui status dokumen'
            ])->setStatusCode(400);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Status dokumen berhasil diperbarui'
        ]

        if ($this->arsipModel->update($id, ['status' => $status])) {
            return $this->response->setJSON(['success' => true, 'message' => 'Status berhasil diperbarui']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui status'])->setStatusCode(500);
    }
}
