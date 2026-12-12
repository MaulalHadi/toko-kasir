<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_produk', 'M_crud']);
        $this->load->library('form_validation');
    }

    public function index()
    {
        $q = trim((string) $this->input->get('q', TRUE));
        $kat = (int) $this->input->get('kategori');
        $this->render('produk/index', [
            'title'    => 'Produk',
            'rows'     => $this->M_produk->daftar($q, $kat),
            'kategori' => $this->M_crud->semua('kategori', 'nama_kategori'),
            'q' => $q, 'kat' => $kat,
        ]);
    }

    private function aturan($id = 0)
    {
        $this->form_validation->set_rules('kode', 'Kode produk', 'trim|required|alpha_dash|max_length[20]|callback__kode_unik[' . (int) $id . ']');
        $this->form_validation->set_rules('nama_produk', 'Nama produk', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|integer|callback__kategori_ada');
        $this->form_validation->set_rules('harga_beli', 'Harga beli', 'required|is_natural|less_than[100000000]');
        $this->form_validation->set_rules('harga_jual', 'Harga jual', 'required|is_natural_no_zero|less_than[100000000]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|is_natural|less_than[1000000]');
        $this->form_validation->set_rules('stok_minimum', 'Stok minimum', 'required|is_natural|less_than[1000000]');
    }

    public function _kode_unik($kode, $id)
    {
        if ($this->M_produk->kode_dipakai($kode, (int) $id)) {
            $this->form_validation->set_message('_kode_unik', 'Kode produk sudah dipakai.');
            return FALSE;
        }
        return TRUE;
    }

    public function _kategori_ada($id)
    {
        if (!$this->M_crud->cari('kategori', $id)) {
            $this->form_validation->set_message('_kategori_ada', 'Kategori tidak valid.');
            return FALSE;
        }
        return TRUE;
    }

    private function dari_post()
    {
        return [
            'kode'         => strtoupper($this->input->post('kode', TRUE)),
            'nama_produk'  => $this->input->post('nama_produk', TRUE),
            'kategori_id'  => (int) $this->input->post('kategori_id'),
            'harga_beli'   => (int) $this->input->post('harga_beli'),
            'harga_jual'   => (int) $this->input->post('harga_jual'),
            'stok'         => (int) $this->input->post('stok'),
            'stok_minimum' => (int) $this->input->post('stok_minimum'),
        ];
    }

    public function tambah()
    {
        $this->aturan();
        if ($this->form_validation->run()) {
            $this->M_crud->tambah('produk', $this->dari_post());
            $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
            redirect('produk');
        }
        $this->render('produk/form', ['title' => 'Tambah Produk', 'row' => NULL, 'kategori' => $this->M_crud->semua('kategori', 'nama_kategori')]);
    }

    public function ubah($id = 0)
    {
        $row = $this->M_produk->cari($id);
        if (!$row) { show_404(); }
        $this->aturan($id);
        if ($this->form_validation->run()) {
            $this->M_crud->ubah('produk', $id, $this->dari_post());
            $this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
            redirect('produk');
        }
        $this->render('produk/form', ['title' => 'Ubah Produk', 'row' => $row, 'kategori' => $this->M_crud->semua('kategori', 'nama_kategori')]);
    }

    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') { show_404(); }
        if ($this->M_produk->dipakai_transaksi($id)) {
            $this->session->set_flashdata('error', 'Produk sudah punya riwayat transaksi atau stok masuk, tidak bisa dihapus.');
        } else {
            $this->M_crud->hapus('produk', $id);
            $this->session->set_flashdata('success', 'Produk dihapus.');
        }
        redirect('produk');
    }
}
