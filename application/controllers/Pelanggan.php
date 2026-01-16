<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if($this->session->userdata('status') != 'login'){
            redirect('auth');
        }
        $this->load->model('Pelanggan_model');
    }

    public function index()
    {
        $data['judul'] = 'Data Pelanggan';
        $data['pelanggan'] = $this->Pelanggan_model->get_all();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('pelanggan/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->input->post('nama')) {
             $data = [
                'nama'   => $this->input->post('nama'),
                'alamat' => $this->input->post('alamat'),
                'telp'   => $this->input->post('telp')
            ];
            $this->Pelanggan_model->insert($data);
            $this->session->set_flashdata('pesan', 'Data Pelanggan Berhasil Ditambahkan!');
            redirect('pelanggan');
        } else {
            $this->load->view('templates/header', ['judul' => 'Tambah Pelanggan']);
            $this->load->view('templates/sidebar');
            $this->load->view('pelanggan/form_tambah');
            $this->load->view('templates/footer');
        }
    }

    public function edit($id)
    {
        $where = array('id_pelanggan' => $id);
        $data['pelanggan'] = $this->Pelanggan_model->edit_data($where, 'tb_pelanggan')->result();
        
        $this->load->view('templates/header', ['judul' => 'Edit Pelanggan']);
        $this->load->view('templates/sidebar');
        $this->load->view('pelanggan/form_edit', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        $id = $this->input->post('id_pelanggan');
        $data = [
            'nama'   => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'telp'   => $this->input->post('telp')
        ];
        
        $where = array('id_pelanggan' => $id);
        $this->Pelanggan_model->update_data($where, $data, 'tb_pelanggan');
        $this->session->set_flashdata('pesan', 'Data Pelanggan Berhasil Diupdate!');
        redirect('pelanggan');
    }

    public function hapus($id)
    {
        $where = array('id_pelanggan' => $id);
        $this->Pelanggan_model->hapus_data($where, 'tb_pelanggan');
        $this->session->set_flashdata('pesan', 'Data Pelanggan Berhasil Dihapus!');
        redirect('pelanggan');
    }
}
