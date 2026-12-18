<?php

namespace App\Controllers;

use App\Models\MobilModel;
use App\Models\PelangganModel;
use App\Models\ServisModel;
use App\Models\SparepartModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Rentang hari ini dan bulan ini (zona waktu aplikasi: Config\App::$appTimezone)
        $awalHari  = date('Y-m-d 00:00:00');
        $awalBesok = date('Y-m-d 00:00:00', strtotime('+1 day'));
        $awalBulan = date('Y-m-01 00:00:00');
        $bulanDepan = date('Y-m-01 00:00:00', strtotime('first day of next month'));

        $unit = (new MobilModel())->selectSum('stok', 'total')->first();

        $jualBulan = $db->table('penjualan')
            ->select('COUNT(*) AS jumlah, COALESCE(SUM(total_bayar), 0) AS total', false)
            ->where('created_at >=', $awalBulan)
            ->where('created_at <', $bulanDepan)
            ->get()->getRowArray();

        $servisHari = (new ServisModel())->selectSum('total_biaya', 'total')
            ->where('status_bayar', 'lunas')
            ->where('dibayar_pada >=', $awalHari)
            ->where('dibayar_pada <', $awalBesok)
            ->first();

        $sparepart = new SparepartModel();

        return view('dashboard/index', [
            'title'            => 'Dashboard Overview',
            'unit_tersedia'    => (int) ($unit['total'] ?? 0),
            'total_pelanggan'  => (new PelangganModel())->countAllResults(),
            'servis_proses'    => (new ServisModel())->where('status', 'proses')->countAllResults(),
            'stok_tipis'       => $sparepart->where('stok <=', SparepartModel::BATAS_STOK_MENIPIS)->countAllResults(),
            'jual_bulan_jml'   => (int) ($jualBulan['jumlah'] ?? 0),
            'jual_bulan_total' => (float) ($jualBulan['total'] ?? 0),
            'servis_hari'      => (float) ($servisHari['total'] ?? 0),
            'servis_aktif'     => (new ServisModel())->select('servis.*, pelanggan.nama AS nama_pelanggan, mekanik.nama AS nama_mekanik')
                ->join('pelanggan', 'pelanggan.id = servis.pelanggan_id')
                ->join('mekanik', 'mekanik.id = servis.mekanik_id')
                ->where('servis.status', 'proses')->orderBy('servis.id', 'DESC')->findAll(5),
            'sparepart_tipis'  => $sparepart->where('stok <=', SparepartModel::BATAS_STOK_MENIPIS)->orderBy('stok', 'ASC')->findAll(5),
            'penjualan_baru'   => (new \App\Models\PenjualanModel())->getFullTerbaru(5),
        ]);
    }
}
