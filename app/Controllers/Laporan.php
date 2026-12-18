<?php

namespace App\Controllers;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    public function index()
    {
        return view('laporan/index', ['title' => 'Laporan Transaksi']);
    }

    /**
     * Rentang waktu [awal, akhir) untuk tiap periode laporan.
     * Minggu dihitung Senin-Minggu. Memakai zona waktu aplikasi (Config\App::$appTimezone).
     *
     * @return array{0: string, 1: string}
     */
    protected function rentangPeriode(string $type): array
    {
        switch ($type) {
            case 'mingguan':
                return [
                    date('Y-m-d 00:00:00', strtotime('monday this week')),
                    date('Y-m-d 00:00:00', strtotime('monday next week')),
                ];
            case 'bulanan':
                return [
                    date('Y-m-01 00:00:00'),
                    date('Y-m-01 00:00:00', strtotime('first day of next month')),
                ];
            case 'tahunan':
                return [
                    date('Y-01-01 00:00:00'),
                    ((int) date('Y') + 1) . '-01-01 00:00:00',
                ];
            case 'harian':
            default:
                return [
                    date('Y-m-d 00:00:00'),
                    date('Y-m-d 00:00:00', strtotime('+1 day')),
                ];
        }
    }

    public function exportExcel()
    {
        if (! class_exists(Spreadsheet::class) || ! class_exists(Xlsx::class)) {
            return redirect()->to(base_url('laporan'))
                ->with('error', 'Library Excel belum tersedia. Jalankan composer install di folder project.');
        }

        $type = (string) ($this->request->getGet('tipe') ?? 'harian');
        if (! in_array($type, ['harian', 'mingguan', 'bulanan', 'tahunan'], true)) {
            $type = 'harian';
        }
        $jenis = (string) ($this->request->getGet('jenis') ?? 'penjualan');
        if (! in_array($jenis, ['penjualan', 'servis'], true)) {
            $jenis = 'penjualan';
        }
        [$awal, $akhir] = $this->rentangPeriode($type);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan ' . ucfirst($jenis));

        // Teks selalu ditulis sebagai string agar isi seperti "=..." tidak dianggap rumus Excel
        $teks = static function ($sheet, string $cell, $nilai): void {
            $sheet->setCellValueExplicit($cell, (string) $nilai, DataType::TYPE_STRING);
        };

        $db = \Config\Database::connect();

        if ($jenis === 'penjualan') {
            $data = $db->table('penjualan')
                ->select('penjualan.*, pelanggan.nama AS nama_pelanggan, mobil.model AS model_mobil, users.username AS nama_sales')
                ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id')
                ->join('mobil', 'mobil.id = penjualan.mobil_id')
                ->join('users', 'users.id = penjualan.user_id', 'left')
                ->where('penjualan.created_at >=', $awal)
                ->where('penjualan.created_at <', $akhir)
                ->orderBy('penjualan.created_at', 'ASC')
                ->get()->getResultArray();

            $headers = ['A' => 'NO', 'B' => 'NO FAKTUR', 'C' => 'PELANGGAN', 'D' => 'MOBIL', 'E' => 'METODE',
                        'F' => 'HARGA', 'G' => 'UANG MUKA', 'H' => 'TENOR', 'I' => 'CICILAN', 'J' => 'TOTAL BAYAR',
                        'K' => 'SALES', 'L' => 'TANGGAL'];
            $kolomAkhir = 'L';
            foreach ($headers as $col => $label) {
                $sheet->setCellValue($col . '1', $label);
            }

            $row   = 2;
            $total = 0.0;
            foreach ($data as $i => $d) {
                $sheet->setCellValue('A' . $row, $i + 1);
                $teks($sheet, 'B' . $row, $d['no_faktur']);
                $teks($sheet, 'C' . $row, $d['nama_pelanggan']);
                $teks($sheet, 'D' . $row, $d['model_mobil']);
                $teks($sheet, 'E' . $row, strtoupper($d['metode']));
                $sheet->setCellValue('F' . $row, (float) $d['harga']);
                $sheet->setCellValue('G' . $row, (float) $d['uang_muka']);
                $teks($sheet, 'H' . $row, $d['tenor'] > 0 ? $d['tenor'] . ' bulan' : '-');
                $sheet->setCellValue('I' . $row, (float) $d['cicilan']);
                $sheet->setCellValue('J' . $row, (float) $d['total_bayar']);
                $teks($sheet, 'K' . $row, $d['nama_sales'] ?? '-');
                $teks($sheet, 'L' . $row, date('d-m-Y H:i', strtotime($d['created_at'])));
                $total += (float) $d['total_bayar'];
                $row++;
            }
            if ($data !== []) {
                $sheet->setCellValue('E' . $row, 'TOTAL PENJUALAN');
                $sheet->setCellValue('J' . $row, $total);
                $sheet->getStyle('E' . $row . ':J' . $row)->getFont()->setBold(true);
            }
            foreach (['F', 'G', 'I', 'J'] as $c) {
                $sheet->getStyle($c . '2:' . $c . $row)->getNumberFormat()->setFormatCode('#,##0');
            }
        } else {
            $data = $db->table('servis')
                ->select('servis.*, pelanggan.nama AS nama_pelanggan, mekanik.nama AS nama_mekanik')
                ->join('pelanggan', 'pelanggan.id = servis.pelanggan_id')
                ->join('mekanik', 'mekanik.id = servis.mekanik_id')
                ->where('servis.created_at >=', $awal)
                ->where('servis.created_at <', $akhir)
                ->orderBy('servis.created_at', 'ASC')
                ->get()->getResultArray();

            $daftar = [];
            $ids    = array_map('intval', array_column($data, 'id'));
            if ($ids !== []) {
                $rows = $db->table('detail_servis')
                    ->select('detail_servis.servis_id, detail_servis.jumlah, sparepart.nama_sparepart')
                    ->join('sparepart', 'sparepart.id = detail_servis.sparepart_id')
                    ->whereIn('detail_servis.servis_id', $ids)
                    ->orderBy('detail_servis.id', 'ASC')
                    ->get()->getResultArray();
                foreach ($rows as $r) {
                    $daftar[$r['servis_id']][] = $r['nama_sparepart'] . ' (' . $r['jumlah'] . 'x)';
                }
            }

            $headers = ['A' => 'NO', 'B' => 'KODE SERVIS', 'C' => 'PELANGGAN', 'D' => 'PLAT / MOBIL', 'E' => 'JENIS',
                        'F' => 'MEKANIK', 'G' => 'SPAREPART', 'H' => 'BIAYA JASA', 'I' => 'TOTAL BIAYA',
                        'J' => 'STATUS', 'K' => 'PEMBAYARAN', 'L' => 'TANGGAL'];
            $kolomAkhir = 'L';
            foreach ($headers as $col => $label) {
                $sheet->setCellValue($col . '1', $label);
            }

            $row   = 2;
            $total = 0.0;
            foreach ($data as $i => $d) {
                $sheet->setCellValue('A' . $row, $i + 1);
                $teks($sheet, 'B' . $row, $d['kode_servis']);
                $teks($sheet, 'C' . $row, $d['nama_pelanggan']);
                $teks($sheet, 'D' . $row, $d['plat_nomor'] . ' / ' . $d['model_mobil']);
                $teks($sheet, 'E' . $row, strtoupper($d['jenis']));
                $teks($sheet, 'F' . $row, $d['nama_mekanik']);
                $teks($sheet, 'G' . $row, isset($daftar[$d['id']]) ? implode(', ', $daftar[$d['id']]) : '-');
                $sheet->setCellValue('H' . $row, (float) $d['biaya_jasa']);
                $sheet->setCellValue('I' . $row, (float) $d['total_biaya']);
                $teks($sheet, 'J' . $row, strtoupper($d['status']));
                $teks($sheet, 'K' . $row, strtoupper($d['status_bayar']));
                $teks($sheet, 'L' . $row, date('d-m-Y H:i', strtotime($d['created_at'])));
                if ($d['status_bayar'] === 'lunas') {
                    $total += (float) $d['total_biaya'];
                }
                $row++;
            }
            if ($data !== []) {
                $sheet->setCellValue('G' . $row, 'TOTAL LUNAS');
                $sheet->setCellValue('I' . $row, $total);
                $sheet->getStyle('G' . $row . ':I' . $row)->getFont()->setBold(true);
            }
            foreach (['H', 'I'] as $c) {
                $sheet->getStyle($c . '2:' . $c . $row)->getNumberFormat()->setFormatCode('#,##0');
            }
        }

        foreach (range('A', $kolomAkhir) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A2');
        $sheet->getStyle('A1:' . $kolomAkhir . '1')->getFont()->setBold(true);

        $writer   = new Xlsx($spreadsheet);
        $filename = 'Laporan_' . ucfirst($jenis) . '_' . ucfirst($type) . '_' . date('Ymd_His') . '.xlsx';

        ob_start();
        $writer->save('php://output');
        $isi = (string) ob_get_clean();

        return $this->response->download($filename, $isi, true);
    }
}
