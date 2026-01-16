<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Laundry_model $laundry_model
 * @property CI_Session $session
 * @property CI_Loader $load
 */
class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek Login
        if($this->session->userdata('status') != 'login'){
            redirect('auth');
        }
        
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        
        // --- AMBIL DATA REAL DARI DATABASE ---
        $data['total_laundry']   = $this->laundry_model->get_total_transaksi();
        $data['total_proses']    = $this->laundry_model->get_total_status('Dalam Proses');
        $data['total_selesai']   = $this->laundry_model->get_total_status('Selesai');
        $data['total_pemasukan'] = $this->laundry_model->get_total_pemasukan();

        // Load View
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_dashboard', $data);
        $this->load->view('templates/footer');
    }
}