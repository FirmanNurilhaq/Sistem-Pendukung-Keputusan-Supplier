<?php namespace App\Models;
use CodeIgniter\Model;

class SupplierBobotModel extends Model {
    protected $table = 'supplier_bobot_ahp';
    protected $primaryKey = 'id_supplier_bobot_ahp'; // Ubah PK
    protected $allowedFields = ['id_sub_kriteria', 'id_suppliers', 'bobot_global']; // Ubah FK
}