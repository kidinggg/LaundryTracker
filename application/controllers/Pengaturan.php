<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if($this->session->userdata('role') != 'admin'){
            redirect('auth');
        }
    }

    public function index()
    {
        $data['judul'] = 'Pengaturan Aplikasi';
        $data['setting'] = $this->db->get_where('tb_pengaturan', ['id' => 1])->row();
        
        $this->form_validation->set_rules('nama_aplikasi', 'Nama Aplikasi', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data); // Added Sidebar
            $this->load->view('pengaturan/index', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = [
                'nama_aplikasi' => $this->input->post('nama_aplikasi'),
                'alamat'        => $this->input->post('alamat'),
                'no_telp'       => $this->input->post('no_telp'),
                'info_bank'     => $this->input->post('info_bank')
            ];

            $this->db->where('id', 1);
            $this->db->update('tb_pengaturan', $update_data);
            
            $this->session->set_flashdata('pesan', 'Pengaturan Berhasil Diupdate!');
            redirect('pengaturan');
        }
    }
}
