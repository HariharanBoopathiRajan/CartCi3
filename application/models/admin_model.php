<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function store($data)
    {
        if ($this->db->insert('products', $data)) {
            return true; 
        } else {
    
            // echo $this->db->last_query();
            // print_r($this->db->error());
            return false; 
        }
    }
}
?>
