<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_transaksi');
    }

    private function tanggal($nama, $default)
    {
        $t = (string) $this->input->get($nama);
        $d = DateTime::createFromFormat('Y-m-d', $t);
        return ($d && $d->format('Y-m-d') === $t) ? $t : $default;
    }

    public function index()
    {
        $dari = $this->tanggal('dari', date('Y-m-01'));
        $sampai = $this->tanggal('sampai', date('Y-m-d'));
        $rows = $this->M_transaksi->daftar($dari, $sampai);
        $omzet = 0;
        foreach ($rows as $r) { $omzet += (int) $r->total; }
        $this->render('laporan/penjualan', [
            'title' => 'Laporan Penjualan',
            'rows' => $rows, 'rekap' => $this->M_transaksi->rekap_produk($dari, $sampai),
            'omzet' => $omzet, 'dari' => $dari, 'sampai' => $sampai,
        ]);
    }
}
