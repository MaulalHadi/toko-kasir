<?php defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model
{
    public function login_data($email)
    {
        return $this->db->select('u.*, r.nama_role')
            ->from('users u')->join('roles r', 'r.id = u.role_id')
            ->where('u.email', $email)->get()->row();
    }

    public function semua()
    {
        return $this->db->select('u.*, r.nama_role')
            ->from('users u')->join('roles r', 'r.id = u.role_id')
            ->order_by('u.nama')->get()->result();
    }

    public function cari($id)
    {
        return $this->db->get_where('users', ['id' => (int) $id])->row();
    }

    public function email_dipakai($email, $kecuali_id = 0)
    {
        return $this->db->where('email', $email)->where('id !=', (int) $kecuali_id)->count_all_results('users') > 0;
    }
}
