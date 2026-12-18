<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends CrudController
{
    protected string $route        = 'pelanggan';
    protected string $judul        = 'Data Pelanggan';
    protected string $judulTunggal = 'Pelanggan';
    protected array $searchable    = ['nama', 'telepon'];

    public function __construct()
    {
        $this->model   = new PelangganModel();
        $this->fields  = [
            'nama'    => ['label' => 'Nama Pelanggan', 'type' => 'text', 'rules' => 'required|max_length[100]'],
            'telepon' => ['label' => 'Telepon', 'type' => 'tel', 'rules' => 'required|regex_match[/^[0-9+\-\s]{8,20}$/]'],
            'alamat'  => ['label' => 'Alamat', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[500]'],
        ];
        $this->columns = [
            'nama'    => ['label' => 'Nama', 'format' => 'text'],
            'telepon' => ['label' => 'Telepon', 'format' => 'text'],
            'alamat'  => ['label' => 'Alamat', 'format' => 'text'],
        ];
    }

    protected function alasanTidakBisaHapus(int $id): ?string
    {
        $db = \Config\Database::connect();
        if ($db->table('penjualan')->where('pelanggan_id', $id)->countAllResults() > 0
            || $db->table('servis')->where('pelanggan_id', $id)->countAllResults() > 0) {
            return 'Pelanggan tidak dapat dihapus karena sudah memiliki transaksi penjualan atau servis.';
        }

        return null;
    }
}
