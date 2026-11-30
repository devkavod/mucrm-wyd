
<div class="col-12 col-lg-9">
	<div class="row">
		<div class="col">
			<div><div class="panel">
				<div class="panel-body">
					<div class="row panel-body-divided">
						<div class="col-12 col-lg-5 d-flex align-items-center text-center">
							<span class="d-block">
								<i class="fa fa-user-circle icon-left mb-3"></i> 
								<h4 class="mb-3 text-white">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;">Informação da conta</font>
									</font>
								</h4>
								<font style="vertical-align: inherit;">
									<font style="vertical-align: inherit;">
										Nesta seção, você encontrará informações básicas sobre sua conta.
									</font>
								</font>
							</span>
						</div> 
						<div class="col-12 col-lg-7">
							<div class="row">
								<div class="col-6 text-right font-weight-bold">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;">Login da conta</font>
									</font>
								</div> 
								<div class="col-6">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;"><?= $this->session->userdata('login_user'); ?></font>
									</font>
								</div>
							</div> 
							<div class="row mt-1">
								<div class="col-6 text-right font-weight-bold">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;">Endereço de email atribuído</font>
									</font>
								</div> 
								<div class="col-6">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;"><?= $this->session->userdata('email_user'); ?></font>
									</font>
								</div>
							</div> 
							<div class="row mt-1">
								<div class="col-6 text-right font-weight-bold">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;">Mostrar nome</font>
									</font>
								</div> 
								<div class="col-6">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;"><?= $usuario[0]->nome; ?></font>
									</font>
								</div>
							</div> 
							<div class="row mt-1">
								<div class="col-6 text-right font-weight-bold">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;">Data de cadastro</font>
									</font>
								</div> 
								<div class="col-6">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;"><?= $this->session->userdata('data_cad_user'); ?></font>
									</font>
								</div>
							</div> 
							<div class="row mt-1">
								<div class="col-6 text-right font-weight-bold">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;">Último endereço IP</font>
									</font>
								</div> 
								<div class="col-6">
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;">----</font>
									</font>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div> 
			<div>
				<div class="panel mt-4">
					<div class="panel-body">
						<div class="row panel-body-divided">
							<div class="col-12 col-lg-5 d-flex align-items-center text-center">
								<span>
									<i class="fa fa-font icon-left mb-3"></i> 
									<h4 class="mb-3 text-white">
										<font style="vertical-align: inherit;">
											<font style="vertical-align: inherit;">Alterar seu nome de exibição</font>
										</font>
									</h4>
									<font style="vertical-align: inherit;">
										<font style="vertical-align: inherit;">
											Altere o seu nome de exibição, que será visível para outras pessoas no site, fóruns e outras seções da plataforma W.Y.D ARCH.
										</font>
									</font>
								</span>
							</div> 
							<div class="col-12 col-lg-7 pl-5">
								<form class="form-horizontal form-material" id="loginform" method="POST" action="<?= base_url();?>site/dashboard/alterarname">
								<div class="form-row mb-4">
									<input type="hidden" id="idusuario" name="idusuario" value="<?= $usuario[0]->id; ?>">
									<input type="text" name="nome" required="" value="<?= $usuario[0]->nome; ?>" class="form-control"> 
								</div> 
								<div class="form-row mb-2">
									<button type="submit" class="btn btn-yellow">Alterar Nome</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>