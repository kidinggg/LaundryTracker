<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paket_model extends CI_Model {

    public function get_all()
    {
        return $this->db->get('tb_paket')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('tb_paket', $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('tb_paket', ['id_paket' => $id])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id_paket', $id);
        return $this->db->update('tb_paket', $data);
    }

    public function delete($id)
    {
        $this->db->where('id_paket', $id);
        return $this->db->delete('tb_paket');
    }
}
