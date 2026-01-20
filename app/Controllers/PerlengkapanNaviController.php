<?php

namespace App\Controllers;

use App\Models\PerlengkapanNavigasi;
use CodeIgniter\HTTP\ResponseInterface;

class PerlengkapanNaviController extends BaseController
{
    protected $perlengkapanModel;
    protected $helpers = ['form', 'url', 'date'];

    public function __construct()
    {
        $this->perlengkapanModel = new PerlengkapanNavigasi();
    }

    /**
     * Menampilkan daftar perlengkapan navigasi
     */
    public function index()
    {
        $search = $this->request->getGet('search');
        $type = $this->request->getGet('type');
        $kondisi = $this->request->getGet('kondisi');
        $status = $this->request->getGet('status');

        $query = $this->perlengkapanModel;

        if ($search) {
            $query = $query->like('nama_perlengkapan', $search)
                          ->orLike('kode_barang', $search)
                          ->orLike('nomor_seri', $search);
        }

        if ($type) {
            $query = $query->where('tipe_navigasi', $type);
        }

        if ($kondisi) {
            $query = $query->where('kondisi', $kondisi);
        }

        if ($status) {
            $query = $query->where('status', $status);
        }

        $data = [
            'title' => 'Manajemen Perlengkapan Navigasi',
            'perlengkapan' => $query->orderBy('nama_perlengkapan', 'ASC')
                                   ->paginate(20),
            'pager' => $this->perlengkapanModel->pager,
            'search' => $search,
            'type_filter' => $type,
            'kondisi_filter' => $kondisi,
            'status_filter' => $status
        ];

        return view('perlengkapan_navigasi/index', $data);
    }

    /**
     * Menampilkan dashboard/overview perlengkapan
     */
    public function dashboard()
    {
        $stats = $this->perlengkapanModel->getStockStatus();
        $damagedEquipment = $this->perlengkapanModel->getDamagedEquipment();
        $needCalibration = $this->perlengkapanModel->getNeedCalibration();

        $data = [
            'title' => 'Dashboard Perlengkapan Navigasi',
            'stats' => $stats,
            'damagedCount' => count($damagedEquipment),
            'calibrationCount' => count($needCalibration),
            'damageList' => array_slice($damagedEquipment, 0, 5),
            'calibrationList' => array_slice($needCalibration, 0, 5)
        ];

        return view('perlengkapan_navigasi/dashboard', $data);
    }

    /**
     * Menampilkan form tambah perlengkapan baru
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Perlengkapan Navigasi Baru',
            'validation' => \Config\Services::validation()
        ];

        return view('perlengkapan_navigasi/create', $data);
    }

    /**
     * Menyimpan perlengkapan baru ke database
     */
    public function store()
    {
        if (!$this->validate($this->perlengkapanModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $foto = $this->request->getFile('foto_path');
        $fotoPath = null;

        if ($foto && $foto->isValid()) {
            $fileName = $foto->getRandomName();
            $foto->move(WRITEPATH . 'uploads/perlengkapan', $fileName);
            $fotoPath = 'uploads/perlengkapan/' . $fileName;
        }

        $data = [
            'nama_perlengkapan' => $this->request->getPost('nama_perlengkapan'),
            'kode_barang' => $this->request->getPost('kode_barang'),
            'tipe_navigasi' => $this->request->getPost('tipe_navigasi'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'lokasi_penyimpanan' => $this->request->getPost('lokasi_penyimpanan'),
            'jumlah_total' => $this->request->getPost('jumlah_total'),
            'jumlah_tersedia' => $this->request->getPost('jumlah_tersedia'),
            'kondisi' => $this->request->getPost('kondisi'),
            'merk' => $this->request->getPost('merk'),
            'nomor_seri' => $this->request->getPost('nomor_seri') ?? null,
            'tanggal_perolehan' => $this->request->getPost('tanggal_perolehan'),
            'harga_perolehan' => $this->request->getPost('harga_perolehan') ?? 0,
            'tanggal_kalibrasi_terakhir' => $this->request->getPost('tanggal_kalibrasi_terakhir') ?? null,
            'status' => $this->request->getPost('status') ?? 'aktif',
            'catatan' => $this->request->getPost('catatan') ?? null,
            'foto_path' => $fotoPath,
            'created_by' => 1
        ];

        if ($this->perlengkapanModel->insert($data)) {
            return redirect()->to('/perlengkapan-navigasi')->with('success', 'Perlengkapan berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan perlengkapan');
    }

    /**
     * Menampilkan detail perlengkapan
     */
    public function show($id)
    {
        $perlengkapan = $this->perlengkapanModel->find($id);

        if (!$perlengkapan) {
            return redirect()->to('/perlengkapan-navigasi')->with('error', 'Perlengkapan tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Perlengkapan',
            'perlengkapan' => $perlengkapan
        ];

        return view('perlengkapan_navigasi/show', $data);
    }

    /**
     * Menampilkan form edit perlengkapan
     */
    public function edit($id)
    {
        $perlengkapan = $this->perlengkapanModel->find($id);

        if (!$perlengkapan) {
            return redirect()->to('/perlengkapan-navigasi')->with('error', 'Perlengkapan tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Perlengkapan Navigasi',
            'perlengkapan' => $perlengkapan,
            'validation' => \Config\Services::validation()
        ];

        return view('perlengkapan_navigasi/edit', $data);
    }

    /**
     * Update perlengkapan ke database
     */
    public function update($id)
    {
        $perlengkapan = $this->perlengkapanModel->find($id);

        if (!$perlengkapan) {
            return redirect()->to('/perlengkapan-navigasi')->with('error', 'Perlengkapan tidak ditemukan');
        }

        // Custom validation untuk kode yang unik (kecuali data sendiri)
        $validationRules = $this->perlengkapanModel->validationRules;
        $validationRules['kode_barang'] = 'required|is_unique[perlengkapan_navigasi.kode_barang,id,' . $id . ']|max_length[50]';

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $foto = $this->request->getFile('foto_path');
        $fotoPath = $perlengkapan['foto_path'];

        if ($foto && $foto->isValid()) {
            if ($fotoPath && file_exists(WRITEPATH . $fotoPath)) {
                unlink(WRITEPATH . $fotoPath);
            }

            $fileName = $foto->getRandomName();
            $foto->move(WRITEPATH . 'uploads/perlengkapan', $fileName);
            $fotoPath = 'uploads/perlengkapan/' . $fileName;
        }

        $data = [
            'nama_perlengkapan' => $this->request->getPost('nama_perlengkapan'),
            'tipe_navigasi' => $this->request->getPost('tipe_navigasi'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'lokasi_penyimpanan' => $this->request->getPost('lokasi_penyimpanan'),
            'jumlah_total' => $this->request->getPost('jumlah_total'),
            'jumlah_tersedia' => $this->request->getPost('jumlah_tersedia'),
            'kondisi' => $this->request->getPost('kondisi'),
            'merk' => $this->request->getPost('merk'),
            'nomor_seri' => $this->request->getPost('nomor_seri') ?? null,
            'tanggal_perolehan' => $this->request->getPost('tanggal_perolehan'),
            'harga_perolehan' => $this->request->getPost('harga_perolehan') ?? 0,
            'tanggal_kalibrasi_terakhir' => $this->request->getPost('tanggal_kalibrasi_terakhir') ?? null,
            'status' => $this->request->getPost('status'),
            'catatan' => $this->request->getPost('catatan') ?? null,
            'foto_path' => $fotoPath,
            'updated_by' => 1
        ];

        if ($this->perlengkapanModel->update($id, $data)) {
            return redirect()->to('/perlengkapan-navigasi/' . $id)->with('success', 'Perlengkapan berhasil diperbarui');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui perlengkapan');
    }

    /**
     * Menghapus perlengkapan (soft delete)
     */
    public function delete($id)
    {
        $perlengkapan = $this->perlengkapanModel->find($id);

        if (!$perlengkapan) {
            return redirect()->to('/perlengkapan-navigasi')->with('error', 'Perlengkapan tidak ditemukan');
        }

        if ($this->perlengkapanModel->delete($id)) {
            return redirect()->to('/perlengkapan-navigasi')->with('success', 'Perlengkapan berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus perlengkapan');
    }

    /**
     * Mendapatkan perlengkapan berdasarkan tipe
     */
    public function byType($type)
    {
        $equipment = $this->perlengkapanModel->getByType($type);

        $data = [
            'title' => 'Perlengkapan - ' . ucfirst($type),
            'perlengkapan' => $equipment,
            'type' => $type
        ];

        return view('perlengkapan_navigasi/by_type', $data);
    }

    /**
     * Menampilkan perlengkapan yang tersedia
     */
    public function available()
    {
        $equipment = $this->perlengkapanModel->getAvailableEquipment();

        $data = [
            'title' => 'Perlengkapan Tersedia',
            'perlengkapan' => $equipment
        ];

        return view('perlengkapan_navigasi/available', $data);
    }

    /**
     * Menampilkan perlengkapan yang perlu kalibrasi
     */
    public function needCalibration()
    {
        $equipment = $this->perlengkapanModel->getNeedCalibration();

        $data = [
            'title' => 'Perlengkapan Perlu Kalibrasi',
            'perlengkapan' => $equipment
        ];

        return view('perlengkapan_navigasi/need_calibration', $data);
    }

    /**
     * Menampilkan perlengkapan yang rusak
     */
    public function damaged()
    {
        $equipment = $this->perlengkapanModel->getDamagedEquipment();

        $data = [
            'title' => 'Perlengkapan Rusak',
            'perlengkapan' => $equipment
        ];

        return view('perlengkapan_navigasi/damaged', $data);
    }

    /**
     * Update kondisi perlengkapan
     */
    public function updateCondition($id)
    {
        $perlengkapan = $this->perlengkapanModel->find($id);

        if (!$perlengkapan) {
            return $this->response->setJSON(['success' => false, 'message' => 'Perlengkapan tidak ditemukan'])->setStatusCode(404);
        }

        $kondisi = $this->request->getPost('kondisi');
        $allowedKondisi = ['baik', 'cukup', 'rusak_ringan', 'rusak_berat'];

        if (!in_array($kondisi, $allowedKondisi)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kondisi tidak valid'])->setStatusCode(400);
        }

        if ($this->perlengkapanModel->update($id, ['kondisi' => $kondisi])) {
            return $this->response->setJSON(['success' => true, 'message' => 'Kondisi berhasil diperbarui']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui kondisi'])->setStatusCode(500);
    }

    /**
     * Update stok perlengkapan
     */
    public function updateStock($id)
    {
        $perlengkapan = $this->perlengkapanModel->find($id);

        if (!$perlengkapan) {
            return $this->response->setJSON(['success' => false, 'message' => 'Perlengkapan tidak ditemukan'])->setStatusCode(404);
        }

        $jumlahTersedia = $this->request->getPost('jumlah_tersedia');

        if (!is_numeric($jumlahTersedia) || $jumlahTersedia < 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Jumlah tidak valid'])->setStatusCode(400);
        }

        if ($jumlahTersedia > $perlengkapan['jumlah_total']) {
            return $this->response->setJSON(['success' => false, 'message' => 'Jumlah tersedia tidak boleh melebihi total'])->setStatusCode(400);
        }

        if ($this->perlengkapanModel->update($id, ['jumlah_tersedia' => $jumlahTersedia])) {
            return $this->response->setJSON(['success' => true, 'message' => 'Stok berhasil diperbarui']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui stok'])->setStatusCode(500);
    }

    /**
     * Update tanggal kalibrasi
     */
    public function updateCalibration($id)
    {
        $perlengkapan = $this->perlengkapanModel->find($id);

        if (!$perlengkapan) {
            return $this->response->setJSON(['success' => false, 'message' => 'Perlengkapan tidak ditemukan'])->setStatusCode(404);
        }

        $tanggalKalibrasi = $this->request->getPost('tanggal_kalibrasi_terakhir');

        if (!$tanggalKalibrasi || !strtotime($tanggalKalibrasi)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tanggal tidak valid'])->setStatusCode(400);
        }

        if ($this->perlengkapanModel->update($id, ['tanggal_kalibrasi_terakhir' => $tanggalKalibrasi])) {
            return $this->response->setJSON(['success' => true, 'message' => 'Tanggal kalibrasi berhasil diperbarui']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui tanggal kalibrasi'])->setStatusCode(500);
    }
}
