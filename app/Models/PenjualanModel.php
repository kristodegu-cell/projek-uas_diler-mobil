<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    public const BUNGA_PERSEN   = 8.0;      // bunga flat per tahun
    public const TENOR_TERSEDIA = [12, 24, 36, 48, 60];
    public const DP_MINIMAL     = 0.20;     // uang muka minimal 20% dari harga

    protected $table            = 'penjualan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'no_faktur', 'pelanggan_id', 'mobil_id', 'user_id', 'metode', 'harga',
        'uang_muka', 'tenor', 'bunga_persen', 'cicilan', 'total_bayar', 'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Simulasi kredit bunga flat.
     * pokok = harga - DP; bunga = pokok x bunga% x (tenor / 12);
     * cicilan = (pokok + bunga) / tenor, dibulatkan ke atas per Rp 1.000.
     *
     * @return array{pokok: float, bunga: float, cicilan: float, total_bayar: float}
     */
    public static function hitungKredit(float $harga, float $uangMuka, int $tenor, float $bungaPersen = self::BUNGA_PERSEN): array
    {
        $pokok   = max(0.0, $harga - $uangMuka);
        $bunga   = $pokok * $bungaPersen / 100 * ($tenor / 12);
        $cicilan = $tenor > 0 ? ceil((($pokok + $bunga) / $tenor) / 1000) * 1000 : 0.0;

        return [
            'pokok'       => $pokok,
            'bunga'       => $bunga,
            'cicilan'     => (float) $cicilan,
            'total_bayar' => $uangMuka + $cicilan * $tenor,
        ];
    }

    /**
     * Daftar penjualan lengkap dengan nama pelanggan, model mobil, dan sales.
     */
    public function getFull(?int $id = null)
    {
        $builder = $this->select('penjualan.*, pelanggan.nama AS nama_pelanggan, pelanggan.telepon AS telepon_pelanggan, '
                . 'mobil.model AS model_mobil, mobil.kode_mobil, mobil.warna, users.username AS nama_sales')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id')
            ->join('mobil', 'mobil.id = penjualan.mobil_id')
            ->join('users', 'users.id = penjualan.user_id', 'left');

        if ($id !== null) {
            return $builder->where('penjualan.id', $id)->first();
        }

        return $builder->orderBy('penjualan.id', 'DESC')->findAll();
    }

    /** Beberapa penjualan terbaru untuk dashboard. */
    public function getFullTerbaru(int $limit): array
    {
        return $this->select('penjualan.*, pelanggan.nama AS nama_pelanggan, mobil.model AS model_mobil')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id')
            ->join('mobil', 'mobil.id = penjualan.mobil_id')
            ->orderBy('penjualan.id', 'DESC')
            ->findAll($limit);
    }
}
