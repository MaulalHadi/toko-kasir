<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Kasir extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_produk', 'M_transaksi']);
    }

    public function index()
    {
        $this->render('kasir/index', ['title' => 'Kasir', 'produk' => $this->M_produk->daftar()]);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post') { redirect('kasir'); }

        $mentah = json_decode((string) $this->input->post('items'), TRUE);
        $items = [];
        if (is_array($mentah)) {
            foreach ($mentah as $m) {
                $id  = isset($m['id']) ? filter_var($m['id'], FILTER_VALIDATE_INT) : FALSE;
                $qty = isset($m['qty']) ? filter_var($m['qty'], FILTER_VALIDATE_INT) : FALSE;
                if ($id === FALSE || $qty === FALSE || $id < 1 || $qty < 1 || $qty > 9999) { continue; }
                $items[$id] = (isset($items[$id]) ? $items[$id] : 0) + $qty;
            }
        }

        $bayar = filter_var($this->input->post('bayar'), FILTER_VALIDATE_INT);
        if ($bayar === FALSE || $bayar < 0 || $bayar > 1000000000) {
            $this->session->set_flashdata('error', 'Uang bayar tidak valid.');
            redirect('kasir');
        }

        $hasil = $this->M_transaksi->buat($this->user_id, $items, $bayar);
        if (!$hasil['ok']) {
            $this->session->set_flashdata('error', $hasil['msg']);
            redirect('kasir');
        }
        $this->session->set_flashdata('success', 'Transaksi berhasil disimpan.');
        redirect('transaksi/detail/' . $hasil['id']);
    }
}
