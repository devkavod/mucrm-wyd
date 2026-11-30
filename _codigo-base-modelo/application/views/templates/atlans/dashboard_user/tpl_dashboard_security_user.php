<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row panel-body-divided">
                                <div class="col-12 col-lg-5 d-flex align-items-center text-center">
                                    <span>
                                        <i class="fa fa-key icon-left mb-3"></i> 
                                        <h4 class="mb-3 text-white">Mudança de senha</h4>
                                        Altere a senha da sua conta atual, lembre-se de nunca passar a sua senha para outra pessoa.
                                    </span>
                                </div> <!----> <!----> 
                                <div class="col-12 col-lg-7 pl-5">
                                   <form method="POST" action="<?= $vps[0]->vps_conexao; ?>/API/api_newpassord.php">
                                    <input type="hidden" id="idusuario" name="idusuario" value="<?= $usuario[0]->id; ?>">
                                    <input type="hidden" id="userid" name="userid" value="<?= $this->session->userdata('login_user'); ?>"> 
                                    <input type="hidden" name="dir_conta" value="<?= $vps[0]->diretorio_contas; ?>">
                                    <input type="hidden" name="website" value="<?php echo base_url('site/dashboard/security');?>">

                                    <div class="form-row">
                                        <label>Senha atual</label> 
                                        <input  type="password" required="" class="form-control" name="password" id="senha_antiga">
                                    </div> 
                                    <div class="form-row mt-3">
                                        <label>Nova senha</label> 
                                        <input type="password" required="" class="form-control" name="newpass" id="password">
                                    </div>
                                    <div class="form-row mt-3">
                                        <label>Confirme a nova senha</label> 
                                        <input type="password" required="" class="form-control" name="senha_confirmar" id="confirm_password">
                                    </div> 
                                    <div class="form-row mt-4">
                                        <button type="submit" class="btn btn-yellow">Alterar Senha</button>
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
