<?php
class Account_model extends CI_Model{

	function __construct(){
		parent::__construct();
	}

	public function getUsuarioSave($id,$data){
		$this->db->where('id', $id);
		return $this->db->update('users', $data);
	}

	public function getUsuarioByID($login){
		$this->db->where('user_nome', $login);
		return $this->db->get('users')->result();
	}

	public function getConfig($id = 1){
		$this->db->where('id', $id);
		return $this->db->get('config')->result();
	}

	public function getDonate()
	{
		$query = $this->db->get('pagseguro');
		return $query->result();
	}
}

