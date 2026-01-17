<?php namespace App\Controllers;
use App\Models\SupplierModel;

class Supplier extends BaseController {
    
    // Tampilkan List
    public function index() {
        $data['suppliers'] = (new SupplierModel())->findAll();
        return view('master/supplier', $data);
    }

    // Proses Tambah
    public function store() {
        // Ambil input 'nama' dari form
        $nama = $this->request->getPost('nama');
        
        // Simpan ke database
        (new SupplierModel())->save([
            'nama_supplier' => $nama
        ]);
        
        return redirect()->to(base_url('supplier'))->with('success', 'Supplier berhasil ditambah');
    }

    // Proses Hapus
    public function delete($id) {
        // Hapus berdasarkan ID
        (new SupplierModel())->delete($id);
        
        return redirect()->to(base_url('supplier'))->with('success', 'Supplier berhasil dihapus');
    }
}