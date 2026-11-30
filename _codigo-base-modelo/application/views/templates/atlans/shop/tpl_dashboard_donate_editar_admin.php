<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row panel-body-divided">
                                <div class="card-body">
                                    <form method="POST" action="<?= base_url();?>site/admin/salvarpricing">
                                        <input type="hidden" id="idshop" name="idshop" value="<?= $shop[0]->id; ?>"> 
                                        <div class="form-body">
                                            <div class="row p-t-20">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Titulo</label>
                                                        <input type="text" required="required" name="titulo" class="form-control" id="inputEmail4" placeholder="Titulo" value="<?= $shop[0]->titulo; ?>">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Valor</label>
                                                        <input type="text" required="required" name="valor" class="form-control" id="inputEmail4" placeholder="Valor R$" value="<?= $shop[0]->valor; ?>">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Quantidade  COINS</label>
                                                        <input type="number" required="required" name="quant_wcoins" class="form-control" id="inputEmail4" placeholder="Quantidade WCOINS" value="<?= $shop[0]->wcoins_qtd; ?>">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Premio 1</label>
                                                        <input type="text" required="required" name="premio1" class="form-control" id="inputEmail4" placeholder="Descreva oque ira ganhar" value="<?= $shop[0]->premium1; ?>">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Premio 2</label>
                                                        <input type="text" required="required" name="premio2" class="form-control" id="inputEmail4" placeholder="Descreva oque ira ganhar" value="<?= $shop[0]->premium2; ?>">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label">Token PagSeguro</label>
                                                        <input type="text" required="required" name="token_pagseguro" class="form-control" id="inputEmail4" placeholder="Token Pagseguro" value="<?= $shop[0]->token_pag; ?>">
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="form-actions">
                                                <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> Salvar</button>
                                                <a href="<?=base_url();?>site/admin/pricing" type="button" class="btn btn-inverse">Voltar</a>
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
