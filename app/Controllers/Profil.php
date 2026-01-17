<?php namespace App\Controllers;
use App\Models\KriteriaModel;
use App\Models\SubKriteriaModel;
use App\Models\ProfilModel;

class Profil extends BaseController {
    public function __construct() { $this->session = session(); }

    public function index() {
        $data['profil'] = (new ProfilModel())->findAll();
        return view('profil/index', $data);
    }

    public function step1() {
        $data['items'] = (new KriteriaModel())->findAll();
        if(count($data['items']) < 2) return redirect()->to(base_url('kriteria'))->with('error', 'Minimal 2 Kriteria');
        return view('profil/step1_kriteria', $data);
    }

    public function proses_kriteria() {
        $items = (new KriteriaModel())->findAll();
        // Kirim nama kolom ID yg benar: 'id_kriteria'
        $bobot = $this->hitung_eigen($items, $this->request->getPost('nilai'), 'id_kriteria');
        $this->session->set('temp_bobot_kriteria', $bobot);
        return redirect()->to(base_url('profil/sub'));
    }

    public function step2() {
        $kriteria = (new KriteriaModel())->getTree();
        $idx = $this->request->getGet('index') ?? 0;

        if($idx >= count($kriteria)) return redirect()->to(base_url('profil/simpan'));

        $curr = $kriteria[$idx];
        if(empty($curr['subs'])) return redirect()->to(base_url('profil/sub?index='.($idx+1)));

        $data['current'] = $curr;
        $data['next_index'] = $idx + 1;
        $data['items'] = $curr['subs'];
        return view('profil/step2_sub', $data);
    }

    public function proses_sub() {
        $k_id = $this->request->getPost('kriteria_id');
        $next = $this->request->getPost('next_index');
        
        // Sesuaikan FK id_kriteria
        $items = (new SubKriteriaModel())->where('id_kriteria', $k_id)->findAll();
        // Kirim nama kolom ID yg benar: 'id_sub_kriteria'
        $bobot = $this->hitung_eigen($items, $this->request->getPost('nilai'), 'id_sub_kriteria');

        $saved = $this->session->get('temp_bobot_sub') ?? [];
        $saved[$k_id] = $bobot;
        $this->session->set('temp_bobot_sub', $saved);

        return redirect()->to(base_url('profil/sub?index='.$next));
    }

    public function step3_form() { return view('profil/step3_save'); }

    public function save_db() {
        $bobot_k = $this->session->get('temp_bobot_kriteria');
        $bobot_s = $this->session->get('temp_bobot_sub');
        $final_weights = [];

        foreach($bobot_k as $k_id => $bk) {
            if(isset($bobot_s[$k_id])) {
                foreach($bobot_s[$k_id] as $sub_id => $bs) {
                    $final_weights[$sub_id] = $bk * $bs;
                }
            }
        }

        (new ProfilModel())->save([
            'nama_profil' => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('desc'),
            'bobot_json' => json_encode($final_weights)
        ]);

        $this->session->remove(['temp_bobot_kriteria', 'temp_bobot_sub']);
        return redirect()->to(base_url('rekomendasi'));
    }

    public function hapus($id) {
        (new ProfilModel())->delete($id);
        return redirect()->to(base_url('profil'));
    }

    // MODIFIKASI: Tambahkan parameter $id_key agar dinamis
    private function hitung_eigen($items, $inputs, $id_key = 'id') {
        $n = count($items); 
        $matriks = []; 
        // Ambil ID sesuai parameter (id_kriteria / id_sub_kriteria)
        $ids = array_column($items, $id_key); 
        $totalCol = array_fill(0, $n, 0);
        
        for($i=0;$i<$n;$i++){ for($j=0;$j<$n;$j++){
            $id_i = $ids[$i]; $id_j = $ids[$j];
            if($i==$j) $matriks[$i][$j]=1;
            else {
                if(isset($inputs[$id_i][$id_j])) $matriks[$i][$j]=(float)$inputs[$id_i][$id_j];
                elseif(isset($inputs[$id_j][$id_i])) $matriks[$i][$j]=1/(float)$inputs[$id_j][$id_i];
                else $matriks[$i][$j]=1;
            }
            $totalCol[$j]+=$matriks[$i][$j];
        }}
        $bobot = [];
        for($i=0;$i<$n;$i++){ $sum=0; for($j=0;$j<$n;$j++) $sum+=($matriks[$i][$j]/$totalCol[$j]); $bobot[$ids[$i]]=$sum/$n; }
        return $bobot;
    }
}