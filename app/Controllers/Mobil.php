<?php

namespace App\Controllers;

use App\Models\MobilModel;

class Mobil extends CrudController
{
    protected string $route        = 'mobil';
    protected string $judul        = 'Stok Mobil';
    protected string $judulTunggal = 'Mobil';
    protected array $searchable    = ['kode_mobil', 'model', 'warna'];

    public function __construct()
    {
        $this->model   = new MobilModel();
        $this->fields  = [
            'kode_mobil' => ['label' => 'Kode Mobil', 'type' => 'text', 'rules' => 'required|max_length[30]|is_unique[mobil.kode_mobil,id,{id}]'],
            'model'      => ['label' => 'Model', 'type' => 'text', 'rules' => 'required|max_length[100]'],
            'tipe'       => ['label' => 'Tipe', 'type' => 'select', 'rules' => 'required|in_list[mpv,suv,hatchback,sedan,pickup]',
                             'options' => ['mpv' => 'MPV', 'suv' => 'SUV', 'hatchback' => 'Hatchback', 'sedan' => 'Sedan', 'pickup' => 'Pick-up']],
            'warna'      => ['label' => 'Warna', 'type' => 'text', 'rules' => 'required|max_length[40]'],
            'harga'      => ['label' => 'Harga On The Road (Rp)', 'type' => 'number', 'rules' => 'required|numeric|greater_than[0]|less_than[10000000000]'],
            'stok'       => ['label' => 'Stok Unit', 'type' => 'number', 'rules' => 'required|is_natural|less_than[100000]'],
        ];
        $this->columns = [
            'kode_mobil' => ['label' => 'Kode', 'format' => 'text'],
            'model'      => ['label' => 'Model', 'format' => 'text'],
            'tipe'       => ['label' => 'Tipe', 'format' => 'badge'],
            'warna'      => ['label' => 'Warna', 'format' => 'text'],
            'harga'      => ['label' => 'Harga OTR', 'format' => 'rupiah'],
            'stok'       => ['label' => 'Stok', 'format' => 'angka'],
        ];
    }

    protected function alasanTidakBisaHapus(int $id): ?string
    {
        if (\Config\Database::connect()->table('penjualan')->where('mobil_id', $id)->countAllResults() > 0) {
            return 'Mobil tidak dapat dihapus karena sudah tercatat pada penjualan. Ubah stoknya menjadi 0 bila unit sudah tidak dijual.';
        }

        return null;
    }
}
