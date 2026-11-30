<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="card-body">
                                <div class="row panel-body-divided">
                                 <form class="form-horizontal" method="POST" action="<?= base_url();?>site/admin/salvarconfig">
                                    <input type="hidden" id="idconfig" name="idconfig" value="<?= $configuracao[0]->id; ?>"> 
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="m-t-20">Tutulo do servidor</label>
                                            <input type="text" required="required" value="<?= $configuracao[0]->titulo; ?>" name="titulo" class="form-control" placeholder="Titulo do servidor"> 

                                            <label class="m-t-40">Email de Suporte</label>
                                            <input type="email" value="<?= $configuracao[0]->email_suporte; ?>" required="required" name="email_suporte" class="form-control" id="inputEmail4" placeholder="Email para suporte">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="m-t-20">LogoTipo</label>
                                            <input type="text" value="<?= $configuracao[0]->logotipo; ?>" required="required" name="logotipo" class="form-control" id="inputEmail4" placeholder="Email para suporte">

                                            <label class="m-t-40">Proxima Manutenção</label>
                                            <input type="text" value="<?= $configuracao[0]->manutencao_age; ?>" required="required" name="manutencao" class="form-control" placeholder="set min date" id="min-date">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="m-t-20">Status Cadastro</label>
                                            <select required="required" id="inputState" name="cadastro" class="form-control">
                                                <option value="1" <?= $configuracao[0]->cadastro==1?' selected ':''; ?>>Ativo</option>
                                                <option value="0" <?= $configuracao[0]->cadastro==0?' selected ':''; ?>>Inativo</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="m-t-20">Site Status</label>
                                            <select required="required" id="inputState" name="site" class="form-control">
                                                <option value="1" <?= $configuracao[0]->site==1?' selected ':''; ?>>Ativo</option>
                                                <option value="0" <?= $configuracao[0]->site==0?' selected ':''; ?>>Inativo</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="m-t-20">Download Mega</label>
                                            <input type="text" required="required" name="download_mega" class="form-control" value="<?= $configuracao[0]->download_mega; ?>" id="inputEmail4" placeholder="Link de Download">


                                            <label class="m-t-40">Download MediaFire</label>
                                            <input type="text" required="required" name="download_media" class="form-control" id="inputEmail4" value="<?= $configuracao[0]->download_media; ?>" placeholder="Link de Download">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="m-t-20">Download Direto</label>
                                            <input type="text" required="required" name="download_direto" class="form-control" value="<?= $configuracao[0]->download_direto; ?>" id="inputEmail4" placeholder="Link de Download">


                                            <label class="m-t-40">Download 4shared</label>
                                            <input type="text" required="required" name="download_4shared" class="form-control" value="<?= $configuracao[0]->download_4shared; ?>" id="inputEmail4" placeholder="Link de Download">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="m-t-20">Experiencia do Server</label>
                                            <input type="text" required="required" name="site_exp" class="form-control" value="<?= $configuracao[0]->site_exp; ?>" id="inputEmail4" placeholder="Digite a experiencia do seu servidor exemplo HARD/MEDIO">


                                            <label class="m-t-40">Drop do server</label>
                                            <input type="text" required="required" name="site_drop" class="form-control" id="inputEmail4" value="<?= $configuracao[0]->site_drop; ?>" placeholder="Drop do seu servidor exemplo 100x">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="m-t-20">Maxima Classe</label>
                                            <input type="text" required="required" name="site_classes" class="form-control" value="<?= $configuracao[0]->site_classes; ?>" id="inputEmail4" placeholder="Maxima classe e a ultima classe do seu servidor exemplo: HARDCORE">


                                            <label class="m-t-40">Video do Server</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="ti-youtube"> https://www.youtube.com/embed/</i></span>
                                                </div>
                                                <input type="text" class="form-control" placeholder="4sfas12" aria-label="youtube" name="link_youtube" value="<?= $configuracao[0]->link_youtube; ?>" aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="m-t-20">Diretorio de Contas</label>
                                            <input type="text" value="<?= $configuracao[0]->diretorio_contas; ?>" required="required" name="dir_conta" class="form-control" id="inputEmail4" placeholder="Diretorio de Contas">


                                            <label class="m-t-40">Diretorio do Shop</label>
                                            <input type="text" required="required" value="<?= $configuracao[0]->diretorio_shop; ?>" name="dir_shop" class="form-control" id="inputEmail4" placeholder="Diretorio de Shop">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="m-t-20">Conexao API</label>
                                            <input type="url" value="<?= $configuracao[0]->vps_conexao; ?>" required="required" name="vps_conexao" class="form-control" id="inputEmail4" placeholder="Url do VPS">
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                          <button type="submit" class="btn btn-success">Salvar</button>
                                      </form>
                                      <button type="button" class="btn btn-inverse">Cancelar</button>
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
</div>
</div>
