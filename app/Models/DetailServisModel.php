<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailServisModel extends Model
{
    protected $table            = 'detail_servis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['servis_id', 'sparepart_id', 'jumlah', 'harga_satuan', 'subtotal'];

    protected $useTimestamps = false;

    /**
     * Rincian sparepart sebuah servis beserta nama dan satuannya.
     */
    public function getItems(int $servisId): array
    {
        return $this->select('detail_servis.*, sparepart.nama_sparepart, sparepart.kode_sparepart, sparepart.satuan')
            ->join('sparepart', 'sparepart.id = detail_servis.sparepart_id')
            ->where('detail_servis.servis_id', $servisId)
            ->findAll();
    }
}
