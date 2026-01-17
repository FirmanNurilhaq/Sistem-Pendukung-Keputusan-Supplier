<?php namespace App\Models;
use CodeIgniter\Model;

class ProfilModel extends Model {
    protected $table = 'ahp_profil';
    protected $primaryKey = 'id_ahp_profil'; // Ubah PK
    protected $allowedFields = ['nama_profil', 'deskripsi', 'bobot_json'];
}