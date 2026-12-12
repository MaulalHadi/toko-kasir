<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_transaksi', 'M_produk']);
    }

    public function index()
    {
        $uid = $this->lihat_semua() ? NULL : $this->user_id;
        $data['title'] = 'Dashboard';
        $data['hari_ini'] = $this->M_transaksi->ringkasan_hari_ini($uid);
        $data['harian'] = $this->M_transaksi->penjualan_harian(7, $uid);
        $data['menipis'] = $this->M_produk->menipis(8);
        $data['jml_menipis'] = count($this->M_produk->menipis());
        $data['semua_data'] = $uid === NULL;
        $jam = (int) date('G');
        $data['sapaan'] = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
        $data['terakhir'] = $this->M_transaksi->daftar(date('Y-m-d', strtotime('-30 days')), date('Y-m-d'), $uid, 5);
        $this->render('dashboard/index', $data);
    }
}
