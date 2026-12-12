<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Stok_masuk extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_stok_masuk', 'M_produk', 'M_crud']);
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->render('stok_masuk/index', ['title' => 'Stok Masuk', 'rows' => $this->M_stok_masuk->daftar()]);
    }

    public function tambah()
    {
        $this->form_validation->set_rules('produk_id', 'Produk', 'required|integer|callback__produk_ada');
        $this->form_validation->set_rules('supplier_id', 'Supplier', 'required|integer|callback__supplier_ada');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|is_natural_no_zero|less_than[100000]');
        $this->form_validation->set_rules('harga_beli', 'Harga beli', 'required|is_natural|less_than[100000000]');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required|callback__tanggal_valid');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[200]');

        if ($this->form_validation->run()) {
            $ok = $this->M_stok_masuk->simpan([
                'produk_id'   => (int) $this->input->post('produk_id'),
                'supplier_id' => (int) $this->input->post('supplier_id'),
                'user_id'     => $this->user_id,
                'jumlah'      => (int) $this->input->post('jumlah'),
                'harga_beli'  => (int) $this->input->post('harga_beli'),
                'tanggal'     => $this->input->post('tanggal'),
                'keterangan'  => $this->input->post('keterangan', TRUE),
            ]);
            $this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Stok masuk dicatat dan stok produk bertambah.' : 'Stok masuk gagal disimpan.');
            redirect('stok_masuk');
        }
        $this->render('stok_masuk/form', [
            'title'    => 'Catat Stok Masuk',
            'produk'   => $this->M_produk->daftar(),
            'supplier' => $this->M_crud->semua('supplier', 'nama_supplier'),
        ]);
    }

    public function _produk_ada($id)
    {
        if (!$this->M_produk->cari($id)) { $this->form_validation->set_message('_produk_ada', 'Produk tidak valid.'); return FALSE; }
        return TRUE;
    }

    public function _supplier_ada($id)
    {
        if (!$this->M_crud->cari('supplier', $id)) { $this->form_validation->set_message('_supplier_ada', 'Supplier tidak valid.'); return FALSE; }
        return TRUE;
    }

    public function _tanggal_valid($t)
    {
        $d = DateTime::createFromFormat('Y-m-d', $t);
        if (!$d || $d->format('Y-m-d') !== $t) { $this->form_validation->set_message('_tanggal_valid', 'Format tanggal tidak valid.'); return FALSE; }
        return TRUE;
    }
}
