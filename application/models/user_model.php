<?php
class User_model extends CI_Model
{
	public function store($data)
	{
		$this->db->insert('users', $data);
		// print_r($this->db->insert('users', $data));
		// exit;
		return true;
	}

	public function getUser($email)
	{
		return $this->db->where('email', $email)->get('users')->row();
	}
	public function get_products()
	{
		$query = $this->db->get('products'); 
		return $query->result();
	}

	public function get_product($id)
	{
		$query = $this->db->get_where('products', ['id' => $id]);
		return $query->row();
	}
	 public function insert_product($data)
    {
        return $this->db->insert('products', $data);
    }
}


?>