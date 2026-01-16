<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

    public function get_all()
    {
        $this->db->select('tb_transaksi.*, tb_pelanggan.nama as nama_pelanggan, tb_user.nama_user as nama_petugas');
        $this->db->from('tb_transaksi');
        $this->db->join('tb_pelanggan', 'tb_pelanggan.id_pelanggan = tb_transaksi.id_pelanggan');
        $this->db->join('tb_user', 'tb_user.id_user = tb_transaksi.id_user');
        $this->db->order_by('id_transaksi', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('tb_transaksi.*, tb_pelanggan.nama as nama_pelanggan, tb_user.nama_user as nama_petugas');
        $this->db->from('tb_transaksi');
        $this->db->join('tb_pelanggan', 'tb_pelanggan.id_pelanggan = tb_transaksi.id_pelanggan');
        $this->db->join('tb_user', 'tb_user.id_user = tb_transaksi.id_user');
        $this->db->where('id_transaksi', $id);
        return $this->db->get()->row();
    }

    public function get_detail($id_transaksi)
    {
        $this->db->select('tb_detail_transaksi.*, tb_paket.nama_paket');
        $this->db->from('tb_detail_transaksi');
        $this->db->join('tb_paket', 'tb_paket.id_paket = tb_detail_transaksi.id_paket');
        $this->db->where('id_transaksi', $id_transaksi);
        return $this->db->get()->result();
    }

    public function insert_transaksi($data)
    {
        $this->db->insert('tb_transaksi', $data);
        return $this->db->insert_id();
    }

    public function insert_detail($data)
    {
        $this->db->insert('tb_detail_transaksi', $data);
    }

    public function update_status($id, $status, $dibayar = null, $tgl_bayar = null)
    {
        $data = ['status' => $status];
        if($dibayar != null){
            $data['dibayar'] = $dibayar;
        }
        if($tgl_bayar != null){
            $data['tgl_bayar'] = $tgl_bayar;
        }
        
        $this->db->where('id_transaksi', $id);
        return $this->db->update('tb_transaksi', $data);
    }
}
