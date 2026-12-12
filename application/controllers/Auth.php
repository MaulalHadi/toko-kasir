<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('M_user');
    }

    public function index()
    {
        if ($this->session->userdata('user_id')) { redirect('dashboard'); }
        $this->load->view('auth/login');
    }

    public function login()
    {
        if ($this->input->method() !== 'post') { redirect('auth'); }

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Kata sandi', 'required');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', 'Isi email dan kata sandi dengan benar.');
            redirect('auth');
        }

        $user = $this->M_user->login_data($this->input->post('email', TRUE));
        $cocok = $user && password_verify($this->input->post('password'), $user->password);
        if (!$cocok) {
            $this->session->set_flashdata('error', 'Email atau kata sandi salah.');
            redirect('auth');
        }
        if ((int) $user->is_active !== 1) {
            $this->session->set_flashdata('error', 'Akun Anda dinonaktifkan. Hubungi Administrator.');
            redirect('auth');
        }

        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata([
            'user_id'   => (int) $user->id,
            'role_id'   => (int) $user->role_id,
            'role_name' => $user->nama_role,
            'nama'      => $user->nama,
            'email'     => $user->email,
        ]);
        redirect('dashboard');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
