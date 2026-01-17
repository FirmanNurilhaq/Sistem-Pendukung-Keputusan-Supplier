<?php namespace App\Models;
use CodeIgniter\Model;

class KriteriaModel extends Model {
    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria'; // Ubah PK
    protected $allowedFields = ['nama_kriteria'];

    public function getTree() {
        $db = \Config\Database::connect();
        $kriteria = $this->findAll();
        foreach($kriteria as &$k) {
            // Ubah FK id_kriteria
            $k['subs'] = $db->table('sub_kriteria')->where('id_kriteria', $k['id_kriteria'])->get()->getResultArray();
        }
        return $kriteria;
    }
}