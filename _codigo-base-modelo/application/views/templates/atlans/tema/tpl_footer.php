<div class="follower">
	<div class="wrapper">
		<div class="header ml-auto">
			Fique atualizado
			<span class="title">W.Y.D ARCH:</span>
		</div>
		<div class="socials mr-auto">
			<div class="dropdown">
				<a data-toggle="dropdown" class="dropdown-toggle">
					<i class="fab fa-facebook"></i>
				</a>
				<div aria-labelledby="" class="dropdown-menu">
					<a href="https://www.facebook.com/profile.php?id=100078578109715" class="dropdown-item">PAGINA</a>
				</div>
			</div>
			<a href="https://twitter.com/wyd_archer">
				<i class="fab fa-twitter-square"></i>
			</a>
			<a href="https://www.youtube.com/channel/UCNHXQcpamdaqj9xmD6U2w5A">
				<i class="fab fa-youtube"></i>
			</a>
		</div>
	</div>
</div>
<footer>
	<div class="container">
		<div class="row">
			<div class="col-12 col-lg-3 footer-languages">
				<div>
					<button class="btn btn-outline-brown dropdown-toggle d-flex align-items-center" type="button" id="languageMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-flag"></i><img src="" alt="" class="" width="22px" style="margin-right: 10px;" /> Portugues-br
					</button>
					<div class="dropdown-menu" aria-labelledby="languageMenuButton">
						<a class="dropdown-item" href="#">
							<i class="fas fa-flag"></i><img src="" alt="" class="" width="22px" style="margin-right: 10px;" /> Portugues-br
						</a>
					</div>
				</div>
				<br>
				<div>
					<div><strong>© 2020 <?= $vps[0]->titulo; ?></strong></div>
					<div>Todos Direitos reservados</div>
					<div>Platform by: <a href="https://chat.whatsapp.com/KikIOcxnQow8mP0TuCrTWO">Grupo - Whatsap</a></div>
				</div>
			</div>
			<div class="col-12 col-lg-5 footer-menu">
			</div>
			<div class="col-12 col-lg-4 footer-trademark">
				<span class="atlantiss-logo-horizontal"></span>
				"Contato do ADM WHATSAP"<p> +55 1197314-4280
				</div>
			</div>
		</div>
	</footer>
	<!-- Modal register-->
	<div class="modal fade modal-account-register" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<center><h5>Cadastrar nova Conta</h5></center>
				<div><!----> 
					<div class="row justify-content-md-center mt-4 ml-5 mr-5">
						 
							<form method="POST" action="<?= $vps[0]->vps_conexao; ?>/API/api_registrar.php">
								<input type="hidden" name="dir_conta" value="<?= $vps[0]->diretorio_contas; ?>">
								<input type="hidden" name="website" value="<?php echo base_url('web');?>">
								<input type="hidden" name="data_cadastro" value="<?php echo date('d/m/Y : H:i:s');?>">
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Nome</label>
											<input type="text" required="required" name="nome" class="form-control" id="inputEmail4" placeholder="Digite seu nome">
										</div>
									</div>
									<!--/span-->
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Email</label>
											<input type="email" required="required" name="email" class="form-control" id="inputEmail4" placeholder="Digite um email valido">
										</div>
									</div>
									<!--/span-->
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Login</label>
											<input type="text" required="required" minlength="3" name="login" class="form-control" id="inputEmail4" placeholder="Digite seu login">
										</div>
									</div>
									<!--/span-->
								</div>
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Senha</label>
											<input type="password" required="required" maxlength="12" minlength="6" name="senha" class="form-control" id="inputEmail4" placeholder="Digite sua senha">
										</div>
									</div>
									<!--/span-->
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Confirmar Senha</label>
											<input type="password" required="required" maxlength="12" minlength="6" name="confirm_senha" class="form-control" id="inputEmail4" placeholder="Confirmar senha">
										</div>
									</div>
									<!--/span-->
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Indicador <a href="#" title="Para ganhar uma bonificacao do seu indicador digite o email do indicador">(?)</a></label>
											<input type="text" required="required" name="indicador" class="form-control" id="inputEmail4" placeholder="Digite o email do Indicador">
										</div>
									</div>
									<!--/span-->
								</div>     
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Data de nascimento</label>
											<input type="date" required="required" name="data_nasc" class="form-control" id="inputEmail4" placeholder="Digite seu nome">
										</div>
									</div>									
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Nick Ingame</label>
											<input type="text" required="required" name="nick" class="form-control" id="inputEmail4" minlength="4" maxlength="6" minlength="6" placeholder="Digite seu nick do jogo">
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label class="control-label">Sexo</label>
											<select required="required" id="inputState" name="sexo" class="form-control">
												<option value="">Selecione uma opção</option>
												<option value="1">Masculino</option>
												<option value="2">Feminino</option>
											</select>
										</div>										
									</div>
									<br>
									<div class="col-md-4">
										<div class="form-group">
											<div class="checkbox checkbox-success">
												<input id="checkbox1" required="" type="checkbox">
												<label for="checkbox1"> Aceito todos os Termos </label>
											</div>
										</div>
										<!--/span-->
									</div>                     

								</div>
								<div class="modal-footer">
									<button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> Cadastrar</button>
								</form>
								<button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
							</div>
						 
					</div>
				</div>
			</div>

			<br><br>

		</div>
	</div>
</div>
</div> <!----> 
</div>
</div>
</div>
<!-- Final do modal register-->
<!-- Modal Login -->
<div class="modal fade" id="ExemploModalCentralizado" tabindex="-1" role="dialog" aria-labelledby="TituloModalCentralizado" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row mt-1">
					<div class="col">
						<center><h5>Painel de Controle</h5></center>
					</div>
				</div>
				<div class="row justify-content-md-center mt-3">
					<div class="col-md-8 col-12">
						<form class="form-horizontal form-material" id="loginform" method="POST" action="<?= base_url();?>site/account/auth">
							<div class="form-row">
								<label for="checkbox1"> Login </label>
								<input type="text" name="usuario" required="" placeholder="Digite seu Login" class="form-control"> 
							</div> 
							<div class="form-row mt-2">
								<label for="checkbox1"> Senha </label>
								<input type="password"  name="senha" required="" placeholder="Digite sua Senha" class="form-control"> 
							</div> 
							 
							<div class="form-row mt-4 justify-content-center">
								<button type="submit" class="btn btn-yellow">
									Logar
								</button>
							</div> 
						</form>
					</div>
				</div> 
				<div class="row mt-3">
					<div class="col">
						<div class="row">
							<div class="col">
								<hr class="divider">
							</div>
						</div> 
						 
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- Final do Login -->
<div class="modal  modal-download" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<h4 class="mb-0">
				
				<span class="text-main-1"><center>Download do</span> Cliente</center></h4>
				<div class="nk-gap-1"></div>
				<br>
				<br>
				<center>
					<?php if($vps[0]->download_mega == "#"){

					}else{ ?>
						<a href="<?= $vps[0]->download_mega;?>" target=“_blank”><img style="width: 50px; height: 50px;" src="<?= base_url()?>assets/images/mega.png"></a>
						
					<?php } ?>
					<?php if($vps[0]->download_media == "#"){

					}else{ ?>
						<a href="<?= $vps[0]->download_media;?>" target=“_blank”><img style="width: 50px; height: 50px;" src="<?= base_url()?>assets/images/mediafire.png"></a>
					<?php } ?>
					<?php if($vps[0]->download_4shared == "#"){

					}else{?>
						<a href="<?= $vps[0]->download_4shared;?>" target=“_blank”><img style="width: 50px; height: 50px;" src="<?= base_url()?>assets/images/4shared.png"></a>
					<?php } ?>
					
					<br>
					<br>
					Escolha uma das duas Opçãos para Download Mega = JOGO. / 4Shared = Emblemas de guilds
					<br>
					<br>
				</center>
			</div>
		</div>
	</div>
</div>

</div>
<script src="<?= base_url();?>assets/js/web.js?id=700b53f8becf9f6dbbd2"></script>
<script src="<?= base_url();?>assets/js/jquery.dataTables.min.js"></script>
<!-- start - This is for export functionality only -->
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<!-- end - This is for export functionality only -->


</body>
</html>
