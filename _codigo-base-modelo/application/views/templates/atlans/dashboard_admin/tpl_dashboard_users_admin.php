<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row panel-body-divided">
                                <div class="card-body">
                                    <h4 class="card-title">Usuarios</h4>
                                    <br>
                                    <div class="table-responsive m-t-40">
                                        <table id="myTable" class="table table-bordered table-striped">
                                            <thead>
                                                <tr> 
                                                    <th>Login</th>
                                                    <th>Nome</th>
                                                    <th>Data de cadastro</th>
                                                    <th>Permissão</th>
                                                    <th>Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                foreach ($usuario as $usuarios) {
                                                    ?>
                                                    <tr>
                                                        <td><?= $usuarios->user_nome; ?></td>
                                                        <td><?= $usuarios->nome; ?></td>
                                                        <td><?= $usuarios->data_cadastro; ?></td>
                                                        <?php 
                                                        switch ($usuarios->acess) {
                                                            case '1':
                                                            echo "<td><span class='label label-warning'>JOGADOR</span></td>";
                                                            break;
                                                            case '2':
                                                            echo "<td><span class='label label-success'>GM</span></td>";
                                                            break; 
                                                            case '3':
                                                            echo "<td><span class='label label-danger'>ADMIN</span></td>";
                                                            break;
                                                            default:
                                                            echo "<td><span class='label label-danger'>Error sistema</span></td>";
                                                            break;
                                                        } 
                                                        ?>
                                                        <td>
                                                            <a href="<?= base_url();?>site/admin/atualizar/<?= $usuarios->id ?>" class='btn btn-primary btn-group'>Atualizar</a>
                                                            <a href="<?= base_url();?>site/admin/excluirconta/<?= $usuarios->id ?>" class='btn btn-danger btn-group' onclick="return confirm('Deseja realmente remover este usuario?');">Remover</a>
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
