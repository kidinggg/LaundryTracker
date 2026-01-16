<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property CI_Upload $upload
 * @property CI_Form_validation $form_validation
 */
class Profil extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Login
        if($this->session->userdata('status') != 'login'){
            redirect('auth');
        }
    }

    public function index() {
        // Ambil data user dari database berdasarkan ID di session
        $id_user = $this->session->userdata('id_user');
        $data['user'] = $this->db->get_where('tb_user', ['id_user' => $id_user])->row_array();
        
        $data['title'] = 'Profil Saya';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_profil', $data);
        $this->load->view('templates/footer');
    }

    public function edit() {
        $id_user = $this->session->userdata('id_user');
        $data['user'] = $this->db->get_where('tb_user', ['id_user' => $id_user])->row_array();
        
        $data['title'] = 'Edit Profil';

        $this->load->library('form_validation');
        $this->form_validation->set_rules('nama_user', 'Nama Lengkap', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('v_edit_profil', $data);
            $this->load->view('templates/footer');
        } else {
            $nama_user = $this->input->post('nama_user');
            $no_telpon = $this->input->post('no_telpon');
            $alamat    = $this->input->post('alamat');

            // --- LOGIKA UPLOAD FOTO ---
            $upload_image = $_FILES['image']['name'];

            if ($upload_image) {
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = '5048'; // 5MB
                $config['upload_path']   = './assets/dist/img/';
                $config['encrypt_name']  = TRUE; // Enkripsi nama file

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('image')) {
                    // 1. Hapus file lama jika bukan default.jpg
                    $old_image = $data['user']['image'];
                    if ($old_image != 'default.jpg') {
                        // Cek file ada dulu baru hapus (biar gak error)
                        if (file_exists(FCPATH . 'assets/dist/img/' . $old_image)) {
                            unlink(FCPATH . 'assets/dist/img/' . $old_image);
                        }
                    }

                    // 2. Simpan nama file baru
                    $new_image = $this->upload->data('file_name');
                    $this->db->set('image', $new_image);
                } else {
                    echo $this->upload->display_errors();
                }
            }
            $this->db->set('nama_user', $nama_user);
            $this->db->set('no_telpon', $no_telpon);
            $this->db->set('alamat', $alamat);
            $this->db->where('id_user', $id_user);
            $this->db->update('tb_user');

            // Update Session Nama
            $this->session->set_userdata('nama_user', $nama_user);

            $this->session->set_flashdata('flash', 'Diubah');
            redirect('profil');
        }
    }
}