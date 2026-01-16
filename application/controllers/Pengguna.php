<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if($this->session->userdata('role') != 'admin'){
            redirect('auth');
        }
        $this->load->model('User_model');
    }

    public function index()
    {
        $data['judul'] = 'Manajemen User';
        $data['user'] = $this->User_model->get_all();
        
        // FIX CONTROLLER ASSEMBLY
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data); // Added Sidebar
        $this->load->view('pengguna/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['judul'] = 'Tambah User';
        $this->form_validation->set_rules('nama', 'Nama', 'required'); // Changed to 'nama'
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[tb_user.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data); // Added Sidebar
            $this->load->view('pengguna/form_tambah');
            $this->load->view('templates/footer');
        } else {
            // Upload Foto
            $foto = 'default.jpg';
            if(!empty($_FILES['foto']['name'])){
                $config['upload_path']   = './assets/img/profile/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = '2048'; // 2MB
                $config['file_name']     = 'user_'.time(); 

                $this->load->library('upload', $config);
                if($this->upload->do_upload('foto')){
                    $foto = $this->upload->data('file_name');
                } else {
                    echo $this->upload->display_errors();
                }
            }

            $data = [
                'nama'      => $this->input->post('nama'), // Changed to 'nama'
                'username'  => $this->input->post('username'),
                'password'  => md5($this->input->post('password')),
                'role'      => $this->input->post('role'),
                'foto'      => $foto
            ];
            
            $this->User_model->insert($data);
            $this->session->set_flashdata('pesan', 'User Berhasil Ditambahkan!');
            redirect('pengguna');
        }
    }

    public function edit($id)
    {
        $where = array('id_user' => $id);
        $data['user'] = $this->db->get_where('tb_user', $where)->result();
        $data['judul'] = 'Edit User';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data); // Added Sidebar
        $this->load->view('pengguna/form_edit', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        $id = $this->input->post('id_user');
        $data = [
            'nama'      => $this->input->post('nama'), // Changed to 'nama'
            'username'  => $this->input->post('username'),
            'role'      => $this->input->post('role')
        ];

        // If Password Filled
        $pass = $this->input->post('password');
        if(!empty($pass)){
            $data['password'] = md5($pass);
        }

        // Upload Foto
        if(!empty($_FILES['foto']['name'])){
            $config['upload_path']   = './assets/img/profile/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = '2048';
            $config['file_name']     = 'user_'.$id.'_'.time(); 
            
            $this->load->library('upload', $config);
            if($this->upload->do_upload('foto')){
                $data['foto'] = $this->upload->data('file_name');
            }
        }
        
        $where = array('id_user' => $id);
        $this->User_model->update_data($where, $data, 'tb_user');
        $this->session->set_flashdata('pesan', 'User Berhasil Diupdate!');
        redirect('pengguna');
    }

    public function hapus($id)
    {
        $where = array('id_user' => $id);
        $this->User_model->hapus_data($where, 'tb_user');
        $this->session->set_flashdata('pesan', 'User Berhasil Dihapus!');
        redirect('pengguna');
    }
}
