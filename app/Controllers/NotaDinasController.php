<?php

namespace App\Controllers;

use App\Models\NotaDinas;
use CodeIgniter\HTTP\ResponseInterface;

class NotaDinasController extends BaseController
{
    protected $notaDinasModel;
    protected $helpers = ['form', 'url', 'date'];

    public function __construct()
    {
        $this->notaDinasModel = new NotaDinas();
    }

    /**
     * Menampilkan daftar semua nota dinas
     */
    public function index()
    {
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $urgensi = $this->request->getGet('urgensi');

        $query = $this->notaDinasModel;

        if ($search) {
            $query = $query->like('nomor_nota', $search)
                          ->orLike('perihal', $search)
                          ->orLike('pengirim', $search);
        }

        if ($status) {
            $query = $query->where('status', $status);
        }

        if ($urgensi) {
            $query = $query->where('urgensi', $urgensi);
        }

        $data = [
            'title' => 'Daftar Nota Dinas',
            'nota_dinas' => $query->orderBy('tanggal_nota', 'DESC')
                                  ->paginate(20),
            'pager' => $this->notaDinasModel->pager,
            'search' => $search,
            'status_filter' => $status,
            'urgensi_filter' => $urgensi
        ];

        return view('nota_dinas/index', $data);
    }

    /**
     * Menampilkan form tambah nota dinas baru
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Nota Dinas Baru',
            'validation' => \Config\Services::validation()
        ];

        return view('nota_dinas/create', $data);
    }

    /**
     * Menyimpan nota dinas baru ke database
     */
    public function store()
    {
        if (!$this->validate($this->notaDinasModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file_path');
        $filePath = null;

        if ($file && $file->isValid()) {
            $fileName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/nota_dinas', $fileName);
            $filePath = 'uploads/nota_dinas/' . $fileName;
        }

        $data = [
            'nomor_nota' => $this->request->getPost('nomor_nota'),
            'tanggal_nota' => $this->request->getPost('tanggal_nota'),
            'pengirim' => $this->request->getPost('pengirim'),
            'tujuan' => $this->request->getPost('tujuan'),
            'perihal' => $this->request->getPost('perihal'),
            'isi_nota' => $this->request->getPost('isi_nota'),
            'file_path' => $filePath,
            'status' => $this->request->getPost('status') ?? 'draft',
            'kategori' => $this->request->getPost('kategori'),
            'urgensi' => $this->request->getPost('urgensi'),
            'created_by' => 1
        ];

        if ($this->notaDinasModel->insert($data)) {
            return redirect()->to('/nota-dinas')->with('success', 'Nota dinas berhasil disimpan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan nota dinas');
    }

    /**
     * Menampilkan detail nota dinas
     */
    public function show($id)
    {
        $nota = $this->notaDinasModel->find($id);

        if (!$nota) {
            return redirect()->to('/nota-dinas')->with('error', 'Nota dinas tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Nota Dinas',
            'nota' => $nota
        ];

        return view('nota_dinas/show', $data);
    }

    /**
     * Menampilkan form edit nota dinas
     */
    public function edit($id)
    {
        $nota = $this->notaDinasModel->find($id);

        if (!$nota) {
            return redirect()->to('/nota-dinas')->with('error', 'Nota dinas tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Nota Dinas',
            'nota' => $nota,
            'validation' => \Config\Services::validation()
        ];

        return view('nota_dinas/edit', $data);
    }

    /**
     * Update nota dinas ke database
     */
    public function update($id)
    {
        $nota = $this->notaDinasModel->find($id);

        if (!$nota) {
            return redirect()->to('/nota-dinas')->with('error', 'Nota dinas tidak ditemukan');
        }

        // Custom validation untuk nomor yang unik (kecuali data sendiri)
        $validationRules = $this->notaDinasModel->validationRules;
        $validationRules['nomor_nota'] = 'required|is_unique[nota_dinas.nomor_nota,id,' . $id . ']';

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file_path');
        $filePath = $nota['file_path'];

        if ($file && $file->isValid()) {
            // Hapus file lama jika ada
            if ($filePath && file_exists(WRITEPATH . $filePath)) {
                unlink(WRITEPATH . $filePath);
            }

            $fileName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/nota_dinas', $fileName);
            $filePath = 'uploads/nota_dinas/' . $fileName;
        }

        $data = [
            'nomor_nota' => $this->request->getPost('nomor_nota'),
            'tanggal_nota' => $this->request->getPost('tanggal_nota'),
            'pengirim' => $this->request->getPost('pengirim'),
            'tujuan' => $this->request->getPost('tujuan'),
            'perihal' => $this->request->getPost('perihal'),
            'isi_nota' => $this->request->getPost('isi_nota'),
            'file_path' => $filePath,
            'status' => $this->request->getPost('status'),
            'kategori' => $this->request->getPost('kategori'),
            'urgensi' => $this->request->getPost('urgensi'),
            'updated_by' => 1
        ];

        if ($this->notaDinasModel->update($id, $data)) {
            return redirect()->to('/nota-dinas/' . $id)->with('success', 'Nota dinas berhasil diperbarui');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui nota dinas');
    }

    /**
     * Menghapus nota dinas (soft delete)
     */
    public function delete($id)
    {
        $nota = $this->notaDinasModel->find($id);

        if (!$nota) {
            return redirect()->to('/nota-dinas')->with('error', 'Nota dinas tidak ditemukan');
        }

        if ($this->notaDinasModel->delete($id)) {
            return redirect()->to('/nota-dinas')->with('success', 'Nota dinas berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus nota dinas');
    }

    /**
     * Menampilkan nota dinas berdasarkan kategori
     */
    public function byCategory($category)
    {
        $notes = $this->notaDinasModel->getNoteByCategory($category);

        $data = [
            'title' => 'Nota Dinas - ' . ucfirst($category),
            'nota_dinas' => $notes,
            'category' => $category
        ];

        return view('nota_dinas/by_category', $data);
    }

    /**
     * Menampilkan nota dinas berdasarkan status
     */
    public function byStatus($status)
    {
        $notes = $this->notaDinasModel->getNoteByStatus($status);

        $data = [
            'title' => 'Nota Dinas - Status ' . ucfirst($status),
            'nota_dinas' => $notes,
            'status' => $status
        ];

        return view('nota_dinas/by_status', $data);
    }

    /**
     * Menampilkan nota dinas yang mendesak
     */
    public function urgent()
    {
        $notes = $this->notaDinasModel->getUrgentNotes();

        $data = [
            'title' => 'Nota Dinas Mendesak',
            'nota_dinas' => $notes
        ];

        return view('nota_dinas/urgent', $data);
    }

    /**
     * Mengubah status nota dinas
     */
    public function updateStatus($id)
    {
        $nota = $this->notaDinasModel->find($id);

        if (!$nota) {
            return $this->response->setJSON(['success' => false, 'message' => 'Nota tidak ditemukan'])->setStatusCode(404);
        }

        $newStatus = $this->request->getPost('status');
        $allowedStatus = ['draft', 'terkirim', 'diterima', 'diproses', 'selesai'];

        if (!in_array($newStatus, $allowedStatus)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Status tidak valid'])->setStatusCode(400);
        }

        if ($this->notaDinasModel->update($id, ['status' => $newStatus])) {
            return $this->response->setJSON(['success' => true, 'message' => 'Status berhasil diperbarui']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui status'])->setStatusCode(500);
    }
}
