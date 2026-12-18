<?php

namespace App\Controllers;

use App\Models\MekanikModel;

class Mekanik extends CrudController
{
    protected string $route        = 'mekanik';
    protected string $judul        = 'Data Mekanik';
    protected string $judulTunggal = 'Mekanik';
    protected array $searchable    = ['nama', 'spesialisasi'];

    public function __construct()
    {
        $this->model   = new MekanikModel();
        $this->fields  = [
            'nama'         => ['label' => 'Nama Mekanik', 'type' => 'text', 'rules' => 'required|max_length[100]'],
            'telepon'      => ['label' => 'Telepon', 'type' => 'tel', 'rules' => 'required|regex_match[/^[0-9+\-\s]{8,20}$/]'],
            'spesialisasi' => ['label' => 'Spesialisasi', 'type' => 'text', 'rules' => 'required|max_length[100]'],
            'status'       => ['label' => 'Status', 'type' => 'select', 'rules' => 'required|in_list[tersedia,sibuk]',
                               'options' => ['tersedia' => 'Tersedia', 'sibuk' => 'Sibuk']],
        ];
        $this->columns = [
            'nama'         => ['label' => 'Nama', 'format' => 'text'],
            'telepon'      => ['label' => 'Telepon', 'format' => 'text'],
            'spesialisasi' => ['label' => 'Spesialisasi', 'format' => 'text'],
            'status'       => ['label' => 'Status', 'format' => 'badge'],
        ];
    }

    protected function alasanTidakBisaHapus(int $id): ?string
    {
        if (\Config\Database::connect()->table('servis')->where('mekanik_id', $id)->countAllResults() > 0) {
            return 'Mekanik tidak dapat dihapus karena sudah menangani servis.';
        }

        return null;
    }
}
