<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Web extends CI_Controller {

	public function index($indice=null){

		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->model('site/Website_model', 'noticia');
		$data['noticia'] = $this->vps->getNoticiasLimit();


		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		if($indice==2){
			$data['msg'] = "Usuario ou senha incorreto.";
			$this->load->view('msg/msg_erro_login', $data);
		}
		$this->load->view('templates/atlans/tema/tpl_content', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	public function ranking(){	
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->model('site/Website_model', 'ranking_user');
		$data['ranking_user'] = $this->ranking_user->getRankingUser();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/ranking/tpl_ranking', $data);
		$this->load->view('templates/atlans/tema/tpl_footer');
	}
	public function noticias(){
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->model('site/Website_model', 'noticia');
		$data['noticia'] = $this->vps->getNoticias();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/noticias/tpl_s_lista', $data);
		$this->load->view('templates/atlans/tema/tpl_footer');
	}

	public function news($id=null){
		
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->model('site/Website_model', 'noticia');
		$data['noticia'] = $this->vps->getNoticias();

		$this->load->model('site/Website_model', 'noticia');
		$data['noticia'] = $this->vps->getNoticiasById($id);

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/noticias/tpl_ler_noticia', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	public function faq(){
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/faq/tpl_faq');
		$this->load->view('templates/atlans/tema/tpl_footer');
	}
}
