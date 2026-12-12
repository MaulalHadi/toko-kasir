<?php defined('BASEPATH') OR exit('No direct script access allowed');

/** Model generik untuk tabel master sederhana (kategori, supplier, roles). */
class M_crud extends CI_Model
{
    public function semua($tabel, $urut = 'id')
    {
        return $this->db->order_by($urut)->get($tabel)->result();
    }

    public function cari($tabel, $id)
    {
        return $this->db->get_where($tabel, ['id' => (int) $id])->row();
    }

    public function tambah($tabel, array $data)
    {
        $this->db->insert($tabel, $data);
        return $this->db->insert_id();
    }

    public function ubah($tabel, $id, array $data)
    {
        return $this->db->update($tabel, $data, ['id' => (int) $id]);
    }

    public function hapus($tabel, $id)
    {
        return $this->db->delete($tabel, ['id' => (int) $id]);
    }

    public function hitung($tabel, array $where)
    {
        return $this->db->where($where)->count_all_results($tabel);
    }
}
