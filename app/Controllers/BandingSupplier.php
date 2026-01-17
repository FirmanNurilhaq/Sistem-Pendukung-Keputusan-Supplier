<?php namespace App\Controllers;
use App\Models\SubKriteriaModel;
use App\Models\SupplierModel;
use App\Models\SupplierBobotModel;

class BandingSupplier extends BaseController {
    
    public function index() {
        $db = \Config\Database::connect();
        $subs = $db->table('sub_kriteria')
                   ->join('kriteria', 'kriteria.id_kriteria = sub_kriteria.id_kriteria') // Sesuaikan FK
                   ->select('sub_kriteria.*, kriteria.nama_kriteria')
                   ->orderBy('kriteria.id_kriteria', 'ASC') // Sesuaikan PK
                   ->get()->getResultArray();

        foreach($subs as &$s) {
            // Sesuaikan FK id_sub_kriteria
            $count = $db->table('supplier_bobot_ahp')->where('id_sub_kriteria', $s['id_sub_kriteria'])->countAllResults();
            $s['status'] = ($count > 0) ? 'Sudah Ada Data' : 'Belum Dibandingkan';
        }

        $data['subs'] = $subs;
        return view('banding/index', $data);
    }

    public function form($sub_id) {
        // sub_id ini mengacu pada id_sub_kriteria
        $data['sub'] = (new SubKriteriaModel())->find($sub_id);
        $data['suppliers'] = (new SupplierModel())->findAll();
        
        if(count($data['suppliers']) < 2) return redirect()->to(base_url('banding'))->with('error', 'Minimal 2 Supplier');

        return view('banding/form', $data);
    }

    public function save() {
        $sub_id = $this->request->getPost('sub_id'); // id_sub_kriteria
        $inputs = $this->request->getPost('nilai');
        $suppliers = (new SupplierModel())->findAll();
        
        // 1. Algoritma AHP
        $n = count($suppliers);
        $matriks = [];
        // Sesuaikan column id_suppliers
        $ids = array_column($suppliers, 'id_suppliers'); 
        $totalCol = array_fill(0, $n, 0);

        for($i=0; $i<$n; $i++){ 
            for($j=0; $j<$n; $j++){
                $id_i = $ids[$i]; $id_j = $ids[$j];
                if($i == $j) {
                    $matriks[$i][$j] = 1;
                } else {
                    if(isset($inputs[$id_i][$id_j])) $matriks[$i][$j] = (float)$inputs[$id_i][$id_j];
                    elseif(isset($inputs[$id_j][$id_i])) $matriks[$i][$j] = 1 / (float)$inputs[$id_j][$id_i];
                    else $matriks[$i][$j] = 1;
                }
                $totalCol[$j] += $matriks[$i][$j];
            }
        }

        $bobot_hasil = [];
        for($i=0; $i<$n; $i++){ 
            $sum = 0; 
            for($j=0; $j<$n; $j++) $sum += ($matriks[$i][$j] / $totalCol[$j]);
            $bobot_hasil[$ids[$i]] = $sum / $n; 
        }

        // 2. Simpan ke Database
        $model = new SupplierBobotModel();
        // Sesuaikan FK id_sub_kriteria
        $model->where('id_sub_kriteria', $sub_id)->delete(); 

        foreach($bobot_hasil as $sup_id => $val) {
            $model->save([
                'id_sub_kriteria' => $sub_id, // FK Baru
                'id_suppliers' => $sup_id,    // FK Baru
                'bobot_global' => $val
            ]);
        }

        return redirect()->to(base_url('banding'))->with('success', 'Perbandingan Selesai!');
    }
}