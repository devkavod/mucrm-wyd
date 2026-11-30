<?php
class Website_model extends CI_Model{

	function __construct(){
		parent::__construct();
	}

	public function getConfiguracoes($id = 1){
		$this->db->where('id', $id);
		return $this->db->get('config')->result();
	}

	public function getRankingUser(){
		$this->db->order_by('id_rank', 'DESC');
		$query = $this->db->get('ranking');
		return $query->result();
	}

	public function getRankingCidade(){
		$query = $this->db->get('ranking_cidade');
		return $query->result();
	}

	public function getNoticias(){
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get('noticias');
		return $query->result();
	}

	public function getNoticiasLimit(){
		$this->db->order_by('id', 'DESC');
		$this->db->limit(3); 
		$query = $this->db->get('noticias');
		return $query->result();
	}

	public function getNoticiasById($id){
		$this->db->where('id', $id);
		return $this->db->get('noticias')->result();
	}
}