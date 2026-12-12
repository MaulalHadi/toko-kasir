<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Roles extends MY_Controller
{
    const ROLE_ADMIN = 1; // role Administrator dikunci agar tidak terjadi lockout

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_crud', 'M_menu']);
        $this->load->library('form_validation');
    }

    public function index()
    {
        $rows = $this->db->select('r.*, (SELECT COUNT(*) FROM users u WHERE u.role_id = r.id) AS jml_user, (SELECT COUNT(*) FROM role_access_menu a WHERE a.role_id = r.id) AS jml_menu', FALSE)
            ->order_by('r.id')->get('roles r')->result();
        $this->render('roles/index', ['title' => 'Manajemen Role', 'rows' => $rows]);
    }

    private function aturan($id = 0)
    {
        $this->form_validation->set_rules('nama_role', 'Nama role', 'trim|required|max_length[50]|callback__role_unik[' . (int) $id . ']');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');
    }

    public function _role_unik($nama, $id)
    {
        $ada = $this->db->where('nama_role', $nama)->where('id !=', (int) $id)->count_all_results('roles') > 0;
        if ($ada) { $this->form_validation->set_message('_role_unik', 'Nama role sudah dipakai.'); }
        return !$ada;
    }

    public function tambah()
    {
        $this->aturan();
        if ($this->form_validation->run()) {
            $id = $this->M_crud->tambah('roles', [
                'nama_role' => $this->input->post('nama_role', TRUE),
                'deskripsi' => $this->input->post('deskripsi', TRUE),
            ]);
            $dashboard = $this->db->get_where('menus', ['url' => 'dashboard'])->row();
            if ($dashboard) { $this->M_menu->simpan_akses($id, [$dashboard->id]); }
            $this->session->set_flashdata('success', 'Role ditambahkan. Atur hak akses menunya di halaman berikutnya.');
            redirect('roles/akses/' . $id);
        }
        $this->render('roles/form', ['title' => 'Tambah Role', 'row' => NULL]);
    }

    public function ubah($id = 0)
    {
        $row = $this->M_crud->cari('roles', $id);
        if (!$row) { show_404(); }
        $this->aturan($id);
        if ($this->form_validation->run()) {
            $this->M_crud->ubah('roles', $id, [
                'nama_role' => $this->input->post('nama_role', TRUE),
                'deskripsi' => $this->input->post('deskripsi', TRUE),
            ]);
            $this->session->set_flashdata('success', 'Role berhasil diperbarui.');
            redirect('roles');
        }
        $this->render('roles/form', ['title' => 'Ubah Role', 'row' => $row]);
    }

    /** Matriks hak akses menu per role (mengubah sidebar secara dinamis). */
    public function akses($id = 0)
    {
        $role = $this->M_crud->cari('roles', $id);
        if (!$role) { show_404(); }
        $terkunci = (int) $role->id === self::ROLE_ADMIN;

        if ($this->input->method() === 'post') {
            if ($terkunci) {
                $this->session->set_flashdata('error', 'Hak akses Administrator tidak dapat diubah.');
                redirect('roles');
            }
            $menu_ids = (array) $this->input->post('menu_id');
            $dashboard = $this->db->get_where('menus', ['url' => 'dashboard'])->row();
            if ($dashboard) { $menu_ids[] = $dashboard->id; } // semua role wajib punya Dashboard
            $this->M_menu->simpan_akses($id, $menu_ids);
            $this->session->set_flashdata('success', 'Hak akses role ' . $role->nama_role . ' diperbarui.');
            redirect('roles');
        }

        $this->render('roles/akses', [
            'title' => 'Hak Akses Role', 'role' => $role, 'terkunci' => $terkunci,
            'semua_menu' => $this->M_menu->all(), 'diizinkan' => $this->M_menu->ids_by_role($id),
        ]);
    }

    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') { show_404(); }
        $role = $this->M_crud->cari('roles', $id);
        if (!$role) { show_404(); }
        if ((int) $role->id === self::ROLE_ADMIN) {
            $this->session->set_flashdata('error', 'Role Administrator tidak dapat dihapus.');
        } elseif ($this->M_crud->hitung('users', ['role_id' => (int) $id]) > 0) {
            $this->session->set_flashdata('error', 'Role masih dipakai oleh user, tidak bisa dihapus.');
        } else {
            $this->db->delete('role_access_menu', ['role_id' => (int) $id]);
            $this->M_crud->hapus('roles', $id);
            $this->session->set_flashdata('success', 'Role dihapus.');
        }
        redirect('roles');
    }
}
