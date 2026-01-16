<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if($this->session->userdata('status') != 'login'){
            redirect('auth');
        }
        $this->load->model('Transaksi_model');
        $this->load->model('Paket_model');
        $this->load->model('Pelanggan_model');
        $this->load->library('cart');
        $this->load->library('form_validation');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $data['judul'] = 'Riwayat Transaksi';
        $data['transaksi'] = $this->Transaksi_model->get_all();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('transaksi/index', $data);
        $this->load->view('templates/footer');
    }

    public function baru()
    {
        $data['judul'] = 'Transaksi Baru';
        $data['paket'] = $this->Paket_model->get_all();
        $data['pelanggan'] = $this->Pelanggan_model->get_all();
        $data['kode_invoice'] = 'INV-' . date('Ymd') . '-' . mt_rand(100, 999);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('transaksi/baru', $data);
        $this->load->view('templates/footer');
    }

    public function add_to_cart()
    {
        $data = [
            'id'    => $this->input->post('id_paket'),
            'qty'   => $this->input->post('qty'),
            'price' => $this->input->post('harga'),
            'name'  => $this->input->post('nama_paket'),
            'keterangan' => $this->input->post('keterangan')
        ];
        $this->cart->insert($data);
        redirect('transaksi/baru');
    }

    public function remove_cart($rowid)
    {
        $this->cart->remove($rowid);
        redirect('transaksi/baru');
    }

    public function simpan()
    {
        $this->form_validation->set_rules('id_pelanggan', 'Pelanggan', 'required');
        
        if ($this->form_validation->run() == FALSE || $this->cart->total_items() == 0) {
           if($this->cart->total_items() == 0){
               $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Keranjang masih kosong!</div>');
           }
           $this->baru();
        } else {
            // Calculate Grand Total
            $biaya_tambahan = $this->input->post('biaya_tambahan');
            $diskon         = $this->input->post('diskon');
            $pajak          = 0; 
            $cart_total     = $this->cart->total();
            
            $grand_total    = $cart_total + $biaya_tambahan + $pajak - $diskon;

            $data_transaksi = [
                'id_outlet'      => 1,
                'kode_invoice'   => $this->input->post('kode_invoice'),
                'id_pelanggan'   => $this->input->post('id_pelanggan'),
                'tgl'            => date('Y-m-d H:i:s'),
                'batas_waktu'    => $this->input->post('batas_waktu'),
                'biaya_tambahan' => $biaya_tambahan,
                'diskon'         => $diskon,
                'pajak'          => $pajak,
                'total_harga'    => $grand_total, // SAVED HERE
                'status'         => 'baru',
                'dibayar'        => 'belum_dibayar',
                'metode_bayar'   => $this->input->post('metode_bayar'),
                'id_user'        => $this->session->userdata('id_user')
            ];
            
            $id_transaksi = $this->Transaksi_model->insert_transaksi($data_transaksi);
            
            foreach ($this->cart->contents() as $item) {
                $data_detail = [
                    'id_transaksi' => $id_transaksi,
                    'id_paket'     => $item['id'],
                    'qty'          => $item['qty'],
                    'keterangan'   => isset($item['keterangan']) ? $item['keterangan'] : '',
                    'total_harga'  => $item['subtotal'] // Keep this for line item history
                ];
                $this->Transaksi_model->insert_detail($data_detail);
            }
            
            $this->cart->destroy();
            $this->session->set_flashdata('pesan', 'Transaksi Berhasil Disimpan! Invoice: '.$data_transaksi['kode_invoice']);
            redirect('transaksi/detail/'.$id_transaksi);
        }
    }
    
    public function detail($id)
    {
        $data['judul'] = 'Detail Transaksi';
        $data['tr'] = $this->Transaksi_model->get_by_id($id);
        $data['detail'] = $this->Transaksi_model->get_detail($id);
        
        $data['setting'] = $this->db->get_where('tb_pengaturan', ['id' => 1])->row();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('transaksi/detail', $data);
        $this->load->view('templates/footer');
    }

    public function bayar($id)
    {
        $this->Transaksi_model->update_status($id, 'proses', 'dibayar', date('Y-m-d H:i:s'));
        $this->session->set_flashdata('pesan', 'Pembayaran Diterima!');
        redirect('transaksi/detail/'.$id);
    }

    public function status($id, $status)
    {
        $this->Transaksi_model->update_status($id, $status);
        $this->session->set_flashdata('pesan', 'Status Berubah Jadi: '.strtoupper($status));
        redirect('transaksi/detail/'.$id);
    }
}
