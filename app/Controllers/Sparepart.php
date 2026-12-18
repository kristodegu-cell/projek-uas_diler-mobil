<?php

namespace App\Controllers;

use App\Models\SparepartModel;

class Sparepart extends CrudController
{
    protected string $route        = 'sparepart';
    protected string $judul        = 'Stok Sparepart';
    protected string $judulTunggal = 'Sparepart';
    protected array $searchable    = ['kode_sparepart', 'nama_sparepart', 'kategori'];

    public function __construct()
    {
        $this->model   = new SparepartModel();
        $kategori      = ['oli' => 'Oli', 'filter' => 'Filter', 'rem' => 'Rem', 'transmisi' => 'Transmisi',
                          'kelistrikan' => 'Kelistrikan', 'ban' => 'Ban', 'lainnya' => 'Lainnya'];
        $this->fields  = [
            'kode_sparepart' => ['label' => 'Kode Sparepart', 'type' => 'text', 'rules' => 'required|max_length[30]|is_unique[sparepart.kode_sparepart,id,{id}]'],
            'nama_sparepart' => ['label' => 'Nama Sparepart', 'type' => 'text', 'rules' => 'required|max_length[100]'],
            'kategori'       => ['label' => 'Kategori', 'type' => 'select', 'rules' => 'required|in_list[' . implode(',', array_keys($kategori)) . ']', 'options' => $kategori],
            'satuan'         => ['label' => 'Satuan', 'type' => 'text', 'rules' => 'required|max_length[20]'],
            'stok'           => ['label' => 'Stok', 'type' => 'number', 'rules' => 'required|is_natural|less_than[1000000]'],
            'harga_beli'     => ['label' => 'Harga Beli (Rp)', 'type' => 'number', 'rules' => 'required|numeric|greater_than_equal_to[0]|less_than[1000000000]'],
            'harga_jual'     => ['label' => 'Harga Jual (Rp)', 'type' => 'number', 'rules' => 'required|numeric|greater_than[0]|less_than[1000000000]'],
        ];
        $this->columns = [
            'kode_sparepart' => ['label' => 'Kode', 'format' => 'text'],
            'nama_sparepart' => ['label' => 'Nama Sparepart', 'format' => 'text'],
            'kategori'       => ['label' => 'Kategori', 'format' => 'badge'],
            'stok'           => ['label' => 'Stok', 'format' => 'angka'],
            'satuan'         => ['label' => 'Satuan', 'format' => 'text'],
            'harga_jual'     => ['label' => 'Harga Jual', 'format' => 'rupiah'],
        ];
    }

    protected function validasiTambahan(array $data, ?int $id): ?string
    {
        if ((float) $data['harga_jual'] < (float) $data['harga_beli']) {
            return 'Harga jual tidak boleh lebih rendah dari harga beli.';
        }

        return null;
    }

    protected function alasanTidakBisaHapus(int $id): ?string
    {
        if (\Config\Database::connect()->table('detail_servis')->where('sparepart_id', $id)->countAllResults() > 0) {
            return 'Sparepart tidak dapat dihapus karena sudah dipakai pada transaksi servis.';
        }

        return null;
    }
}
