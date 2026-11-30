<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		//Verifica se o usuario esta logado.
		//E redireciona para pagina de Login.
		if($this->session->userdata('conectado') == false){
			redirect(base_url('web'));
		}
		if ($this->session->userdata('acess_user') < 3) {
			redirect(base_url('web'));
		}
	}

	public function index(){

		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_menu_admin');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_geral_admin');
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}
	//sistema de configurações do site
	public function configs($id = null, $indice=null)
	{
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->model('painel/Administrador_model', 'configuracao');
			//PEGA DADOS DO MODEL
		$data['configuracao'] = $this->configuracao->getConfigByID($id);
		if ($id == null) {
			redirect('painel/dashboard');
		}
		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_menu_admin');
		if($indice==1){
			$data['msg'] = "Configurações atualizada com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==2){
			$data['msg'] = "Não foi possivel atualizar as configurações.";
			$this->load->view('msg/msg_erro', $data);
		}
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_config_admin', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	public function salvarconfig(){

		$id = $this->input->post('idconfig');		
		$data['titulo'] = $this->input->post('titulo');		
		$data['email_suporte'] = $this->input->post('email_suporte');	
		$data['manutencao_age'] = $this->input->post('manutencao');	
		$data['download_mega'] = $this->input->post('download_mega');
		$data['download_media'] = $this->input->post('download_media');
		$data['download_4shared'] = $this->input->post('download_4shared');
		$data['site_exp'] = $this->input->post('site_exp');
		$data['site_drop'] = $this->input->post('site_drop');
		$data['site_classes'] = $this->input->post('site_classes');
		$data['link_youtube'] = $this->input->post('link_youtube');
		$data['diretorio_contas'] = $this->input->post('dir_conta');
		$data['diretorio_shop'] = $this->input->post('dir_shop');
		$data['cadastro'] = $this->input->post('cadastro');
		$data['site'] = $this->input->post('site');
		$data['vps_conexao'] = $this->input->post('vps_conexao');
		$data['logotipo'] = $this->input->post('logotipo');	

		$this->load->model('painel/Administrador_model', 'configuracao');

		if($this->configuracao->getConfigSave($id, $data))
		{
			redirect('site/admin/configs/'.$id.'/1');
		}else{
			redirect('site/admin/configs/'.$id.'/2');
		}
	}
	//sistema de usuarios
	public function users($indice=null){

		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();
		//CARREGANDO NOSSO MODEL
		$this->load->model('painel/Administrador_model', 'usuario');
		//PEGA DADOS DO MODEL
		$data['usuario'] = $this->usuario->getUsuario();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_menu_admin');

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
		}else if($indice==9){
			$data['msg'] = "Usuario Removido com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==10){
			$data['msg'] = "Nao foi possivel remover usuario.";
			$this->load->view('msg/msg_erro', $data);
		}
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_users_admin', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	public function atualizar($id=null, $indice=null){
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();
			//CARREGANDO NOSSO MODEL
		$this->load->model('painel/Administrador_model', 'usuario');
			//PEGA DADOS DO MODEL
		$data['usuario'] = $this->usuario->getUsuarioByID($id);

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_menu_admin');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_editaruser_admin', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	public function salvarconta(){
		$id = $this->input->post('idusuario');		
		$data['nome'] = $this->input->post('nome');		
		$data['codigo'] = $this->input->post('codigo_secreto');	
		$data['nick'] = $this->input->post('nick');	
		$data['data_nascimento'] = $this->input->post('data_nasc');
		$data['sexo'] = $this->input->post('sexo');
		$data['indicador'] = $this->input->post('indicador');
		$data['phone'] = $this->input->post('telefone');
		$data['image'] = $this->input->post('image');
		$data['status'] = $this->input->post('status');
		$data['acess'] = $this->input->post('acess');
		$data['cshop'] = $this->input->post('cash');
		$data['cidade'] = $this->input->post('cidade');

		$this->load->model('painel/Administrador_model', 'usuario');

		if($this->usuario->getUsuarioSave($id, $data))
		{
			redirect('site/admin/users/7');
		}else{
			redirect('site/admin/users/8');	
		}
	}

	public function excluirconta($id=null){

		$this->load->model('painel/Administrador_model', 'usuario');

		if($this->usuario->getUsuarioDelete($id))
		{
			redirect('site/admin/users/9');
		}else{
			redirect('site/admin/users/10');	
		}
	}
	//sistema de noticias
	public function news($indice=null){
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();

		$this->load->model('painel/Administrador_model', 'noticia');
		$data['noticia'] = $this->noticia->getNoticia();


		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_menu_admin');
		
		if($indice==1){
			$data['msg'] = "Noticia cadastrada com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==2){
			$data['msg'] = "Nao foi possivel cadastrar noticia tente novamente mais tarde.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==3){
			$data['msg'] = "Noticia excluida com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==4){
			$data['msg'] = "Nao foi possivel excluir noticia tente novamente mais tarde.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==5){
			$data['msg'] = "Noticia atualizada com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==6){
			$data['msg'] = "Nao foi possivel editar noticia tente novamente mais tarde.";
			$this->load->view('msg/msg_erro', $data);
		}
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_news_admin', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
		
	}

	public function nova_noticia(){
		$data['titulo'] = $this->input->post('titulo');
		$data['imagem'] = $this->input->post('imagem');	
		$data['categoria'] = $this->input->post('categoria');
		$data['data'] = date('d/m/Y');		
		$data['texto'] = $this->input->post('texto');
		$data['postador'] = $this->session->userdata('nome_user');	

		$this->load->model('painel/Administrador_model', 'noticia');
		//PEGA DADOS DO MODEL
		if($data['noticia'] = $this->noticia->getNovaNoticia($data))
		{
			redirect('site/admin/news/1');
		}else{
			redirect('site/admin/news/2');	
		}
	}

	public function excluir_noticia($id){

		$this->load->model('painel/Administrador_model', 'noticias');

		if($this->noticias->getNoticiaExcluir($id))
		{
			redirect('site/admin/news/3');
		}else{
			redirect('site/admin/news/4');
		}
	}

	public function atualizar_noticia($id=null){
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();
			//CARREGANDO NOSSO MODEL
		$this->load->model('painel/Administrador_model', 'noticias');
			//PEGA DADOS DO MODEL
		$data['noticias'] = $this->noticias->getNoticiasByID($id);

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_menu_admin');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_update_news_admin', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
		
	}

	public function salvar_noticia(){

		$id = $this->input->post('idnoticia');			
		$data['imagem'] = $this->input->post('imagem');	
		$data['categoria'] = $this->input->post('categoria');	
		$data['titulo'] = $this->input->post('titulo');
		$data['texto'] = $this->input->post('texto');
		$data['data'] = date('d/m/Y');
		$data['postador'] = $this->session->userdata('nome_user');	

		$this->load->model('painel/Administrador_model', 'noticias');

		if($this->noticias->getSaveNoticia($id, $data))
		{
			redirect('site/admin/news/5');
		}else{
			redirect('site/admin/news/6');	
		}	
	}
	//sistema donate
	public function pricing($indice=null){	

		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();
			//CARREGANDO NOSSO MODEL
		$this->load->model('painel/Shop_model', 'shop');
			//PEGA DADOS DO MODEL
		$data['shop'] = $this->shop->getDonate();

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_menu_admin');
		if($indice==1){
			$data['msg'] = "Pricing adicionado com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==2){
			$data['msg'] = "Não foi possivel adicionar Pricing tente novamente mais tarde.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==3){
			$data['msg'] = "Pricing Removido com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==4){
			$data['msg'] = "Nao foi possivel remover Pricing.";
			$this->load->view('msg/msg_erro', $data);
		}else if($indice==5){
			$data['msg'] = "Pricing Alterado com sucesso.";
			$this->load->view('msg/msg_sucesso', $data);
		}else if($indice==6){
			$data['msg'] = "Não foi possivel alterar Pricing tente novamente mais tarde.";
			$this->load->view('msg/msg_sucesso', $data);
		}
		$this->load->view('templates/atlans/shop/tpl_dashboard_donate_admin', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
		
	}
	public function novo_pricing(){

		$data['titulo'] = $this->input->post('titulo');
		$data['valor'] = $this->input->post('valor');	
		$data['wcoins_qtd'] = $this->input->post('quant_wcoins');	
		$data['premium1'] = $this->input->post('premio1');	
		$data['premium2'] = $this->input->post('premio2');	
		$data['token_pag'] = $this->input->post('token_pagseguro');	
			//CARREGANDO NOSSO MODEL
		$this->load->model('painel/Shop_model', 'shop');
			//PEGA DADOS DO MODEL
		if($data['shop'] = $this->shop->getNovoPricing($data))
		{
			redirect('site/admin/pricing/1');
		}else{
			redirect('site/admin/pricing/2');	
		}
	}

	public function excluir_pricing($id=null){

		$this->load->model('painel/Shop_model', 'shop');

		if($this->shop->getPricingDelete($id))
		{
			redirect('site/admin/pricing/3');
		}else{
			redirect('site/admin/pricing/4');	
		}
	}

	public function donate_atualize($id=null){
		
		$this->load->model('site/Website_model', 'vps');
		$data['vps'] = $this->vps->getConfiguracoes();
			//CARREGANDO NOSSO MODEL
		$this->load->model('painel/Shop_model', 'shop');
			//PEGA DADOS DO MODEL
		$data['shop'] = $this->shop->getShopByID($id);

		$this->load->view('templates/atlans/tema/tpl_header', $data);
		$this->load->view('templates/atlans/tema/tpl_menu');
		$this->load->view('templates/atlans/dashboard_admin/tpl_dashboard_menu_admin');
		$this->load->view('templates/atlans/shop/tpl_dashboard_donate_editar_admin', $data);
		$this->load->view('templates/atlans/tema/tpl_footer', $data);
	}

	public function salvarpricing(){

		$id = $this->input->post('idshop');		
		$data['titulo'] = $this->input->post('titulo');
		$data['valor'] = $this->input->post('valor');	
		$data['wcoins_qtd'] = $this->input->post('quant_wcoins');	
		$data['premium1'] = $this->input->post('premio1');	
		$data['premium2'] = $this->input->post('premio2');	
		$data['token_pag'] = $this->input->post('token_pagseguro');	

		$this->load->model('painel/Shop_model', 'shop');

		if($this->shop->getSavepricing($id, $data))
		{
			redirect('site/admin/pricing/5');
		}else{
			redirect('site/admin/pricing/6');	
		}
	}
}
