<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
	
	public function __construct()
	{
		parent::__construct();
		//Verifica se o usuario esta logado.
		//E redireciona para pagina de Login.
		if($this->session->userdata('conectado') == false){
			redirect(base_url('web'));
		}
	}

	public function index($indice=null){

		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$login = $this->session->userdata('login_user');

		$this->load->model('site/Account_model', 'usuario');
		//PEGA DADOS DO MODEL
		$data['usuario'] = $this->usuario->getUsuarioByID($login);

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_menu');
		if($indice==1){
			$data['msg'] = "Nome alterado com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==2){
			$data['msg'] = "Erro ao tentar alterar Nome";
			$this->load->view('msg/msg_erro', $data);
		}
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_geral_user',$data);
		$this->load->view('templates/atlans/tema/tpl_footer');
	}

	public function alterarname(){
		$id = $this->input->post('idusuario');
		$data['nome'] = $this->input->post('nome');

		$this->load->model('site/Account_model', 'usuario');

		if($this->usuario->getUsuarioSave($id, $data))
		{
			redirect('site/dashboard/index/1');
		}else{
			redirect('site/dashboard/index/2');	
		}
	}

	public function linked(){	
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_menu');
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_linked_user');
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	public function security($indice=null){

		$login = $this->session->userdata('login_user');
		$this->load->model('site/Account_model', 'usuario');
		//PEGA DADOS DO MODEL
		$data['usuario'] = $this->usuario->getUsuarioByID($login);

		$this->load->model('site/Account_model', 'vps');
		$data['vps'] = $this->vps->getConfig();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_menu');
		if($indice==1){
			$data['msg'] = "Senha atualizada com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==2){
			$data['msg'] = "Senha antiga invalida, tente novamente.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==3){
			$data['msg'] = "Precisar ter de 4 a 12 letras o seu ID!.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==4){
			$data['msg'] = "Precisar ter de 4 a 12 letras o seu Passoword!.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==5){
			$data['msg'] = "Precisa ter de 4 a 12 letras o seu Novo Password!.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==6){
			$data['msg'] = "URL Da pasta account nao existe ou esta incorreto.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==7){
			$data['msg'] = "Usuario Atualizado com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==8){
			$data['msg'] = "Nao foi possivel atualizar dados do usuario.";
			$this->load->view('msg/msg_erro', $data);
		}
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_security_user', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	function guildmarker(){
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_menu');
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_guildmarker_user');
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	function donate(){
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		//CARREGANDO NOSSO MODEL
		$this->load->model('site/Account_model', 'shop');
		//PEGA DADOS DO MODEL
		$data['shop'] = $this->shop->getDonate();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_menu');
		$this->load->view('templates/atlans/dashboard_user/tpl_dashboard_donate_user', $data);
		$this->load->view('templates/atlans/tema/tpl_footer');
	}

	public function logout()
	{
		$this->session->sess_destroy('conectado');
		redirect(base_url('web'));
	}

}
