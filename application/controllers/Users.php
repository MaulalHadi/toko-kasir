<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_user', 'M_crud']);
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->render('users/index', ['title' => 'Manajemen User', 'rows' => $this->M_user->semua()]);
    }

    private function aturan($id = 0)
    {
        $this->form_validation->set_rules('nama', 'Nama lengkap', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[100]|callback__email_unik[' . (int) $id . ']');
        $this->form_validation->set_rules('role_id', 'Role', 'required|integer|callback__role_ada');
        $this->form_validation->set_rules('password', 'Kata sandi', ($id ? 'min_length[8]' : 'required|min_length[8]') . '|max_length[72]');
    }

    public function _email_unik($email, $id)
    {
        if ($this->M_user->email_dipakai($email, (int) $id)) {
            $this->form_validation->set_message('_email_unik', 'Email sudah terdaftar.');
            return FALSE;
        }
        return TRUE;
    }

    public function _role_ada($id)
    {
        if (!$this->M_crud->cari('roles', $id)) { $this->form_validation->set_message('_role_ada', 'Role tidak valid.'); return FALSE; }
        return TRUE;
    }

    public function tambah()
    {
        $this->aturan();
        if ($this->form_validation->run()) {
            $this->M_crud->tambah('users', [
                'nama'      => $this->input->post('nama', TRUE),
                'email'     => $this->input->post('email', TRUE),
                'role_id'   => (int) $this->input->post('role_id'),
                'password'  => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'is_active' => $this->input->post('is_active') ? 1 : 0,
            ]);
            $this->session->set_flashdata('success', 'User berhasil ditambahkan.');
            redirect('users');
        }
        $this->render('users/form', ['title' => 'Tambah User', 'row' => NULL, 'roles' => $this->M_crud->semua('roles', 'nama_role')]);
    }

    public function ubah($id = 0)
    {
        $row = $this->M_user->cari($id);
        if (!$row) { show_404(); }
        $diri_sendiri = (int) $row->id === $this->user_id;
        $this->aturan($id);
        if ($this->form_validation->run()) {
            $data = [
                'nama'    => $this->input->post('nama', TRUE),
                'email'   => $this->input->post('email', TRUE),
                'role_id' => $diri_sendiri ? (int) $row->role_id : (int) $this->input->post('role_id'),
                'is_active' => $diri_sendiri ? 1 : ($this->input->post('is_active') ? 1 : 0),
            ];
            if ($this->input->post('password') !== '') {
                $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            }
            $this->M_crud->ubah('users', $id, $data);
            $this->session->set_flashdata('success', 'User berhasil diperbarui.');
            redirect('users');
        }
        $this->render('users/form', ['title' => 'Ubah User', 'row' => $row, 'diri_sendiri' => $diri_sendiri, 'roles' => $this->M_crud->semua('roles', 'nama_role')]);
    }

    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') { show_404(); }
        if ((int) $id === $this->user_id) {
            $this->session->set_flashdata('error', 'Anda tidak dapat menghapus akun sendiri.');
        } elseif ($this->M_crud->hitung('transaksi', ['user_id' => (int) $id]) + $this->M_crud->hitung('stok_masuk', ['user_id' => (int) $id]) > 0) {
            $this->session->set_flashdata('error', 'User punya riwayat transaksi/stok masuk. Nonaktifkan saja akunnya.');
        } else {
            $this->M_crud->hapus('users', $id);
            $this->session->set_flashdata('success', 'User dihapus.');
        }
        redirect('users');
    }
}
