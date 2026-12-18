<?php

namespace App\Controllers;

use App\Models\MobilModel;
use App\Models\PelangganModel;
use App\Models\PenjualanModel;

class Penjualan extends BaseController
{
    protected PenjualanModel $penjualanModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
    }

    public function index()
    {
        return view('penjualan/index', [
            'title'     => 'Penjualan Mobil',
            'penjualan' => $this->penjualanModel->getFull(),
        ]);
    }

    public function create()
    {
        return view('penjualan/create', [
            'title'     => 'Transaksi Penjualan Baru',
            'pelanggan' => (new PelangganModel())->orderBy('nama', 'ASC')->findAll(),
            'mobil'     => (new MobilModel())->where('stok >', 0)->orderBy('model', 'ASC')->findAll(),
            'tenor'     => PenjualanModel::TENOR_TERSEDIA,
            'bunga'     => PenjualanModel::BUNGA_PERSEN,
            'dpMin'     => PenjualanModel::DP_MINIMAL,
        ]);
    }

    public function store()
    {
        $rules = [
            'pelanggan_id' => ['label' => 'Pelanggan', 'rules' => 'required|is_natural_no_zero|is_not_unique[pelanggan.id]',
                'errors' => ['required' => 'Pelanggan wajib dipilih.', 'is_not_unique' => 'Pelanggan tidak ditemukan.', 'is_natural_no_zero' => 'Pelanggan wajib dipilih.']],
            'mobil_id'     => ['label' => 'Mobil', 'rules' => 'required|is_natural_no_zero|is_not_unique[mobil.id]',
                'errors' => ['required' => 'Mobil wajib dipilih.', 'is_not_unique' => 'Mobil tidak ditemukan.', 'is_natural_no_zero' => 'Mobil wajib dipilih.']],
            'metode'       => ['label' => 'Metode pembayaran', 'rules' => 'required|in_list[tunai,kredit]',
                'errors' => ['required' => 'Metode pembayaran wajib dipilih.', 'in_list' => 'Metode pembayaran tidak valid.']],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $mobil = (new MobilModel())->find((int) $this->request->getPost('mobil_id'));
        if (! $mobil || (int) $mobil['stok'] < 1) {
            return $this->backWithErrors('Stok mobil ' . ($mobil['model'] ?? '') . ' habis.');
        }

        // Harga selalu dari database, bukan dari input form
        $harga  = (float) $mobil['harga'];
        $metode = (string) $this->request->getPost('metode');

        $uangMuka = 0.0;
        $tenor    = 0;
        $bunga    = 0.0;
        $cicilan  = 0.0;
        $total    = $harga;
        $status   = 'lunas';

        if ($metode === 'kredit') {
            $uangMuka = (float) $this->request->getPost('uang_muka');
            $tenor    = (int) $this->request->getPost('tenor');

            if (! in_array($tenor, PenjualanModel::TENOR_TERSEDIA, true)) {
                return $this->backWithErrors('Tenor harus 12, 24, 36, 48, atau 60 bulan.');
            }
            if ($uangMuka < $harga * PenjualanModel::DP_MINIMAL) {
                return $this->backWithErrors('Uang muka minimal 20% dari harga mobil (' . rupiah($harga * PenjualanModel::DP_MINIMAL) . ').');
            }
            if ($uangMuka >= $harga) {
                return $this->backWithErrors('Uang muka harus lebih kecil dari harga mobil. Pilih metode tunai bila dibayar lunas.');
            }

            $hitung  = PenjualanModel::hitungKredit($harga, $uangMuka, $tenor);
            $bunga   = PenjualanModel::BUNGA_PERSEN;
            $cicilan = $hitung['cicilan'];
            $total   = $hitung['total_bayar'];
            $status  = 'kredit';
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Kurangi stok secara atomik: hanya berhasil bila stok masih tersedia
            $db->table('mobil')
                ->set('stok', 'stok - 1', false)
                ->set('updated_at', date('Y-m-d H:i:s'))
                ->where('id', $mobil['id'])
                ->where('stok >=', 1)
                ->update();
            if ($db->affectedRows() !== 1) {
                throw new \DomainException('Stok mobil ' . $mobil['model'] . ' habis.');
            }

            $id = $this->penjualanModel->insert([
                'no_faktur'    => 'FJ-' . date('YmdHis') . random_int(10, 99),
                'pelanggan_id' => (int) $this->request->getPost('pelanggan_id'),
                'mobil_id'     => (int) $mobil['id'],
                'user_id'      => (int) session()->get('user_id'),
                'metode'       => $metode,
                'harga'        => $harga,
                'uang_muka'    => $uangMuka,
                'tenor'        => $tenor,
                'bunga_persen' => $bunga,
                'cicilan'      => $cicilan,
                'total_bayar'  => $total,
                'status'       => $status,
            ]);
            if (! $id) {
                throw new \RuntimeException('Gagal menyimpan penjualan.');
            }

            $db->transCommit();
        } catch (\DomainException $e) {
            $db->transRollback();
            return $this->backWithErrors($e->getMessage());
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Penjualan::store gagal: ' . $e->getMessage());
            return $this->backWithErrors('Transaksi penjualan gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('penjualan/cetak/' . $id))->with('success', 'Penjualan berhasil dicatat.');
    }

    public function detail($id)
    {
        $row = $this->penjualanModel->getFull((int) $id);
        if (! $row) {
            return redirect()->to(base_url('penjualan'))->with('error', 'Data penjualan tidak ditemukan.');
        }

        return view('penjualan/detail', ['title' => 'Detail Penjualan', 'p' => $row]);
    }

    public function cetak($id)
    {
        $row = $this->penjualanModel->getFull((int) $id);
        if (! $row) {
            return redirect()->to(base_url('penjualan'))->with('error', 'Data penjualan tidak ditemukan.');
        }

        return view('penjualan/cetak', ['p' => $row]);
    }

    /** Pembatalan penjualan: data dihapus dan stok mobil dikembalikan. */
    public function delete($id)
    {
        $row = $this->penjualanModel->find((int) $id);
        if (! $row) {
            return redirect()->to(base_url('penjualan'))->with('error', 'Data penjualan tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $db->table('mobil')
                ->set('stok', 'stok + 1', false)
                ->set('updated_at', date('Y-m-d H:i:s'))
                ->where('id', $row['mobil_id'])
                ->update();
            $this->penjualanModel->delete($row['id']);
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Penjualan::delete gagal: ' . $e->getMessage());
            return redirect()->to(base_url('penjualan'))->with('error', 'Penjualan gagal dibatalkan.');
        }

        return redirect()->to(base_url('penjualan'))->with('success', 'Penjualan dibatalkan dan stok mobil dikembalikan.');
    }
}
