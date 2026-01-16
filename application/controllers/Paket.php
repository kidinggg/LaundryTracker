<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paket extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if($this->session->userdata('status') != 'login'){
            redirect('auth');
        }
        $this->load->model('Paket_model');
    }

    public function index()
    {
        $data['judul'] = 'Daftar Paket';
        $data['paket'] = $this->Paket_model->get_all();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data); // Added Sidebar
        $this->load->view('paket/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->load->view('templates/header', ['judul' => 'Tambah Paket']);
        $this->load->view('templates/sidebar'); // Added Sidebar
        $this->load->view('paket/form_tambah');
        $this->load->view('templates/footer');
        
        if ($this->input->post('nama_paket')) {
            $data = [
                'id_outlet'  => 1, // Default outlet
                'jenis'      => $this->input->post('jenis'),
                'nama_paket' => $this->input->post('nama_paket'),
                'harga'      => $this->input->post('harga')
            ];
            $this->Paket_model->insert($data);
            $this->session->set_flashdata('pesan', 'Paket Berhasil Ditambahkan!');
            redirect('paket');
        }
    }

    public function edit($id)
    {
        $where = array('id_paket' => $id);
        $data['paket'] = $this->Paket_model->edit_data($where, 'tb_paket')->result();
        
        $this->load->view('templates/header', ['judul' => 'Edit Paket']);
        $this->load->view('templates/sidebar'); // Added Sidebar
        $this->load->view('paket/form_edit', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        $id = $this->input->post('id_paket');
        $data = [
            'jenis'      => $this->input->post('jenis'),
            'nama_paket' => $this->input->post('nama_paket'),
            'harga'      => $this->input->post('harga')
        ];
        
        $where = array('id_paket' => $id);
        $this->Paket_model->update_data($where, $data, 'tb_paket');
        $this->session->set_flashdata('pesan', 'Paket Berhasil Diupdate!');
        redirect('paket');
    }

    public function hapus($id)
    {
        $where = array('id_paket' => $id);
        $this->Paket_model->hapus_data($where, 'tb_paket');
        $this->session->set_flashdata('pesan', 'Paket Berhasil Dihapus!');
        redirect('paket');
    }
}
