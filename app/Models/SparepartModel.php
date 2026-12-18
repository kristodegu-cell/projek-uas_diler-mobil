<?php

namespace App\Models;

use CodeIgniter\Model;

class SparepartModel extends Model
{
    public const BATAS_STOK_MENIPIS = 10;

    protected $table            = 'sparepart';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_sparepart', 'nama_sparepart', 'kategori', 'satuan', 'stok', 'harga_beli', 'harga_jual'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
