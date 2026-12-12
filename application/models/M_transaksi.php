<?php defined('BASEPATH') OR exit('No direct script access allowed');

class M_transaksi extends CI_Model
{
    /**
     * Membuat transaksi penjualan. Harga selalu diambil dari database (bukan dari browser),
     * stok dikunci (FOR UPDATE) lalu dikurangi dalam satu transaksi database.
     * $items = [produk_id => jumlah]
     * @return array ['ok'=>bool, 'id'=>int, 'msg'=>string]
     */
    public function buat($kasir_id, array $items, $bayar)
    {
        if (!$items) { return ['ok' => FALSE, 'msg' => 'Keranjang masih kosong.']; }

        $this->db->trans_begin();
        $total = 0;
        $baris = [];
        ksort($items);
        foreach ($items as $pid => $qty) {
            $p = $this->db->query('SELECT id, nama_produk, harga_jual, stok FROM produk WHERE id = ? FOR UPDATE', [(int) $pid])->row();
            if (!$p) { $this->db->trans_rollback(); return ['ok' => FALSE, 'msg' => 'Produk tidak ditemukan.']; }
            if ((int) $p->stok < $qty) {
                $this->db->trans_rollback();
                return ['ok' => FALSE, 'msg' => 'Stok ' . $p->nama_produk . ' tidak cukup (sisa ' . (int) $p->stok . ').'];
            }
            $sub = (int) $p->harga_jual * $qty;
            $total += $sub;
            $baris[] = ['produk_id' => (int) $p->id, 'jumlah' => $qty, 'harga' => (int) $p->harga_jual, 'subtotal' => $sub];
        }

        if ($bayar < $total) {
            $this->db->trans_rollback();
            return ['ok' => FALSE, 'msg' => 'Uang bayar kurang dari total belanja.'];
        }

        $this->db->insert('transaksi', [
            'no_transaksi' => 'TMP' . bin2hex(random_bytes(6)),
            'user_id'      => (int) $kasir_id,
            'total'        => $total,
            'bayar'        => (int) $bayar,
            'kembalian'    => (int) $bayar - $total,
            'tanggal'      => date('Y-m-d H:i:s'),
        ]);
        $id = $this->db->insert_id();
        $this->db->update('transaksi', ['no_transaksi' => 'TRX-' . date('Ymd') . '-' . str_pad($id, 5, '0', STR_PAD_LEFT)], ['id' => $id]);

        foreach ($baris as $b) {
            $b['transaksi_id'] = $id;
            $this->db->insert('transaksi_detail', $b);
            $this->db->query('UPDATE produk SET stok = stok - ? WHERE id = ?', [$b['jumlah'], $b['produk_id']]);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['ok' => FALSE, 'msg' => 'Transaksi gagal disimpan. Silakan coba lagi.'];
        }
        $this->db->trans_commit();
        return ['ok' => TRUE, 'id' => $id];
    }

    public function daftar($dari, $sampai, $user_id = NULL, $limit = 0)
    {
        $this->db->select('t.*, u.nama AS kasir, (SELECT SUM(d.jumlah) FROM transaksi_detail d WHERE d.transaksi_id = t.id) AS jml_item', FALSE)
            ->from('transaksi t')->join('users u', 'u.id = t.user_id')
            ->where('t.tanggal >=', $dari . ' 00:00:00')->where('t.tanggal <=', $sampai . ' 23:59:59');
        if ($user_id) { $this->db->where('t.user_id', (int) $user_id); }
        $this->db->order_by('t.tanggal', 'DESC')->order_by('t.id', 'DESC');
        if ($limit) { $this->db->limit($limit); }
        return $this->db->get()->result();
    }

    public function cari($id)
    {
        return $this->db->select('t.*, u.nama AS kasir')->from('transaksi t')
            ->join('users u', 'u.id = t.user_id')->where('t.id', (int) $id)->get()->row();
    }

    public function item($id)
    {
        return $this->db->select('d.*, p.nama_produk, p.kode')->from('transaksi_detail d')
            ->join('produk p', 'p.id = d.produk_id')->where('d.transaksi_id', (int) $id)->get()->result();
    }

    public function ringkasan_hari_ini($user_id = NULL)
    {
        $this->db->select('COUNT(*) AS jml, COALESCE(SUM(total),0) AS omzet', FALSE)
            ->where('tanggal >=', date('Y-m-d') . ' 00:00:00');
        if ($user_id) { $this->db->where('user_id', (int) $user_id); }
        return $this->db->get('transaksi')->row();
    }

    /** Total penjualan per hari untuk $hari hari terakhir (termasuk hari tanpa transaksi). */
    public function penjualan_harian($hari = 7, $user_id = NULL)
    {
        $awal = date('Y-m-d', strtotime('-' . ($hari - 1) . ' days'));
        $this->db->select('DATE(tanggal) AS hari, SUM(total) AS omzet', FALSE)
            ->where('tanggal >=', $awal . ' 00:00:00');
        if ($user_id) { $this->db->where('user_id', (int) $user_id); }
        $baris = $this->db->group_by('DATE(tanggal)', FALSE)->get('transaksi')->result();
        $peta = [];
        foreach ($baris as $b) { $peta[$b->hari] = (int) $b->omzet; }
        $hasil = [];
        for ($i = $hari - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime('-' . $i . ' days'));
            $hasil[] = ['hari' => $d, 'omzet' => isset($peta[$d]) ? $peta[$d] : 0];
        }
        return $hasil;
    }

    public function rekap_produk($dari, $sampai)
    {
        return $this->db->select('p.kode, p.nama_produk, SUM(d.jumlah) AS terjual, SUM(d.subtotal) AS omzet', FALSE)
            ->from('transaksi_detail d')->join('transaksi t', 't.id = d.transaksi_id')->join('produk p', 'p.id = d.produk_id')
            ->where('t.tanggal >=', $dari . ' 00:00:00')->where('t.tanggal <=', $sampai . ' 23:59:59')
            ->group_by('p.id')->order_by('terjual', 'DESC')->get()->result();
    }
}
