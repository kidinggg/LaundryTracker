<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_model extends CI_Model {

    public function get_all()
    {
        return $this->db->get('tb_pelanggan')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('tb_pelanggan', $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('tb_pelanggan', ['id_pelanggan' => $id])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id_pelanggan', $id);
        return $this->db->update('tb_pelanggan', $data);
    }

    public function delete($id)
    {
        $this->db->where('id_pelanggan', $id);
        return $this->db->delete('tb_pelanggan');
    }
}
