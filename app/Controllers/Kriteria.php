<?php namespace App\Controllers;
use App\Models\KriteriaModel;
use App\Models\SubKriteriaModel;

class Kriteria extends BaseController {
    public function index() {
        $data['kriteria'] = (new KriteriaModel())->getTree();
        return view('master/kriteria', $data);
    }
    public function store() {
        // Save otomatis pakai PK model
        (new KriteriaModel())->save(['nama_kriteria' => $this->request->getPost('nama')]);
        return redirect()->to(base_url('kriteria'));
    }
    public function delete($id) {
        (new KriteriaModel())->delete($id);
        return redirect()->to(base_url('kriteria'));
    }
    public function store_sub() {
        (new SubKriteriaModel())->save([
            'id_kriteria' => $this->request->getPost('kriteria_id'), // Pastikan name di view sesuai atau ubah ini
            'nama_sub' => $this->request->getPost('nama_sub')
        ]);
        return redirect()->to(base_url('kriteria'));
    }
    public function delete_sub($id) {
        (new SubKriteriaModel())->delete($id);
        return redirect()->to(base_url('kriteria'));
    }
}