<?php

namespace App\Controllers;

use App\Models\DetailServisModel;
use App\Models\MekanikModel;
use App\Models\PelangganModel;
use App\Models\ServisModel;
use App\Models\SparepartModel;

class Servis extends BaseController
{
    protected ServisModel $servisModel;
    protected DetailServisModel $detailModel;
    protected MekanikModel $mekanikModel;
    protected SparepartModel $sparepartModel;

    public function __construct()
    {
        $this->servisModel    = new ServisModel();
        $this->detailModel    = new DetailServisModel();
        $this->mekanikModel   = new MekanikModel();
        $this->sparepartModel = new SparepartModel();
    }

    protected function ruleDasar(): array
    {
        return [
            'jenis'      => ['label' => 'Jenis servis', 'rules' => 'required|in_list[berkala,ringan,berat]',
                'errors' => ['required' => 'Jenis servis wajib dipilih.', 'in_list' => 'Jenis servis tidak valid.']],
            'keluhan'    => ['label' => 'Keluhan', 'rules' => 'required|max_length[2000]',
                'errors' => ['required' => 'Keluhan wajib diisi.', 'max_length' => 'Keluhan maksimal 2000 karakter.']],
            'biaya_jasa' => ['label' => 'Biaya jasa', 'rules' => 'required|numeric|greater_than_equal_to[0]|less_than[1000000000]',
                'errors' => ['required' => 'Biaya jasa wajib diisi.', 'numeric' => 'Biaya jasa harus berupa angka.',
                    'greater_than_equal_to' => 'Biaya jasa tidak boleh kurang dari 0.', 'less_than' => 'Biaya jasa terlalu besar.']],
        ];
    }

    public function index()
    {
        return view('servis/index', [
            'title'  => 'Servis & Booking',
            'servis' => $this->servisModel->getFull(),
        ]);
    }

    public function create()
    {
        return view('servis/create', [
            'title'      => 'Pendaftaran Servis Baru',
            'pelanggan'  => (new PelangganModel())->orderBy('nama', 'ASC')->findAll(),
            'mekanik'    => $this->mekanikModel->where('status', 'tersedia')->findAll(),
            'sparepart'  => $this->sparepartModel->where('stok >', 0)->orderBy('nama_sparepart', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = $this->ruleDasar() + [
            'pelanggan_id' => ['label' => 'Pelanggan', 'rules' => 'required|is_natural_no_zero|is_not_unique[pelanggan.id]',
                'errors' => ['required' => 'Pelanggan wajib dipilih.', 'is_not_unique' => 'Pelanggan tidak ditemukan.', 'is_natural_no_zero' => 'Pelanggan wajib dipilih.']],
            'mekanik_id'   => ['label' => 'Mekanik', 'rules' => 'required|is_natural_no_zero|is_not_unique[mekanik.id]',
                'errors' => ['required' => 'Mekanik wajib dipilih.', 'is_not_unique' => 'Mekanik tidak ditemukan.', 'is_natural_no_zero' => 'Mekanik wajib dipilih.']],
            'plat_nomor'   => ['label' => 'Plat nomor', 'rules' => 'required|max_length[15]|regex_match[/^[A-Za-z]{1,2}\s?[0-9]{1,4}\s?[A-Za-z]{0,3}$/]',
                'errors' => ['required' => 'Plat nomor wajib diisi.', 'max_length' => 'Plat nomor maksimal 15 karakter.', 'regex_match' => 'Format Plat nomor tidak sesuai (contoh: PA 1234 AB).']],
            'model_mobil'  => ['label' => 'Model mobil', 'rules' => 'required|max_length[60]',
                'errors' => ['required' => 'Model mobil wajib diisi.', 'max_length' => 'Model mobil maksimal 60 karakter.']],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $mekanikId = (int) $this->request->getPost('mekanik_id');
        $mekanik   = $this->mekanikModel->find($mekanikId);
        if (! $mekanik || $mekanik['status'] !== 'tersedia') {
            return $this->backWithErrors('Mekanik tidak valid atau sedang menangani mobil lain.');
        }

        // Gabungkan baris sparepart yang sama: sparepart_id => jumlah
        $ids     = (array) ($this->request->getPost('sparepart_id') ?? []);
        $jumlahs = (array) ($this->request->getPost('jumlah') ?? []);
        $items   = [];
        foreach ($ids as $i => $spId) {
            if (! is_scalar($spId) || (int) $spId < 1) {
                continue;
            }
            $qty = (isset($jumlahs[$i]) && is_scalar($jumlahs[$i])) ? (int) $jumlahs[$i] : 0;
            if ($qty < 1) {
                return $this->backWithErrors('Jumlah sparepart yang dipilih harus minimal 1.');
            }
            $items[(int) $spId] = ($items[(int) $spId] ?? 0) + $qty;
        }

        $daftar = [];
        if ($items !== []) {
            foreach ($this->sparepartModel->whereIn('id', array_keys($items))->findAll() as $row) {
                $daftar[(int) $row['id']] = $row;
            }
        }

        $totalSparepart = 0.0;
        $detailItems    = [];
        foreach ($items as $spId => $qty) {
            $sp = $daftar[$spId] ?? null;
            if (! $sp) {
                return $this->backWithErrors('Sparepart yang dipilih tidak ditemukan.');
            }
            if ($qty > 9999) {
                return $this->backWithErrors('Jumlah per sparepart maksimal 9999.');
            }
            if ((int) $sp['stok'] < $qty) {
                return $this->backWithErrors("Stok {$sp['nama_sparepart']} tidak mencukupi (tersisa {$sp['stok']} {$sp['satuan']}).");
            }
            $subtotal        = (float) $sp['harga_jual'] * $qty;
            $totalSparepart += $subtotal;
            $detailItems[]   = [
                'sparepart_id' => $spId,
                'jumlah'       => $qty,
                'harga_satuan' => $sp['harga_jual'],
                'subtotal'     => $subtotal,
                '_nama'        => $sp['nama_sparepart'],
            ];
        }

        $biayaJasa  = (float) $this->request->getPost('biaya_jasa');
        $totalBiaya = $biayaJasa + $totalSparepart;
        if ($totalBiaya <= 0) {
            return $this->backWithErrors('Total biaya tidak boleh nol. Isi biaya jasa atau pilih minimal satu sparepart.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $servisId = $this->servisModel->insert([
                'kode_servis'     => 'SRV-' . date('YmdHis') . random_int(10, 99),
                'pelanggan_id'    => (int) $this->request->getPost('pelanggan_id'),
                'mekanik_id'      => $mekanikId,
                'plat_nomor'      => strtoupper(trim((string) $this->request->getPost('plat_nomor'))),
                'model_mobil'     => trim((string) $this->request->getPost('model_mobil')),
                'jenis'           => (string) $this->request->getPost('jenis'),
                'keluhan'         => trim((string) $this->request->getPost('keluhan')),
                'biaya_jasa'      => $biayaJasa,
                'total_sparepart' => $totalSparepart,
                'total_biaya'     => $totalBiaya,
                'status'          => 'proses',
                'status_bayar'    => 'belum',
            ]);
            if (! $servisId) {
                throw new \RuntimeException('Gagal menyimpan data servis.');
            }

            foreach ($detailItems as $item) {
                $db->table('sparepart')
                    ->set('stok', 'stok - ' . (int) $item['jumlah'], false)
                    ->set('updated_at', date('Y-m-d H:i:s'))
                    ->where('id', $item['sparepart_id'])
                    ->where('stok >=', $item['jumlah'])
                    ->update();
                if ($db->affectedRows() !== 1) {
                    throw new \DomainException("Stok {$item['_nama']} tidak mencukupi. Silakan periksa kembali.");
                }
                unset($item['_nama']);
                $item['servis_id'] = $servisId;
                if (! $this->detailModel->insert($item)) {
                    throw new \RuntimeException('Gagal menyimpan detail sparepart.');
                }
            }

            if (! $this->mekanikModel->update($mekanikId, ['status' => 'sibuk'])) {
                throw new \RuntimeException('Gagal memperbarui status mekanik.');
            }

            $db->transCommit();
        } catch (\DomainException $e) {
            $db->transRollback();
            return $this->backWithErrors($e->getMessage());
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Servis::store gagal: ' . $e->getMessage());
            return $this->backWithErrors('Data servis gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('servis'))->with('success', 'Servis berhasil didaftarkan.');
    }

    public function detail($id)
    {
        $servis = $this->servisModel->getFull((int) $id);
        if (! $servis) {
            return redirect()->to(base_url('servis'))->with('error', 'Data servis tidak ditemukan.');
        }

        return view('servis/detail', [
            'title'   => 'Detail Servis',
            'servis'  => $servis,
            'details' => $this->detailModel->getItems((int) $id),
        ]);
    }

    public function edit($id)
    {
        $servis = $this->servisModel->getFull((int) $id);
        if (! $servis) {
            return redirect()->to(base_url('servis'))->with('error', 'Data servis tidak ditemukan.');
        }
        if ($servis['status_bayar'] === 'lunas') {
            return redirect()->to(base_url('servis'))->with('error', 'Servis ini sudah dibayar sehingga datanya tidak dapat diubah.');
        }

        return view('servis/edit', ['title' => 'Edit Data Servis', 'servis' => $servis]);
    }

    public function update($id)
    {
        $servis = $this->servisModel->find((int) $id);
        if (! $servis) {
            return redirect()->to(base_url('servis'))->with('error', 'Data servis tidak ditemukan.');
        }
        if ($servis['status_bayar'] === 'lunas') {
            return redirect()->to(base_url('servis'))->with('error', 'Servis ini sudah dibayar sehingga datanya tidak dapat diubah.');
        }

        $rules = $this->ruleDasar() + [
            'status' => ['label' => 'Status', 'rules' => 'required|in_list[proses,selesai]',
                'errors' => ['required' => 'Status wajib dipilih.', 'in_list' => 'Status tidak valid.']],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $biayaJasa  = (float) $this->request->getPost('biaya_jasa');
        $totalBiaya = (float) $servis['total_sparepart'] + $biayaJasa;
        if ($totalBiaya <= 0) {
            return $this->backWithErrors('Total biaya tidak boleh nol. Isi biaya jasa.');
        }

        $this->servisModel->update((int) $id, [
            'jenis'       => (string) $this->request->getPost('jenis'),
            'keluhan'     => trim((string) $this->request->getPost('keluhan')),
            'biaya_jasa'  => $biayaJasa,
            'total_biaya' => $totalBiaya,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        // Mekanik otomatis tersedia lagi saat servis selesai (atau sibuk lagi bila dibuka kembali)
        $this->syncStatusMekanik((int) $servis['mekanik_id']);

        return redirect()->to(base_url('servis'))->with('success', 'Data servis berhasil diperbarui.');
    }

    public function bayar($id)
    {
        $servis = $this->servisModel->find((int) $id);
        if (! $servis) {
            return redirect()->to(base_url('servis'))->with('error', 'Data servis tidak ditemukan.');
        }
        if ($servis['status'] !== 'selesai') {
            return redirect()->to(base_url('servis/detail/' . (int) $id))->with('error', 'Servis belum selesai sehingga belum dapat dibayar.');
        }
        if ($servis['status_bayar'] === 'lunas') {
            return redirect()->to(base_url('servis/detail/' . (int) $id))->with('error', 'Servis ini sudah dibayar.');
        }

        $jumlah = (float) $this->request->getPost('jumlah_bayar');
        $metode = (string) $this->request->getPost('metode_bayar');
        $total  = (float) $servis['total_biaya'];

        if (! in_array($metode, ['cash', 'qris', 'debit'], true)) {
            return $this->backWithErrors('Metode pembayaran tidak valid.');
        }
        if ($jumlah <= 0 || $jumlah < $total) {
            return $this->backWithErrors('Jumlah bayar harus sama dengan atau lebih besar dari total tagihan.');
        }
        if ($jumlah >= 10000000000) {
            return $this->backWithErrors('Jumlah bayar terlalu besar.');
        }

        $this->servisModel->update((int) $id, [
            'status_bayar' => 'lunas',
            'metode_bayar' => $metode,
            'jumlah_bayar' => $jumlah,
            'kembalian'    => $jumlah - $total,
            'dibayar_pada' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('servis/cetak/' . (int) $id));
    }

    public function cetak($id)
    {
        $servis = $this->servisModel->getFull((int) $id);
        if (! $servis || $servis['status_bayar'] !== 'lunas') {
            return redirect()->to(base_url('servis'))->with('error', 'Nota hanya tersedia untuk servis yang sudah dibayar.');
        }

        return view('servis/cetak', [
            'servis'  => $servis,
            'details' => $this->detailModel->getItems((int) $id),
            'kasir'   => (string) session()->get('username'),
        ]);
    }

    public function delete($id)
    {
        $servis = $this->servisModel->find((int) $id);
        if (! $servis) {
            return redirect()->to(base_url('servis'))->with('error', 'Data servis tidak ditemukan.');
        }
        if ($servis['status_bayar'] === 'lunas') {
            return redirect()->to(base_url('servis'))->with('error', 'Servis sudah dibayar sehingga tidak dapat dibatalkan.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            // Membatalkan servis = stok sparepart yang tercatat dikembalikan
            foreach ($this->detailModel->where('servis_id', $servis['id'])->findAll() as $d) {
                $db->table('sparepart')
                    ->set('stok', 'stok + ' . (int) $d['jumlah'], false)
                    ->set('updated_at', date('Y-m-d H:i:s'))
                    ->where('id', $d['sparepart_id'])
                    ->update();
            }
            $this->detailModel->where('servis_id', $servis['id'])->delete();
            $this->servisModel->delete($servis['id']);
            $this->syncStatusMekanik((int) $servis['mekanik_id']);
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Servis::delete gagal: ' . $e->getMessage());
            return redirect()->to(base_url('servis'))->with('error', 'Data servis gagal dibatalkan.');
        }

        return redirect()->to(base_url('servis'))->with('success', 'Servis dibatalkan dan stok sparepart dikembalikan.');
    }

    /** Status mekanik = sibuk jika masih punya servis berstatus proses, selain itu tersedia. */
    protected function syncStatusMekanik(int $mekanikId): void
    {
        $aktif = $this->servisModel->where('mekanik_id', $mekanikId)->where('status', 'proses')->countAllResults();
        $this->mekanikModel->update($mekanikId, ['status' => $aktif > 0 ? 'sibuk' : 'tersedia']);
    }
}
