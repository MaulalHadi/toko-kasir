<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Cek apakah sebuah role berhak mengakses menu/controller tertentu.
 * $url = segmen URL controller (kolom menus.url), mis. 'produk'.
 */
if (!function_exists('check_access')) {
    function check_access($role_id, $url)
    {
        $CI =& get_instance();
        $q = $CI->db->select('ram.id')
            ->from('role_access_menu ram')
            ->join('menus m', 'm.id = ram.menu_id')
            ->where('ram.role_id', (int) $role_id)
            ->where('m.url', $url)
            ->limit(1)->get();
        return $q->num_rows() > 0;
    }
}

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}

if (!function_exists('tgl')) {
    function tgl($datetime, $format = 'd/m/Y H:i')
    {
        return $datetime ? date($format, strtotime($datetime)) : '-';
    }
}

if (!function_exists('e')) {
    function e($teks)
    {
        return html_escape((string) $teks);
    }
}

/** Data identitas usaha (tabel pengaturan). Aman dipakai walau tabel belum ada. */
if (!function_exists('toko')) {
    function toko()
    {
        static $t = NULL;
        if ($t !== NULL) { return $t; }
        $CI =& get_instance();
        $q = $CI->db->get_where('pengaturan', ['id' => 1]);
        $r = ($q && $q->num_rows()) ? $q->row() : NULL;
        $t = (object) [
            'nama_usaha' => ($r && trim($r->nama_usaha) !== '') ? $r->nama_usaha : 'Toko Saya',
            'tagline'    => $r ? (string) $r->tagline : '',
            'alamat'     => $r ? (string) $r->alamat : '',
            'telepon'    => $r ? (string) $r->telepon : '',
        ];
        return $t;
    }
}

if (!function_exists('inisial_toko')) {
    function inisial_toko()
    {
        $n = trim(toko()->nama_usaha);
        if ($n === '') { return 'T'; }
        $huruf = function_exists('mb_substr') ? mb_substr($n, 0, 1, 'UTF-8') : substr($n, 0, 1);
        return function_exists('mb_strtoupper') ? mb_strtoupper($huruf, 'UTF-8') : strtoupper($huruf);
    }
}

if (!function_exists('tanggal_id')) {
    function tanggal_id($ts = NULL)
    {
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $ts = $ts ?: time();
        return $hari[(int) date('w', $ts)] . ', ' . date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}

/** Ikon SVG inline (gaya garis). Nama mengikuti kolom menus.icon. */
if (!function_exists('ikon')) {
    function ikon($nama, $ukuran = 18, $kelas = '')
    {
        static $peta = [
            'ni-tv-2' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
            'ni-key-25' => '<path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>',
            'ni-single-02' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            'ni-tag' => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
            'ni-box-2' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
            'ni-delivery-fast' => '<rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
            'ni-archive-2' => '<polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/>',
            'ni-shop' => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>',
            'ni-collection' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
            'ni-chart-bar-32' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
            'ni-bullet-list-67' => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
            'ni-circle-08' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="10" r="3"/><path d="M7 20.66V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.66"/>',
            'ni-settings-gear-65' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
            'ni-money-coins' => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
            'ni-button-power' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        ];
        $isi = isset($peta[$nama]) ? $peta[$nama] : $peta['ni-tv-2'];
        return '<svg class="ikon ' . html_escape($kelas) . '" width="' . (int) $ukuran . '" height="' . (int) $ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $isi . '</svg>';
    }
}
