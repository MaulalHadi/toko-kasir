<?php defined('BASEPATH') OR exit('No direct script access allowed');

class M_produk extends CI_Model
{
    public function daftar($q = '', $kategori_id = 0, $hanya_aktif_stok = FALSE)
    {
        $this->db->select('p.*, k.nama_kategori')
            ->from('produk p')->join('kategori k', 'k.id = p.kategori_id');
        if ($q !== '') {
            $this->db->group_start()->like('p.nama_produk', $q)->or_like('p.kode', $q)->group_end();
        }
        if ($kategori_id) { $this->db->where('p.kategori_id', (int) $kategori_id); }
        if ($hanya_aktif_stok) { $this->db->where('p.stok >', 0); }
        return $this->db->order_by('p.nama_produk')->get()->result();
    }

    public function cari($id)
    {
        return $this->db->get_where('produk', ['id' => (int) $id])->row();
    }

    public function kode_dipakai($kode, $kecuali_id = 0)
    {
        return $this->db->where('kode', $kode)->where('id !=', (int) $kecuali_id)->count_all_results('produk') > 0;
    }

    public function dipakai_transaksi($id)
    {
        return ($this->db->where('produk_id', (int) $id)->count_all_results('transaksi_detail')
              + $this->db->where('produk_id', (int) $id)->count_all_results('stok_masuk')) > 0;
    }

    public function menipis($limit = 0)
    {
        $this->db->select('p.*, k.nama_kategori')->from('produk p')->join('kategori k', 'k.id = p.kategori_id')
            ->where('p.stok <= p.stok_minimum', NULL, FALSE)->order_by('p.stok');
        if ($limit) { $this->db->limit($limit); }
        return $this->db->get()->result();
    }

    public static function status($p)
    {
        if ((int) $p->stok <= 0) { return ['Habis', 'danger']; }
        if ((int) $p->stok <= (int) $p->stok_minimum) { return ['Stok menipis', 'warning']; }
        return ['Tersedia', 'success'];
    }
}
