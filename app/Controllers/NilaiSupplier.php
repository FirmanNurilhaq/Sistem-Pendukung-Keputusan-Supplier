<?php namespace App\Controllers;
use App\Models\SupplierModel;
use App\Models\KriteriaModel;
use App\Models\NilaiSupplierModel;

class NilaiSupplier extends BaseController {
    public function index() {
        $data['suppliers'] = (new SupplierModel())->findAll();
        return view('nilai/index', $data);
    }

    public function form($id) {
        $data['supplier'] = (new SupplierModel())->find($id);
        $data['kriteria'] = (new KriteriaModel())->getTree();
        
        $existing = (new NilaiSupplierModel())->where('supplier_id', $id)->findAll();
        $map = [];
        foreach($existing as $e) $map[$e['sub_kriteria_id']] = $e['nilai'];
        $data['nilai'] = $map;

        return view('nilai/form', $data);
    }

    public function save() {
        $supplier_id = $this->request->getPost('supplier_id');
        $inputs = $this->request->getPost('nilai');
        
        $model = new NilaiSupplierModel();
        $model->where('supplier_id', $supplier_id)->delete();

        foreach($inputs as $sub_id => $val) {
            $model->save([
                'supplier_id' => $supplier_id,
                'sub_kriteria_id' => $sub_id,
                'nilai' => $val
            ]);
        }
        return redirect()->to(base_url('nilai_supplier'));
    }
}