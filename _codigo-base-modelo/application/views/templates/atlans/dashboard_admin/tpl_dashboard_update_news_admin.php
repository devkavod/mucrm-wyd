<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row panel-body-divided">
                                <div class="card-body">
                                    <form method="POST" action="<?= base_url();?>site/admin/salvar_noticia">
                                        <input type="hidden" id="data" name="idnoticia" value="<?= $noticias[0]->id; ?>">
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Imagem</label>
                                                    <input type="url" required="required" name="imagem" value="<?= $noticias[0]->imagem; ?>" class="form-control" placeholder="Imagem de noticia">
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-6">
                                                <div class="form-group has-success">
                                                    <label class="control-label">Categoria</label>
                                                    <select required="required" id="inputState" name="categoria" class="form-control">
                                                        <option value="1" <?= $noticias[0]->categoria==1?' selected ':''; ?>>NOTICIAS</option>
                                                        <option value="2" <?= $noticias[0]->categoria==2?' selected ':''; ?>>EVENTOS</option>
                                                        <option value="3" <?= $noticias[0]->categoria==3?' selected ':''; ?>>UPDATE</option>
                                                        <option value="4" <?= $noticias[0]->categoria==4?' selected ':''; ?>>PATCH LIST</option>
                                                        <option value="5" <?= $noticias[0]->categoria==5?' selected ':''; ?>>MANUTENCAO</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-12">
                                                <div class="form-group has-success">
                                                    <label class="control-label">Titulo</label>
                                                    <input type="text" name="titulo" required="required" value="<?= $noticias[0]->titulo; ?>" class="form-control" id="inputEmail4" placeholder="Login">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                   <textarea  style="width: 100%" name="texto" required="" placeholder="digite oque deseja!"><?= $noticias[0]->texto; ?></textarea>
                                               </div>
                                           </div>

                                           <div class="form-actions" style="margin-left: 15px;">
                                            <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> Salvar</button>
                                            <a href="<?=base_url();?>painel/suporte/todos" type="button" class="btn btn-inverse">Voltar</a>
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
