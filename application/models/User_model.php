<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function get_all()
    {
        return $this->db->get('tb_user')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('tb_user', $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('tb_user', ['id_user' => $id])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id_user', $id);
        return $this->db->update('tb_user', $data);
    }

    public function delete($id)
    {
        $this->db->where('id_user', $id);
        return $this->db->delete('tb_user');
    }
}
