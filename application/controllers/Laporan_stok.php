<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_stok extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_produk');
    }

    public function index()
    {
        $hanya = $this->input->get('menipis') === '1';
        $rows = $hanya ? $this->M_produk->menipis() : $this->M_produk->daftar();
        $nilai = 0;
        foreach ($rows as $r) { $nilai += (int) $r->stok * (int) $r->harga_beli; }
        $this->render('laporan/stok', ['title' => 'Laporan Stok', 'rows' => $rows, 'hanya' => $hanya, 'nilai' => $nilai]);
    }
}
