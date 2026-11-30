<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account extends CI_Controller {
	
	public function auth(){ //autencação do usuario
		$usuario = $this->input->post('usuario');
		$password = md5($this->input->post('senha'));
		
		$this->db->where('user_nome', $usuario);
		$this->db->where('pass', $password);
		$this->db->where('status', 1);
		$data['users'] = $this->db->get('users')->result();
		$data['config'] = $this->db->get('config')->result();

		if(count($data['users']) == 1)
		{
			$dados['id_user'] = $data['users'][0]->id;
			$dados['nome_user'] = $data['users'][0]->nome;
			$dados['data_nasc'] = $data['users'][0]->data_nascimento;
			$dados['nick_user'] = $data['users'][0]->nick;
			$dados['login_user'] = $data['users'][0]->user_nome;
			$dados['email_user'] = $data['users'][0]->email;
			$dados['password_user'] = $data['users'][0]->pass;
			$dados['acess_user'] = $data['users'][0]->acess;
			$dados['indicador'] = $data['users'][0]->indicador;
			$dados['phone'] = $data['users'][0]->phone;
			$dados['sexo_user'] = $data['users'][0]->sexo;
			$dados['image_perfil'] = $data['users'][0]->image;
			$dados['cidade_user'] = $data['users'][0]->cidade;
			$dados['data_cad_user'] = $data['users'][0]->data_cadastro;
			$dados['cash_user'] = $data['users'][0]->cshop;
			$dados['codigo'] = $data['users'][0]->codigo;
			$dados['status_user'] = $data['users'][0]->status;

			//parte de configuracoes do sistema
			$dados['titulo'] = $data['config'][0]->titulo;
			$dados['diretorio_contas'] = $data['config'][0]->diretorio_contas;
			$dados['diretorio_shop'] = $data['config'][0]->diretorio_shop;
			$dados['site'] = $data['config'][0]->site;
			$dados['cadastro'] = $data['config'][0]->cadastro;
			$dados['manutencao_age'] = $data['config'][0]->manutencao_age;
			$dados['email_suporte'] = $data['config'][0]->email_suporte;
			//final de configuracoes do sistema 
			//so funcionara no painel
			
			
			$dados['conectado'] = true;
			$this->session->set_userdata($dados); 
			redirect(base_url('web'));
		}else{
			redirect(base_url('web/index/2'));		}
	}

}
