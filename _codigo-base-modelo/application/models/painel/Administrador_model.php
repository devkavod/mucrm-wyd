<?php

class Administrador_model extends CI_Model{

	function __construct(){
		parent::__construct();
	}
	//inicio da model de configuracoes
	public function getConfigByID($id){
		$this->db->where('id', $id);
		return $this->db->get('config')->result();
	}

	public function getConfigSave($id,$data){
		$this->db->where('id', $id);
		return $this->db->update('config', $data);
	}

	public function getConfig($id = 1){
		$this->db->where('id', $id);
		return $this->db->get('config')->result();
	}
	//final da model de configuracoes

	//inicio da model de usuarios
	public function getUsuario()
	{
		$query = $this->db->get('users');
		return $query->result();
	}

	public function getUsuarioByID($id){
		$this->db->where('id', $id);
		return $this->db->get('users')->result();
	}

	public function getUsuarioSave($id,$data){
		$this->db->where('id', $id);
		return $this->db->update('users', $data);
	}

	public function getUsuarioDelete($id){
		$this->db->where('id', $id);
		return $this->db->delete('users');
	}
	//final do usuario

	//COMENCO DA NOTICIA MODEL
	public function getNoticia()
	{
		$query = $this->db->get('noticias');
		return $query->result();
	}

	public function getNovaNoticia($data){
		return $this->db->insert('noticias',$data);
	}

	public function getNoticiaExcluir($id){
		$this->db->where('id', $id);
		return $this->db->delete('noticias');
	}

	public function getNoticiasByID($id){
		$this->db->where('id', $id);
		return $this->db->get('noticias')->result();
	}

	public function getSaveNoticia($id,$data){
		$this->db->where('id', $id);
		return $this->db->update('noticias', $data);
	}
	//final da noticias model

	//comenco da slidebar model
	public function getSlidebar(){
		$query = $this->db->get('slidebar');
		return $query->result();
	}

	public function getNovoSlidebar($data){
		return $this->db->insert('slidebar',$data);
	}

	public function getExcluirSlidebar($id){
		$this->db->where('id', $id);
		return $this->db->delete('slidebar');
	}
	//final da model slidebar

	//comeco da model guild_pvp
	public function getGuildPvp()
	{
		$query = $this->db->get('guild_pvp');
		return $query->result();
	}

	public function getNovoGuildPvp($data){
		return $this->db->insert('guild_pvp',$data);
	}

	public function getGuildPvpByID($id){
		$this->db->where('id', $id);
		return $this->db->get('guild_pvp')->result();
	}

	public function getExcluirGuildPvp($id){
		$this->db->where('id', $id);
		return $this->db->delete('guild_pvp');
	}

	public function getSalvarGuildPvp($id,$data){
		$this->db->where('id', $id);
		return $this->db->update('guild_pvp', $data);
	}

	public function cadastraruser($data){
		return $this->db->insert('users',$data);
	}

}