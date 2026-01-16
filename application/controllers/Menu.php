<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Cek apakah user sudah login
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        
        // Cek Role (Hanya Admin yang boleh masuk sini)
        // Di database kita role admin ditulis 'admin' (huruf kecil)
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth/blocked');
        }

        // Load Model
        $this->load->model('Model_menu');
    }

    // -------------------------------------------------------------------------
    // HALAMAN 1: MANAJEMEN MENU UTAMA (Kategori: Admin, User)
    // -------------------------------------------------------------------------
    public function index()
    {
        $data['title'] = 'Manajemen Menu';
        // Ambil data user yang sedang login dari tb_user
        $data['user'] = $this->db->get_where('tb_user', ['username' => $this->session->userdata('username')])->row_array();

        // Ambil data dari tabel user_menu
        $data['menu'] = $this->db->get('user_menu')->result_array();

        // Validasi Form
        $this->form_validation->set_rules('menu', 'Menu', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('menu/index', $data);
            $this->load->view('templates/footer');
        } else {
            // Simpan Data
            $this->db->insert('user_menu', ['menu' => $this->input->post('menu')]);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Menu baru berhasil ditambahkan!</div>');
            redirect('menu');
        }
    }

    // Fungsi Hapus Menu Utama
    public function hapus($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('user_menu');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Menu berhasil dihapus!</div>');
        redirect('menu');
    }

    // -------------------------------------------------------------------------
    // HALAMAN 2: MANAJEMEN SUBMENU (Link: Dashboard, Profil, dll)
    // -------------------------------------------------------------------------
    public function submenu()
    {
        $data['title'] = 'Submenu Management';
        $data['user'] = $this->db->get_where('tb_user', ['username' => $this->session->userdata('username')])->row_array();

        // Panggil fungsi getSubMenu dari Model_menu
        $data['subMenu'] = $this->Model_menu->getSubMenu();
        
        // Ambil daftar menu untuk pilihan dropdown
        $data['menu'] = $this->db->get('user_menu')->result_array();

        // Validasi Form
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('menu_id', 'Menu', 'required');
        $this->form_validation->set_rules('url', 'URL', 'required');
        $this->form_validation->set_rules('icon', 'Icon', 'required');

        if ($this->form_validation->run() ==  false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('menu/submenu', $data);
            $this->load->view('templates/footer');
        } else {
            // Siapkan data insert
            $data = [
                'title' => $this->input->post('title'),
                'menu_id' => $this->input->post('menu_id'),
                'url' => $this->input->post('url'),
                'icon' => $this->input->post('icon'),
                'is_active' => $this->input->post('is_active')
            ];
            $this->db->insert('user_sub_menu', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Submenu baru berhasil ditambahkan!</div>');
            redirect('menu/submenu');
        }
    }

    // Fungsi Hapus Submenu
    public function hapus_submenu($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('user_sub_menu');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Submenu berhasil dihapus!</div>');
        redirect('menu/submenu');
    }
}