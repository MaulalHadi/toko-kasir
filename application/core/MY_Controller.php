<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller dasar untuk semua halaman yang memerlukan login.
 * Menjalankan pemeriksaan sesi dan RBAC (check_access) sebelum method controller dijalankan.
 */
class MY_Controller extends CI_Controller
{
    protected $role_id;
    protected $user_id;

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $this->user_id = (int) $this->session->userdata('user_id');
        $this->role_id = (int) $this->session->userdata('role_id');

        // Pastikan akun masih aktif (bisa dinonaktifkan Administrator saat sesi berjalan)
        $akun = $this->db->select('is_active')->get_where('users', ['id' => $this->user_id])->row();
        if (!$akun || (int) $akun->is_active !== 1) {
            $this->session->sess_destroy();
            redirect('auth');
        }

        // Middleware RBAC: segmen controller harus diizinkan untuk role ini
        $url = strtolower($this->router->class);
        if (!check_access($this->role_id, $url)) {
            $this->tolak_akses();
        }
    }

    protected function tolak_akses()
    {
        log_message('error', 'RBAC 403: user ' . $this->user_id . ' (role ' . $this->role_id . ') mengakses /' . $this->uri->uri_string());
        $this->output->set_status_header(403);
        $this->render('errors/403', ['title' => 'Akses Ditolak']);
        echo $this->output->get_output();
        exit;
    }

    /** Memuat layout: header + sidebar, isi halaman, footer. */
    protected function render($view, $data = [])
    {
        $this->load->model('M_menu');
        $data['menus'] = $this->M_menu->by_role($this->role_id);
        $data['current'] = strtolower($this->router->class);
        $data['title'] = isset($data['title']) ? $data['title'] : 'Sistem Kasir & Stok Toko';
        $this->load->view('templates/header', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer', $data);
    }

    /** True bila role ini boleh melihat seluruh data (punya akses menu laporan). */
    protected function lihat_semua()
    {
        return check_access($this->role_id, 'laporan');
    }
}
