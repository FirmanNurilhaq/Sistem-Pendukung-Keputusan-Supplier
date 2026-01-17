<?php namespace App\Controllers;
use App\Models\ProfilModel;
use App\Models\SupplierModel;
use App\Models\SupplierBobotModel;

class Rekomendasi extends BaseController {
    
    public function index() {
        $data['profil'] = (new ProfilModel())->findAll();
        return view('rekomendasi/pertanyaan', $data);
    }

    public function hasil($profil_id) {
        $profil = (new ProfilModel())->find($profil_id);
        
        $bobot_user = json_decode($profil['bobot_json'], true);

        $suppliers = (new SupplierModel())->findAll();
        $rank = [];

        foreach($suppliers as $s) {
            $total_skor = 0;
            // Sesuaikan FK id_suppliers
            $kinerja = (new SupplierBobotModel())->where('id_suppliers', $s['id_suppliers'])->findAll();
            $map_kinerja = [];
            
            // Sesuaikan id_sub_kriteria
            foreach($kinerja as $k) $map_kinerja[$k['id_sub_kriteria']] = $k['bobot_global'];

            foreach($bobot_user as $sub_id => $weight_user) {
                $score_kinerja = $map_kinerja[$sub_id] ?? 0;
                $total_skor += ($score_kinerja * $weight_user);
            }

            // Sesuaikan nama_supplier
            $rank[] = ['nama' => $s['nama_supplier'], 'skor' => $total_skor];
        }

        usort($rank, function($a, $b) { return $b['skor'] <=> $a['skor']; });

        $data['profil'] = $profil;
        $data['hasil'] = $rank;
        
        return view('rekomendasi/hasil', $data);
    }
}