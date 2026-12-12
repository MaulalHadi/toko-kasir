<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_user', 'M_crud']);
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->render('profile/index', ['title' => 'Profil Saya', 'user' => $this->M_user->cari($this->user_id)]);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post') { redirect('profile'); }
        $this->form_validation->set_rules('nama', 'Nama lengkap', 'trim|required|max_length[100]');
        if ($this->form_validation->run()) {
            $nama = $this->input->post('nama', TRUE);
            $this->M_crud->ubah('users', $this->user_id, ['nama' => $nama]);
            $this->session->set_userdata('nama', $nama);
            $this->session->set_flashdata('success', 'Profil diperbarui.');
        } else {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
        }
        redirect('profile');
    }

    public function password()
    {
        if ($this->input->method() !== 'post') { redirect('profile'); }
        $this->form_validation->set_rules('lama', 'Kata sandi lama', 'required');
        $this->form_validation->set_rules('baru', 'Kata sandi baru', 'required|min_length[8]|max_length[72]');
        $this->form_validation->set_rules('konfirmasi', 'Konfirmasi', 'required|matches[baru]');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
            redirect('profile');
        }
        $user = $this->M_user->cari($this->user_id);
        if (!password_verify($this->input->post('lama'), $user->password)) {
            $this->session->set_flashdata('error', 'Kata sandi lama salah.');
            redirect('profile');
        }
        $this->M_crud->ubah('users', $this->user_id, ['password' => password_hash($this->input->post('baru'), PASSWORD_BCRYPT)]);
        $this->session->set_flashdata('success', 'Kata sandi berhasil diganti.');
        redirect('profile');
    }
}
