<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row panel-body-divided">
                                <div class="card-body">
                                    <h4 class="card-title">Pricing</h4>
                                    <h6 class="card-subtitle">Adicionar, Alterar e remover Pricing donate</h6>
                                    <br>
                                    <button alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class='btn btn-success btn-group model_img img-responsive'>Novo Pricing</button>
                                    <br> <br>
                                    <div class="table-responsive m-t-40">
                                        <table id="myTable" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Titulo</th>
                                                    <th>Valor</th>
                                                    <th>Quantidade ARCH COINS</th>
                                                    <th>Token Pagseguro</th>
                                                    <th>Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                foreach ($shop as $shops) {
                                                    ?>
                                                    <tr>
                                                        <td><?= $shops->id; ?></td>
                                                        <td><?= $shops->titulo; ?></td>
                                                        <td><?= $shops->valor; ?></td>
                                                        <td><?= $shops->wcoins_qtd; ?></td>
                                                        <td><?= $shops->token_pag; ?></td>
                                                        <td>
                                                            <a href="<?= base_url();?>site/admin/donate_atualize/<?= $shops->id; ?>" class='btn btn-success btn-group'>Atualizar</a>
                                                            <a href="<?= base_url();?>site/admin/excluir_pricing/<?= $shops->id; ?>" class='btn btn-danger btn-group' onclick="return confirm('Deseja realmente remover?');">Remover</a>
                                                        </td>

                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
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
<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Novo Pacote</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <form method="POST" action="<?=base_url()?>site/admin/novo_pricing">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Titulo</label>
                                <input type="text" required="required" name="titulo" class="form-control" id="inputEmail4" placeholder="Titulo">
                            </div>
                        </div>
                        <!--/span-->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Valor</label>
                                <input type="number" required="required" name="valor" class="form-control" id="inputEmail4" placeholder="Valor R$">
                            </div>
                        </div>
                        <!--/span-->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Quantidade  COINS</label>
                                <input type="number" required="required" name="quant_wcoins" class="form-control" id="inputEmail4" placeholder="Quantidade WCOINS">
                            </div>
                        </div>
                        <!--/span-->
                    </div>
                    <!--/row-->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Premio 1</label>
                                <input type="text" required="required" name="premio1" class="form-control" id="inputEmail4" placeholder="Descreva oque ira ganhar">
                            </div>
                        </div>
                        <!--/span-->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Premio 2</label>
                                <input type="text" required="required" name="premio2" class="form-control" id="inputEmail4" placeholder="Descreva oque ira ganhar">
                            </div>
                        </div>
                        <!--/span-->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Token PagSeguro</label>
                                <input type="text" required="required" name="token_pagseguro" class="form-control" id="inputEmail4" placeholder="Token Pagseguro">
                            </div>
                        </div>
                        <!--/span-->
                    </div>
                    <!--/row-->
                    
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success waves-effect waves-light">Salvar</button>
                </form>
                <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
