<div class="col-12 col-lg-9">
	<div class="row">
		<div class="col">
			<div><div class="panel">
				<div class="panel-body">
					<div class="row panel-body-divided">
						<div class="card-body">
							<h4 class="card-title">Noticias</h4>
							
							<button data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive btn btn-success btn-group">Adicionar Noticia</button><br><br>
							<div class="table-responsive m-t-40">
								<table id="myTable" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th>ID</th>
											<th>Titulo</th>
											<th>Categoria</th>
											<th>Data</th>
											<th>Postador</th>
											<th>Opção</th>
										</tr>
									</thead>
									<tbody>
										<?php 
										foreach ($noticia as $noticias) {
											?>
											<tr>
												<td><?= $noticias->id; ?></td>
												<td><?= $noticias->titulo; ?></td>
												<?php 
												switch ($noticias->categoria) {
													case '1':
													echo "<td><span class='label label-danger'>NOTICIAS</span></td>";
													break;
													case '2':
													echo "<td><span class='label label-success'>EVENTOS</span></td>";
													break;
													case '3':
													echo "<td><span class='label label-info'>UPDATE</span>";
													break;
													case '4':
													echo "<td><span class='label label-warning'>PATCH LIST</span></td>";
													break;
													case '5':
													echo "<td><span class='label label-danger'>MANUTENCAO</span></td>";
													break;    
													default:
													echo "<td><span class='label label-danger'>ERROR</span></td>";        
													break;
												} 
												?>
												<td><?= $noticias->data; ?></td>
												<td><?= $noticias->postador; ?></td>
												<td>
													<a href="<?= base_url();?>site/admin/atualizar_noticia/<?= $noticias->id ?>" class='btn btn-success btn-group'>Atualizar</a>
													<a href="<?= base_url();?>site/admin/excluir_noticia/<?= $noticias->id ?>" class='btn btn-danger btn-group' onclick="return confirm('Deseja realmente remover esta noticia?');">Remover</a>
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
				<h4 class="modal-title" id="myLargeModalLabel">Nova noticia</h4>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
			</div>
			<div class="modal-body">
				<form method="POST" action="<?=base_url()?>site/admin/nova_noticia">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label">Imagem</label>
								<input type="url" required="required" name="imagem" class="form-control" id="inputEmail4" placeholder="Url da imagem">
							</div>
						</div>
						<!--/span-->
						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label">Categoria</label>
								<select required="required" id="inputState" name="categoria" class="form-control">
									<option value="1">NOTICIAS</option>
									<option value="2">EVENTOS</option>
									<option value="3">UPDATE</option>
									<option value="4">PATCH LIST</option>
									<option value="5">MANUTENCAO</option>
								</select>
								<small class="form-control-feedback"> Selecione a Categoria Desejada</small>
							</div>
						</div>
						<!--/span-->
						<div class="col-md-12">
							<div class="form-group">
								<label class="control-label">Titulo</label>
								<input type="text" required="required" name="titulo" class="form-control" id="inputEmail4" placeholder="Titulo">
							</div>
						</div>
						<!--/span-->
					</div>
					<!--/row-->
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label class="control-label">Texto</label>
								<textarea name="texto" required="" style="width: 100%" placeholder="digite oque deseja!"></textarea>
							</div>
						</div>
						<!--/span-->
					</div>
					<!--/row-->
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-success waves-effect text-left">Salvar</button>
				</form>
				<button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
                                <!-- /.modal -->
