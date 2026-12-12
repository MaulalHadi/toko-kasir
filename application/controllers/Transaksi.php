<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends MY_Controller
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
        $dari = $this->tanggal('dari', date('Y-m-d', strtotime('-6 days')));
        $sampai = $this->tanggal('sampai', date('Y-m-d'));
        $uid = $this->lihat_semua() ? NULL : $this->user_id;
        $this->render('transaksi/index', [
            'title' => 'Riwayat Transaksi',
            'rows' => $this->M_transaksi->daftar($dari, $sampai, $uid, 500),
            'dari' => $dari, 'sampai' => $sampai,
            'semua_data' => $uid === NULL,
        ]);
    }

    public function detail($id = 0)
    {
        $trx = $this->M_transaksi->cari($id);
        // Kasir hanya boleh melihat transaksinya sendiri
        if (!$trx || (!$this->lihat_semua() && (int) $trx->user_id !== $this->user_id)) { show_404(); }
        $this->render('transaksi/detail', ['title' => 'Detail Transaksi', 'trx' => $trx, 'items' => $this->M_transaksi->item($id)]);
    }
}
