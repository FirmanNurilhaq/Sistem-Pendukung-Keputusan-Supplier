<?php namespace App\Models;
use CodeIgniter\Model;

class SupplierModel extends Model {
    protected $table = 'suppliers';
    protected $primaryKey = 'id_suppliers'; // Ubah PK
    protected $allowedFields = ['nama_supplier'];
}