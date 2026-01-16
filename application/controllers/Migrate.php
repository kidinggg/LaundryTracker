<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate extends CI_Controller {

    public function index()
    {
        $this->load->database();
        
        // Read the SQL file
        $sql = file_get_contents(FCPATH . 'db_update.sql');
        
        // Split by semicolon to get individual queries
        $queries = explode(';', $sql);
        
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                if (!$this->db->query($query)) {
                    echo "Error executing query: " . $query . "<br>";
                    echo $this->db->error()['message'] . "<br>";
                } else {
                    echo "Success: " . substr($query, 0, 50) . "...<br>";
                }
            }
        }
        
        echo "Database migration completed.";
    }
}
