<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laundry_model extends CI_Model {

    // --- FUNGSI CRUD SEBELUMNYA (Biarkan Saja) ---
    public function get_all_data() {
        return $this->db->get('laundry')->result();
    }

    public function insert_data($data) {
        return $this->db->insert('laundry', $data);
    }

    public function delete_data($id) {
        return $this->db->delete('laundry', ['id' => $id]);
    }

    public function get_by_id($id) {
        return $this->db->get_where('laundry', ['id' => $id])->row();
    }

    public function update_data($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('laundry', $data);
    }

    // --- FUNGSI BARU UNTUK DASHBOARD ---

    // 1. Hitung Total Semua Transaksi
    public function get_total_transaksi() {
        return $this->db->count_all('laundry');
    }

    // 2. Hitung Transaksi Berdasarkan Status
    public function get_total_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('laundry');
    }

    // 3. Hitung Total Pemasukan (Sum kolom total_harga)
    public function get_total_pemasukan() {
        $this->db->select_sum('total_harga');
        $query = $this->db->get('laundry');
        // Jika tabel kosong, kembalikan 0 agar tidak error
        return $query->row()->total_harga ?? 0;
    }
}