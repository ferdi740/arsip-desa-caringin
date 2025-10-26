<?php

namespace App\Controllers\Admin; // Pastikan namespace-nya benar

use App\Controllers\BaseController;
use App\Models\DokumenModel; // Panggil DokumenModel
use App\Models\BagianModel;  // Panggil BagianModel

class Arsip extends BaseController
{
    protected $dokumenModel;
    protected $bagianModel;

    public function __construct()
    {
        // Buat instance model di constructor
        $this->dokumenModel = new DokumenModel();
        $this->bagianModel  = new BagianModel();
    }

    /**
     * Tampilan Halaman Utama (Read Data)
     */
    public function index()
    {
        $data = [
            'title'   => 'Manajemen Arsip Dokumen',
            // Panggil fungsi getDokumenDetail() yang kita buat di Model
            'dokumen' => $this->dokumenModel->getDokumenDetail() 
        ];

        // Kirim data ke view (yang akan kita buat di Bab 3)
        return view('admin/arsip/index_view', $data);
    }

    /**
     * Tampilan Form Tambah Data
     */
    public function new()
{
    // Ambil data 'validation' dari session (jika ada error)
    // dan ambil semua data dari tabel 'bagian'
    $data = [
        'title'   => 'Tambah Arsip Dokumen Baru',
        'bagian'  => $this->bagianModel->findAll(), // Ambil semua data bagian
        'validation' => session()->get('errors') ?? [] // Kirim error validasi ke view
    ];

    return view('admin/arsip/new_view', $data);
}

    /**
     * Proses Simpan Data Baru
     */
    public function create()
{
    // -----------------------------------------------------------------
    // 1. PENGATURAN VALIDASI (Memenuhi Catatan 1)
    // -----------------------------------------------------------------
    $rules = [
        'nama_dokumen' => [
            'rules' => 'required|min_length[5]|max_length[100]',
            'errors' => [
                'required' => 'Nama dokumen wajib diisi.',
                'min_length' => 'Nama dokumen terlalu pendek (min 5 karakter).',
                'max_length' => 'Nama dokumen terlalu panjang (max 100 karakter).',
            ]
        ],
        'bagian_id' => [
            'rules' => 'required|numeric',
            'errors' => [
                'required' => 'Bagian wajib dipilih.',
                'numeric' => 'ID Bagian tidak valid.'
            ]
        ],
        'asal_dokumen' => [
            'rules' => 'required|max_length[100]',
            'errors' => [
                'required' => 'Asal dokumen wajib diisi.',
                'max_length' => 'Asal dokumen terlalu panjang (max 100 karakter).'
            ]
        ],
        'tanggal_upload' => [
            'rules' => 'required|valid_date',
            'errors' => [
                'required' => 'Tanggal wajib diisi.',
                'valid_date' => 'Format tanggal tidak valid.'
            ]
        ],
        'path_file' => [
            'rules' => 'uploaded[path_file]' // Pastikan file diupload
                     . '|max_size[path_file,5120]' // Max 5MB (5120 KB)
                     . '|ext_in[path_file,pdf,docx,xlsx,jpg,png]', // Tipe file
            'errors' => [
                'uploaded' => 'File dokumen wajib diupload.',
                'max_size' => 'Ukuran file terlalu besar (Max 5MB).',
                'ext_in' => 'Tipe file tidak diizinkan (Hanya PDF, DOCX, XLSX, JPG, PNG).'
            ]
        ]
    ];

    // -----------------------------------------------------------------
    // 2. EKSEKUSI VALIDASI
    // -----------------------------------------------------------------
    if (! $this->validate($rules)) {
        // Jika validasi gagal
        // CATATAN 2 (Pop-up Gagal): Kita tidak perlu pop-up di sini,
        // kita kembalikan user ke form AGAR pesan error muncul di bawah input

        // Simpan pesan error di session
        session()->set('errors', $this->validator->getErrors());

        // Kembalikan ke halaman form ('new') dengan data inputan lama
        return redirect()->to('admin/arsip/new')->withInput();
    }

    // -----------------------------------------------------------------
    // 3. JIKA VALIDASI BERHASIL, PROSES FILE UPLOAD
    // -----------------------------------------------------------------

    // Ambil file dari request
    $file = $this->request->getFile('path_file');

    // Pindahkan file ke folder 'public/uploads/dokumen'
    // dan berikan nama acak (random) agar tidak ada nama file yang sama
    $newName = $file->getRandomName();
    $file->move(ROOTPATH . 'public/uploads/dokumen', $newName);

    // -----------------------------------------------------------------
    // 4. SIAPKAN DATA UNTUK DISIMPAN KE DATABASE
    // -----------------------------------------------------------------
    $data = [
        // user_id() adalah helper dari Myth/Auth untuk mengambil ID user yg sedang login
        'id_user'        => user_id(), 
        'bagian_id'      => $this->request->getPost('bagian_id'),
        'nama_dokumen'   => $this->request->getPost('nama_dokumen'),
        'tanggal_upload' => $this->request->getPost('tanggal_upload'),
        'asal_dokumen'   => $this->request->getPost('asal_dokumen'),
        'deskripsi'      => $this->request->getPost('deskripsi'),
        'path_file'      => $newName, // Simpan nama file acaknya
        'identifier_1'   => null // Kamu bisa isi ini nanti, misal dengan nomor surat
    ];

    // -----------------------------------------------------------------
    // 5. SIMPAN KE DATABASE
    // -----------------------------------------------------------------
    $this->dokumenModel->save($data);

    // -----------------------------------------------------------------
    // 6. SET POP-UP FEEDBACK (Memenuhi Catatan 2)
    // -----------------------------------------------------------------
    session()->setFlashdata('pesan', 'Data arsip baru berhasil ditambahkan!');
    session()->setFlashdata('status', 'success'); // Ini untuk SweetAlert

    // Arahkan user kembali ke halaman daftar arsip
    return redirect()->to('admin/arsip');
}

    /**
     * Tampilan Detail Data (untuk modal)
     */
    public function show($id = null)
{
    // Panggil fungsi model baru kita
    $data = $this->dokumenModel->getDetailById($id);

    if ($data) {
        // Jika data ditemukan, kirim sebagai JSON
        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data
        ]);
    } else {
        // Jika data tidak ditemukan
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Data tidak ditemukan.'
        ], 404);
    }
}

    /**
     * Tampilan Form Edit Data
     */
    public function edit($id = null)
{
    // Ambil data 'validation' dari session (jika ada error)
    // Ambil semua data dari tabel 'bagian'
    // Ambil data 'dokumen' yang spesifik berdasarkan $id
    $data = [
        'title'      => 'Edit Arsip Dokumen',
        'bagian'     => $this->bagianModel->findAll(),
        'dokumen'    => $this->dokumenModel->find($id),
        'validation' => session()->get('errors') ?? []
    ];

    // Jika data dokumen tidak ditemukan
    if (empty($data['dokumen'])) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Dokumen tidak ditemukan.');
    }

    return view('admin/arsip/edit_view', $data);
}

    /**
     * Proses Update Data
     */
    public function update($id = null)
{
    // -----------------------------------------------------------------
    // 1. PENGATURAN VALIDASI
    // -----------------------------------------------------------------
    $rules = [
        'nama_dokumen' => [
            'rules' => 'required|min_length[5]|max_length[100]',
            'errors' => [
                'required' => 'Nama dokumen wajib diisi.',
                'min_length' => 'Nama dokumen terlalu pendek (min 5 karakter).',
                'max_length' => 'Nama dokumen terlalu panjang (max 100 karakter).',
            ]
        ],
        'bagian_id' => [
            'rules' => 'required|numeric',
            'errors' => [
                'required' => 'Bagian wajib dipilih.',
            ]
        ],
        'asal_dokumen' => [
            'rules' => 'required|max_length[100]',
            'errors' => [
                'required' => 'Asal dokumen wajib diisi.',
            ]
        ],
        'tanggal_upload' => [
            'rules' => 'required|valid_date',
            'errors' => [
                'required' => 'Tanggal wajib diisi.',
            ]
        ],
        'path_file' => [
            // File TIDAK WAJIB (tidak ada 'uploaded')
            // Tapi jika diupload, HARUS memenuhi syarat ini
            'rules' => 'max_size[path_file,5120]' // Max 5MB
                     . '|ext_in[path_file,pdf,docx,xlsx,jpg,png]',
            'errors' => [
                'max_size' => 'Ukuran file terlalu besar (Max 5MB).',
                'ext_in' => 'Tipe file tidak diizinkan.'
            ]
        ]
    ];

    // -----------------------------------------------------------------
    // 2. EKSEKUSI VALIDASI
    // -----------------------------------------------------------------
    if (! $this->validate($rules)) {
        // Jika validasi gagal
        session()->set('errors', $this->validator->getErrors());
        // Kembalikan ke halaman form ('edit') dengan data inputan lama
        return redirect()->to('admin/arsip/' . $id . '/edit')->withInput();
    }

    // -----------------------------------------------------------------
    // 3. JIKA VALIDASI BERHASIL, PROSES FILE UPLOAD (Logika Tricky)
    // -----------------------------------------------------------------

    $file = $this->request->getFile('path_file');
    $fileLama = $this->request->getPost('fileLama'); // Ambil dari hidden input

    // Cek apakah admin UPLOAD FILE BARU?
    // getError() == 4 artinya 'UPLOAD_ERR_NO_FILE' (tidak ada file diupload)

    if ($file->getError() == 4) {
        // 3a. JIKA ADMIN TIDAK GANTI FILE
        $namaFile = $fileLama; // Pakai nama file yang lama
    } else {
        // 3b. JIKA ADMIN GANTI FILE

        // Ambil nama acak baru
        $namaFile = $file->getRandomName();

        // Pindahkan file baru ke folder uploads
        $file->move(ROOTPATH . 'public/uploads/dokumen', $namaFile);

        // Hapus file lama (jika file lama ada dan bukan file default)
        $filePathLama = ROOTPATH . 'public/uploads/dokumen/' . $fileLama;
        if (file_exists($filePathLama)) {
            unlink($filePathLama);
        }
    }

    // -----------------------------------------------------------------
    // 4. SIAPKAN DATA UNTUK DISIMPAN KE DATABASE
    // -----------------------------------------------------------------
    $data = [
        // id_user tidak perlu di-update, karena pengupload tetap sama
        'bagian_id'      => $this->request->getPost('bagian_id'),
        'nama_dokumen'   => $this->request->getPost('nama_dokumen'),
        'tanggal_upload' => $this->request->getPost('tanggal_upload'),
        'asal_dokumen'   => $this->request->getPost('asal_dokumen'),
        'deskripsi'      => $this->request->getPost('deskripsi'),
        'path_file'      => $namaFile, // Simpan nama file (bisa baru, bisa lama)
    ];

    // -----------------------------------------------------------------
    // 5. UPDATE KE DATABASE
    // -----------------------------------------------------------------
    $this->dokumenModel->update($id, $data); // $id dari parameter, $data dari form

    // -----------------------------------------------------------------
    // 6. SET POP-UP FEEDBACK (Catatan 2)
    // -----------------------------------------------------------------
    session()->setFlashdata('pesan', 'Data arsip berhasil diperbarui!');
    session()->setFlashdata('status', 'success');

    return redirect()->to('admin/arsip');
}

    /**
     * Proses Hapus Data
     */
    public function delete($id = null)
{
    // 1. Cari data dokumen berdasarkan ID
    $dokumen = $this->dokumenModel->find($id);

    // 2. Cek apakah datanya ada
    if (!$dokumen) {
        // Set pop-up feedback GAGAL (Catatan 2)
        session()->setFlashdata('pesan', 'Data tidak ditemukan.');
        session()->setFlashdata('status', 'error');
        return redirect()->to('admin/arsip');
    }

    try {
        // 3. Hapus file fisik dari server
        $filePath = ROOTPATH . 'public/uploads/dokumen/' . $dokumen->path_file;

        // Cek dulu apakah filenya ada sebelum dihapus
        if (file_exists($filePath)) {
            unlink($filePath); // Hapus file
        }

        // 4. Hapus data dari database
        $this->dokumenModel->delete($id);

        // 5. Set pop-up feedback SUKSES (Catatan 2)
        session()->setFlashdata('pesan', 'Data arsip berhasil dihapus.');
        session()->setFlashdata('status', 'success');
        return redirect()->to('admin/arsip');

    } catch (\Exception $e) {
        // 6. Jika terjadi error saat proses hapus (misal file permission)
        session()->setFlashdata('pesan', 'Gagal menghapus data: ' . $e->getMessage());
        session()->setFlashdata('status', 'error');
        return redirect()->to('admin/arsip');
    }
}
}