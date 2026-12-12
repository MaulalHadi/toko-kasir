<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_crud');
        $this->load->library('form_validation');
    }

    private function aturan()
    {
        $this->form_validation->set_rules('nama_supplier', 'Nama supplier', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('telepon', 'Telepon', 'trim|max_length[20]|regex_match[/^[0-9+\- ]*$/]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|max_length[255]');
    }

    private function dari_post()
    {
        return [
            'nama_supplier' => $this->input->post('nama_supplier', TRUE),
            'telepon'       => $this->input->post('telepon', TRUE),
            'alamat'        => $this->input->post('alamat', TRUE),
        ];
    }

    public function index()
    {
        $this->render('supplier/index', ['title' => 'Supplier', 'rows' => $this->M_crud->semua('supplier', 'nama_supplier')]);
    }

    public function tambah()
    {
        $this->aturan();
        if ($this->form_validation->run()) {
            $this->M_crud->tambah('supplier', $this->dari_post());
            $this->session->set_flashdata('success', 'Supplier berhasil ditambahkan.');
            redirect('supplier');
        }
        $this->render('supplier/form', ['title' => 'Tambah Supplier', 'row' => NULL]);
    }

    public function ubah($id = 0)
    {
        $row = $this->M_crud->cari('supplier', $id);
        if (!$row) { show_404(); }
        $this->aturan();
        if ($this->form_validation->run()) {
            $this->M_crud->ubah('supplier', $id, $this->dari_post());
            $this->session->set_flashdata('success', 'Supplier berhasil diperbarui.');
            redirect('supplier');
        }
        $this->render('supplier/form', ['title' => 'Ubah Supplier', 'row' => $row]);
    }

    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') { show_404(); }
        if ($this->M_crud->hitung('stok_masuk', ['supplier_id' => (int) $id]) > 0) {
            $this->session->set_flashdata('error', 'Supplier sudah punya riwayat stok masuk, tidak bisa dihapus.');
        } else {
            $this->M_crud->hapus('supplier', $id);
            $this->session->set_flashdata('success', 'Supplier dihapus.');
        }
        redirect('supplier');
    }
}
