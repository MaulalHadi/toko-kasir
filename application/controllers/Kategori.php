<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_crud');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Kategori';
        $data['rows'] = $this->db->select('k.*, (SELECT COUNT(*) FROM produk p WHERE p.kategori_id = k.id) AS jml_produk', FALSE)
            ->order_by('k.nama_kategori')->get('kategori k')->result();
        $this->render('kategori/index', $data);
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama_kategori', 'Nama kategori', 'trim|required|max_length[80]|is_unique[kategori.nama_kategori]');
        if ($this->form_validation->run()) {
            $this->M_crud->tambah('kategori', ['nama_kategori' => $this->input->post('nama_kategori', TRUE)]);
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
            redirect('kategori');
        }
        $this->render('kategori/form', ['title' => 'Tambah Kategori', 'row' => NULL]);
    }

    public function ubah($id = 0)
    {
        $row = $this->M_crud->cari('kategori', $id);
        if (!$row) { show_404(); }
        $this->form_validation->set_rules('nama_kategori', 'Nama kategori', 'trim|required|max_length[80]|callback__unik_kategori[' . (int) $id . ']');
        if ($this->form_validation->run()) {
            $this->M_crud->ubah('kategori', $id, ['nama_kategori' => $this->input->post('nama_kategori', TRUE)]);
            $this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
            redirect('kategori');
        }
        $this->render('kategori/form', ['title' => 'Ubah Kategori', 'row' => $row]);
    }

    public function _unik_kategori($nama, $id)
    {
        $ada = $this->db->where('nama_kategori', $nama)->where('id !=', (int) $id)->count_all_results('kategori') > 0;
        if ($ada) { $this->form_validation->set_message('_unik_kategori', 'Nama kategori sudah dipakai.'); }
        return !$ada;
    }

    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') { show_404(); }
        if ($this->M_crud->hitung('produk', ['kategori_id' => (int) $id]) > 0) {
            $this->session->set_flashdata('error', 'Kategori masih dipakai oleh produk, tidak bisa dihapus.');
        } else {
            $this->M_crud->hapus('kategori', $id);
            $this->session->set_flashdata('success', 'Kategori dihapus.');
        }
        redirect('kategori');
    }
}
