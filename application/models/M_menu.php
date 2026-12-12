<?php defined('BASEPATH') OR exit('No direct script access allowed');

class M_menu extends CI_Model
{
    public function by_role($role_id)
    {
        return $this->db->select('m.*')
            ->from('menus m')
            ->join('role_access_menu ram', 'ram.menu_id = m.id')
            ->where('ram.role_id', (int) $role_id)
            ->order_by('m.urutan')->get()->result();
    }

    public function all()
    {
        return $this->db->order_by('urutan')->get('menus')->result();
    }

    public function ids_by_role($role_id)
    {
        $ids = [];
        foreach ($this->db->get_where('role_access_menu', ['role_id' => (int) $role_id])->result() as $r) {
            $ids[] = (int) $r->menu_id;
        }
        return $ids;
    }

    public function simpan_akses($role_id, array $menu_ids)
    {
        $valid = array_map(function ($m) { return (int) $m->id; }, $this->all());
        $this->db->trans_begin();
        $this->db->delete('role_access_menu', ['role_id' => (int) $role_id]);
        foreach (array_unique($menu_ids) as $mid) {
            if (in_array((int) $mid, $valid, true)) {
                $this->db->insert('role_access_menu', ['role_id' => (int) $role_id, 'menu_id' => (int) $mid]);
            }
        }
        if ($this->db->trans_status() === FALSE) { $this->db->trans_rollback(); return FALSE; }
        $this->db->trans_commit();
        return TRUE;
    }
}
