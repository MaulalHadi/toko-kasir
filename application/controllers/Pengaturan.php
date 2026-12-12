<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->form_validation->set_rules('nama_usaha', 'Nama usaha', 'trim|required|max_length[60]');
        $this->form_validation->set_rules('tagline', 'Slogan', 'trim|max_length[100]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|max_length[255]');
        $this->form_validation->set_rules('telepon', 'Telepon', 'trim|max_length[20]|regex_match[/^[0-9+\- ]*$/]');

        if ($this->form_validation->run()) {
            $data = [
                'nama_usaha' => $this->input->post('nama_usaha', TRUE),
                'tagline'    => $this->input->post('tagline', TRUE),
                'alamat'     => $this->input->post('alamat', TRUE),
                'telepon'    => $this->input->post('telepon', TRUE),
            ];
            $ada = $this->db->where('id', 1)->count_all_results('pengaturan') > 0;
            if ($ada) { $this->db->update('pengaturan', $data, ['id' => 1]); }
            else { $data['id'] = 1; $this->db->insert('pengaturan', $data); }
            $this->session->set_flashdata('success', 'Identitas usaha disimpan.');
            redirect('pengaturan');
        }
        $this->render('pengaturan/index', ['title' => 'Pengaturan Toko']);
    }
}
