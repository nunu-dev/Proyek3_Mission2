<?php
namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;
    
    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        helper(['form', 'url']);
    }
    
    // READ - Display all data
    public function index()
    {
        $keyword = $this->request->getVar('keyword');
        
        if ($keyword) {
            $mahasiswa = $this->mahasiswaModel->searchMahasiswa($keyword);
        } else {
            $mahasiswa = $this->mahasiswaModel->findAll();
        }
        
        $data = [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => $mahasiswa,
            'keyword' => $keyword
        ];
        
        return view('mahasiswa/index', $data);
    }
    
    // CREATE - Form
    public function create()
    {
        $data = [
            'title' => 'Tambah Data Mahasiswa',
            'validation' => \Config\Services::validation()
        ];
        
        return view('mahasiswa/create', $data);
    }
    
    // CREATE - Store
    public function store()
    {
        // Validation rules
        if (!$this->validate([
            'nim' => 'required|is_unique[mahasiswa.nim]',
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'jurusan' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required|valid_date'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->mahasiswaModel->save([
            'nim' => $this->request->getVar('nim'),
            'nama' => $this->request->getVar('nama'),
            'email' => $this->request->getVar('email'),
            'jurusan' => $this->request->getVar('jurusan'),
            'alamat' => $this->request->getVar('alamat'),
            'tanggal_lahir' => $this->request->getVar('tanggal_lahir')
        ]);
        
        session()->setFlashdata('success', 'Data mahasiswa berhasil ditambahkan');
        return redirect()->to('/mahasiswa');
    }
    
    // UPDATE - Edit form
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->find($id),
            'validation' => \Config\Services::validation()
        ];
        
        if (empty($data['mahasiswa'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Mahasiswa tidak ditemukan');
        }
        
        return view('mahasiswa/edit', $data);
    }
    
    // UPDATE - Update data
    public function update($id)
    {
        $oldData = $this->mahasiswaModel->find($id);
        
        // Check if NIM changed
        $nimRule = $this->request->getVar('nim') == $oldData['nim'] 
            ? 'required' 
            : 'required|is_unique[mahasiswa.nim]';
        
        if (!$this->validate([
            'nim' => $nimRule,
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'jurusan' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required|valid_date'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->mahasiswaModel->update($id, [
            'nim' => $this->request->getVar('nim'),
            'nama' => $this->request->getVar('nama'),
            'email' => $this->request->getVar('email'),
            'jurusan' => $this->request->getVar('jurusan'),
            'alamat' => $this->request->getVar('alamat'),
            'tanggal_lahir' => $this->request->getVar('tanggal_lahir')
        ]);
        
        session()->setFlashdata('success', 'Data mahasiswa berhasil diupdate');
        return redirect()->to('/mahasiswa');
    }
    
    // DELETE
    public function delete($id)
    {
        $this->mahasiswaModel->delete($id);
        session()->setFlashdata('success', 'Data mahasiswa berhasil dihapus');
        return redirect()->to('/mahasiswa');
    }
    
    // SEARCH (via AJAX)
    public function search()
    {
        $keyword = $this->request->getVar('keyword');
        $mahasiswa = $this->mahasiswaModel->searchMahasiswa($keyword);
        
        return $this->response->setJSON($mahasiswa);
    }
}