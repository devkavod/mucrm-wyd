	<body class="home-page">
		<div id="app">
			<header id="main-header">
				<div class="container">
					<div class="row">
						<div class="col">
							<a class="logo" href="<?= base_url();?>">
								<span class="atlantiss-logo1" style="margin-left: -35px;"><img src="<?= base_url();?>assets/images/logo.png"></span>
							</a>
							<div class="others">
								<ul class="menu">
									<li>
										<a href="<?=base_url('web');?>">Home</a>
									</li>
									<li>
										<a href="https://chat.whatsapp.com/KikIOcxnQow8mP0TuCrTWO">Forum</a>
									</li>
									<li>
										<a class="" href="<?=base_url('web/noticias');?>">Noticias</a>
									</li>
									<li>
										<a class="" href="<?=base_url('web/faq');?>">Guia de Drop</a>
									</li>
									<li>
										<a class="" data-toggle="modal" data-target=".modal-download" href="#">Download</a>
									</li>
									<li>
										<a class="" href="<?=base_url('web/ranking');?>">Ranking</a>
									</li>
								</ul>
								<?php if ($this->session->userdata('conectado') == true) {?>
								<div class="dropdown account-trigger">
									<a data-toggle="dropdown" class="dropdown-toggle">
										<img class="rounded" style="width: 40px; height: 40px;" src="<?=base_url();?>/assets/images/default-avatar.png"></span> <?= $this->session->userdata('nome_user'); ?>
									</a> 
									<div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-right">
									<?php if ($this->session->userdata('acess_user') == 3) {?>
										<a href="<?=base_url('site/admin');?>" class="dropdown-item">
											<i class="fas fa-user-shield"></i> Painel Administrativo
										</a> 
										<div class="dropdown-divider">
										</div> 
										<?php } ?>
										<a href="<?=base_url('site/dashboard');?>" class="dropdown-item">
											<i class="fas fa-cogs"></i> Minha Conta
										</a> 
										<div class="dropdown-divider">
										</div> 
										<a href="<?=base_url('site/dashboard/logout');?>" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Desconectar
										</a>
									</div>
								</div>
								<?php }else{ ?>
								<div class="elements">
									<a data-toggle="modal" data-target="#ExemploModalCentralizado" class="btn btn-outline-brown">
										Painel de Controle
									</a>
									<span>ou</span>
									<button class="btn btn-primary"  data-toggle="modal" data-target=".modal-account-register">
										Criar nova Conta
									</button>
								</div>
							<?php }?>
							</div>
						</div>
					</div>
				</div>
			</header>