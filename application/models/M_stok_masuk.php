<?php defined('BASEPATH') OR exit('No direct script access allowed');

class M_stok_masuk extends CI_Model
{
    public function daftar()
    {
        return $this->db->select('s.*, p.nama_produk, p.kode, sp.nama_supplier, u.nama AS petugas')
            ->from('stok_masuk s')
            ->join('produk p', 'p.id = s.produk_id')
            ->join('supplier sp', 'sp.id = s.supplier_id')
            ->join('users u', 'u.id = s.user_id')
            ->order_by('s.tanggal', 'DESC')->order_by('s.id', 'DESC')->limit(200)->get()->result();
    }

    /** Simpan stok masuk dan tambah stok produk dalam satu transaksi database. */
    public function simpan(array $data)
    {
        $this->db->trans_begin();
        $this->db->insert('stok_masuk', $data);
        $this->db->query('UPDATE produk SET stok = stok + ?, harga_beli = ? WHERE id = ?',
            [(int) $data['jumlah'], (int) $data['harga_beli'], (int) $data['produk_id']]);
        if ($this->db->trans_status() === FALSE) { $this->db->trans_rollback(); return FALSE; }
        $this->db->trans_commit();
        return TRUE;
    }
}
