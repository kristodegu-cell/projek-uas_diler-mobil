<?php

namespace App\Models;

use CodeIgniter\Model;

class ServisModel extends Model
{
    protected $table            = 'servis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_servis', 'pelanggan_id', 'mekanik_id', 'plat_nomor', 'model_mobil', 'jenis',
        'keluhan', 'biaya_jasa', 'total_sparepart', 'total_biaya', 'status', 'status_bayar',
        'metode_bayar', 'jumlah_bayar', 'kembalian', 'dibayar_pada',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Daftar servis lengkap dengan nama pelanggan dan mekanik.
     */
    public function getFull(?int $id = null)
    {
        $builder = $this->select('servis.*, pelanggan.nama AS nama_pelanggan, pelanggan.telepon AS telepon_pelanggan, '
                . 'mekanik.nama AS nama_mekanik')
            ->join('pelanggan', 'pelanggan.id = servis.pelanggan_id')
            ->join('mekanik', 'mekanik.id = servis.mekanik_id');

        if ($id !== null) {
            return $builder->where('servis.id', $id)->first();
        }

        return $builder->orderBy('servis.id', 'DESC')->findAll();
    }
}
