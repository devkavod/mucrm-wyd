<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row panel-body-divided">
                                <div class="card-body">
                                    <form method="POST" action="<?= base_url();?>site/admin/salvarconta">
                                        <input type="hidden" id="idusuario" name="idusuario" value="<?= $usuario[0]->id; ?>"> 
                                        <div class="form-body">
                                            <div class="row p-t-20">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Nome</label>
                                                        <input type="text" required="required" value="<?= $usuario[0]->nome; ?>" name="nome" class="form-control" placeholder="Nome Completo">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group has-success">
                                                        <label class="control-label">Email</label>
                                                        <input type="email" required="required" readonly="readonly" value="<?= $usuario[0]->email; ?>" name="email" class="form-control" id="inputEmail4" placeholder="Email">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group has-success">
                                                        <label class="control-label">Login</label>
                                                        <input type="text" required="required" readonly="readonly" value="<?= $usuario[0]->user_nome; ?>" name="login" class="form-control" id="inputEmail4" placeholder="Login">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group has-success">
                                                        <label class="control-label">Senha</label>
                                                        <input type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#exampleModal" value="Alterar Senha">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Data de Nascimento</label>
                                                        <input type="date" required="required" value="<?= $usuario[0]->data_nascimento; ?>" name="data_nasc" class="form-control" id="inputEmail4" placeholder="Data de Nascimento">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Codigo Secreto</label>
                                                        <input type="number" required="required" name="codigo_secreto" value="<?= $usuario[0]->codigo; ?>" class="form-control" id="inputEmail4" placeholder="Codigo Secreto">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Nick</label>
                                                        <input type="text" required="required" value="<?= $usuario[0]->nick; ?>" name="nick" class="form-control" id="inputEmail4" placeholder="Nick Ingame">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Sexo</label>
                                                        <select required="required" id="inputState" name="sexo" class="form-control">
                                                            <option value="1" <?= $usuario[0]->sexo==1?' selected ':''; ?>>Masculino</option>
                                                            <option value="2" <?= $usuario[0]->sexo==2?' selected ':''; ?>>Feminino</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Indicador</label>
                                                        <input type="text" name="indicador" readonly="readonly" value="<?= $usuario[0]->indicador; ?>" class="form-control">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Telefone</label>
                                                        <input type="text" required="required" value="<?= $usuario[0]->phone; ?>" name="telefone" class="form-control" id="inputEmail4" placeholder="Telefone para contato">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Cash</label>
                                                        <input type="number" required="required" value="<?= $usuario[0]->cshop; ?>" name="cash" class="form-control" id="inputEmail4" placeholder="Cash Ingame">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Status</label>
                                                        <select required="required" id="inputState" name="status" class="form-control">
                                                            <option value="0" <?= $usuario[0]->status==0?' selected ':''; ?>>Aguardando Ativação</option>
                                                            <option value="1" <?= $usuario[0]->status==1?' selected ':''; ?>>Ativo</option>
                                                            <option value='2' <?= $usuario[0]->status==2?' selected ':''; ?>>Banido</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Permissao</label>
                                                        <select required="required" id="inputState" name="acess" class="form-control">
                                                            <option value="1" <?= $usuario[0]->acess==1?' selected ':''; ?>>Jogador</option>
                                                            <option value="2" <?= $usuario[0]->acess==2?' selected ':''; ?>>Game Master</option>
                                                            <option value='3' <?= $usuario[0]->acess==3?' selected ':''; ?>>Administrador</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Imagem</label>
                                                        <input type="text" required="required" value="<?= $usuario[0]->image; ?>" name="image" class="form-control" id="inputEmail4" placeholder="Imagem do Perfil">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Data de Cadastro</label>
                                                        <input type="text" readonly="readonly" value="<?= $usuario[0]->data_cadastro; ?>" name="data_cadastro" class="form-control" id="inputEmail4">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="form-actions">
                                                <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> Salvar</button>
                                                <a href="<?=base_url();?>administrador/usuarios" type="button" class="btn btn-inverse">Voltar</a>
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
</div>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel">Atualizar Senha</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
      </button>
  </div>
  <div class="modal-body">
    <form method="POST" action="<?= $vps[0]->vps_conexao; ?>/API/api_newpassord.php">
        <input type="hidden" id="idusuario" name="idusuario" value="<?= $usuario[0]->id; ?>">
        <input type="hidden" id="userid" name="userid" value="<?= $this->session->userdata('login_user'); ?>"> 
        <input type="hidden" name="dir_conta" value="<?= $vps[0]->diretorio_contas; ?>">
        <input type="hidden" name="website" value="<?php echo base_url('site/admin/users');?>">
        <div class="row">
            <div class="col-md-12 form-group">
                <label for="senha_antiga">Senha Antiga:</label>
                <input type="password" maxlength="12" minlength="4" placeholder="Digite sua senha antiga" required="" name="password" id="senha_antiga" class="form-control">
            </div>
            <div class="col-md-12 form-group">
                <label for="senha_nova">Nova Senha:</label>
                <input type="password" required="" maxlength="12" minlength="4" placeholder="Digite sua nova senha" name="newpass" id="password" class="form-control">
            </div>
            <div class="col-md-12 form-group">
                <label for="senha_confirmar">Confirmar Senha:</label>
                <input type="password" required="" maxlength="12" minlength="4" placeholder="Confirme a sua nova senha" name="senha_confirmar" id="confirm_password" class="form-control">
            </div>
            <div class="col-md-12 form-group">
                <div id="divcheck"></div>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
        <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
</form>
</div>
</div>
</div>

<script>
    var password = document.getElementById("password")
    , confirm_password = document.getElementById("confirm_password");

    function validatePassword(){
      if(password.value != confirm_password.value) {
        confirm_password.setCustomValidity("Senhas nao conferem!");
    } else {
        confirm_password.setCustomValidity('');
    }
}

password.onchange = validatePassword;
confirm_password.onkeyup = validatePassword;

</script>

