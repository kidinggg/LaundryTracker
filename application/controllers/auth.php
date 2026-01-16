<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 */
class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index()
    {
        // Cek jika sudah login, langsung ke dashboard
        if($this->session->userdata('status') == 'login'){
            redirect('dashboard');
        }

        $this->load->view('templates/auth_header');
        $this->load->view('v_login');
        $this->load->view('templates/auth_footer');
    }

    public function registration()
    {
        $this->load->view('templates/auth_header');
        $this->load->view('v_register');
        $this->load->view('templates/auth_footer');
    }

    // --- LOGIKA REGISTER (DAFTAR) ---
    public function proses_register()
    {
        // 1. Ambil inputan
        $nama     = $this->input->post('nama_user');
        $username = $this->input->post('username');
        $pass1    = $this->input->post('password_1');
        $pass2    = $this->input->post('password_2');

        // 2. Validasi Password
        if ($pass1 != $pass2) {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Password tidak cocok!</div>');
            redirect('auth/registration');
        } else {
            // 3. Cek Username (Opsional - Mencegah duplikat)
            $cek = $this->db->get_where('tb_user', ['username' => $username])->num_rows();
            if($cek > 0){
                $this->session->set_flashdata('pesan', '<div class="alert alert-warning" role="alert">Username sudah terdaftar!</div>');
                redirect('auth/registration');
            }

            // 4. Simpan Data
            $data = [
                'nama_user' => $nama,
                'username'  => $username,
                'password'  => md5($pass1), // Enkripsi MD5
                'role'      => 'kasir'      // Default jadi Kasir
            ];

            $this->db->insert('tb_user', $data);

            $this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Registrasi Berhasil! Silakan Login.</div>');
            redirect('auth');
        }
    }

    // --- LOGIKA LOGIN (MASUK) ---
    public function proses_login()
    {
        $user = $this->input->post('username');
        $pass = $this->input->post('password');

        $cek_user = $this->db->get_where('tb_user', ['username' => $user])->row();
        if ($cek_user) {
            if ($cek_user->password == md5($pass)) {
                $data_session = [
                    'id_user'   => $cek_user->id_user,
                    'nama_user' => $cek_user->nama_user,
                    'username'  => $cek_user->username,
                    'role'      => $cek_user->role,
                    'status'    => 'login'
                ];

                $this->session->set_userdata($data_session);

                // Redirect ke Dashboard
                redirect('dashboard');

            } else {
                // Password Salah
                $this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Password Salah!</div>');
                redirect('auth');
            }
        } else {
            // Username Tidak Ada
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Username tidak terdaftar!</div>');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}