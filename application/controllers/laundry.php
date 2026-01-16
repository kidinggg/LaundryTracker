<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Laundry_model $laundry_model
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class Laundry extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        
        // Cek Login
        if($this->session->userdata('status') != 'login'){
            redirect('auth');
        }
    }

    public function index() {
        $data['laundry'] = $this->laundry_model->get_all_data();
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('v_laundry', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        // Semua role boleh tambah data
        $data = $this->_ambil_data_input_dan_hitung(); 
        
        $this->laundry_model->insert_data($data);
        $this->session->set_flashdata('flash', 'Ditambahkan');
        
        redirect('laundry');
    }

    public function edit($id) {
        // KASIR & ADMIN BOLEH AKSES EDIT (Untuk update status/berat)
        // Tidak ada pengecekan role disini agar kasir bisa kerja
        
        $data['laundry'] = $this->laundry_model->get_by_id($id);
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('v_edit_laundry', $data);
        $this->load->view('templates/footer');
    }

    public function update() {
        // KASIR & ADMIN BOLEH UPDATE
        
        $id = $this->input->post('id');
        $data = $this->_ambil_data_input_dan_hitung(); 

        $this->laundry_model->update_data($id, $data);
        $this->session->set_flashdata('flash', 'Diubah');
        
        redirect('laundry');
    }

    public function hapus($id) {
        // SECURITY: HANYA ADMIN YANG BOLEH HAPUS
        if($this->session->userdata('role') != 'admin'){
            // Jika kasir coba-coba akses URL hapus, kembalikan saja tanpa aksi
            redirect('laundry');
        }

        $this->laundry_model->delete_data($id);
        $this->session->set_flashdata('flash', 'Dihapus');
        
        redirect('laundry');
    }

    // =========================================================
    // PRIVATE HELPER FUNCTION
    // =========================================================
    private function _ambil_data_input_dan_hitung() {
        // Daftar Harga
        $harga_per_unit = [
            'Cuci Komplit (Kiloan)' => 7000,
            'Cuci Kering (Kiloan)'  => 5000,
            'Setrika Saja (Kiloan)' => 4000,
            'Cuci Sepatu'           => 35000,
            'Cuci Tas'              => 40000,
            'Cuci Bed Cover'        => 50000,
            'Cuci Karpet'           => 100000
        ];

        $jenis = $this->input->post('jenis_pakaian');
        $berat = $this->input->post('berat');
        
        // Hitung
        $harga_satuan = isset($harga_per_unit[$jenis]) ? $harga_per_unit[$jenis] : 0;
        $total_hitung = $berat * $harga_satuan;

        // Cek input manual
        $total_final = $this->input->post('total_harga');
        if(empty($total_final) || $total_final == 0) {
            $total_final = $total_hitung;
        }

        return [
            'nama_pelanggan' => $this->input->post('nama_pelanggan'),
            'alamat'         => $this->input->post('alamat'),    
            'no_telpon'      => $this->input->post('no_telpon'), 
            'jenis_pakaian'  => $jenis,
            'berat'          => $berat,
            'total_harga'    => $total_final, 
            'status'         => $this->input->post('status'),
            'tanggal_masuk'  => $this->input->post('tanggal_masuk'),
            'tanggal_keluar' => $this->input->post('tanggal_keluar')
        ];
    }
}