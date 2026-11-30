<?php

class Shop_model extends CI_Model{

	function __construct(){
		parent::__construct();
	}
	public function getDonate()
	{
		$query = $this->db->get('pagseguro');
		return $query->result();
	}
	public function getNovoPricing($data){
		return $this->db->insert('pagseguro',$data);
	}

	public function getPricingDelete($id){
		$this->db->where('id', $id);
		return $this->db->delete('pagseguro');
	}

	public function getShopByID($id){
		$this->db->where('id', $id);
		return $this->db->get('pagseguro')->result();
	}

	public function getSavepricing($id,$data){
		$this->db->where('id', $id);
		return $this->db->update('pagseguro', $data);
	}

	public function getPincode(){        
        $query = $this->db->get('pincode');
        return $query->result();
    }

	public function getAddPincode($data){
		return $this->db->insert('pincode',$data);
	}

	public function getDeletePincode($id){
		$this->db->where('id', $id);
		return $this->db->delete('pincode');
	}

	public function getDonteLimit(){
		$this->db->limit(5);
		$query = $this->db->get('pincode');
		return $query->result();
	}

	public function getShopItem(){        
        $query = $this->db->get('shop_list');
        return $query->result();
    }
}