<div class="box-news" style="background-image: url(<?=base_url('assets/images/download_block_bg.png');?>);">
	<span class="title"> 
		<?php 
		switch ($noticia[0]->categoria) {
			case '1':
			echo '<span class="bg-main-1">[NOTICIA]</span>';
			break;
			case '2':
			echo '<span class="bg-main-2">[EVENTO]</span>';
			break;
			case '3':
			echo '<span class="bg-main-3">[UPDATE]</span>';
			break;
			case '4':
			echo '<span class="bg-main-4">[PATCH LIST]</span>';
			break;
			case '5':
			echo '<span class="bg-main-5">[MANUTENCAO]</span>';
			break;

			default:
			echo '<span class="bg-main-6">ERROR</span>';        
			break;
		} ?>
		<?= $noticia[0]->titulo; ?>
	</span>
</div>
<div class="breadcrumbs">
	<div class="container">
		<div class="row">
			<div class="col">
				<ul class="breadcrumbs-list">
					<li>
						<a href="#"></a>
						<a href="#"></a>
					</li> 
					<li class="">
						<a href="#">News</a>
					</li>
					<li class="active">
						<a href="#">
							<?php 
							switch ($noticia[0]->categoria) {
								case '1':
								echo '<span class="bg-main-1">[NOTICIA]</span>';
								break;
								case '2':
								echo '<span class="bg-main-2">[EVENTO]</span>';
								break;
								case '3':
								echo '<span class="bg-main-3">[UPDATE]</span>';
								break;
								case '4':
								echo '<span class="bg-main-4">[PATCH LIST]</span>';
								break;
								case '5':
								echo '<span class="bg-main-5">[MANUTENCAO]</span>';
								break;

								default:
								echo '<span class="bg-main-6">ERROR</span>';        
								break;
							} ?>
							<?= $noticia[0]->titulo; ?></a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<div class="row">
			<div class="col col-lg-12">
				<div class="news-header">
					<div class="info">
						<span title="<?= $noticia[0]->data; ?>">
							<i class="far fa-clock"> </i>
							<?= $noticia[0]->data; ?>
						</span> 
						<span>
							<i class="fas fa-database"> </i> 
							Categoria:
							<a href="#" class="realm-name text-yellow">
								<span>
									<?php 
									switch ($noticia[0]->categoria) {
										case '1':
										echo '<span class="bg-main-1">[NOTICIA]</span>';
										break;
										case '2':
										echo '<span class="bg-main-2">[EVENTO]</span>';
										break;
										case '3':
										echo '<span class="bg-main-3">[UPDATE]</span>';
										break;
										case '4':
										echo '<span class="bg-main-4">[PATCH LIST]</span>';
										break;
										case '5':
										echo '<span class="bg-main-5">[MANUTENCAO]</span>';
										break;

										default:
										echo '<span class="bg-main-6">ERROR</span>';        
										break;
									} ?>
								</span>
							</a>
						</span>
						<span>
							<i class="fas fa-user"> </i>
							Postador:
							<a href="#" class="realm-name text-yellow">
								<span><?= $noticia[0]->postador; ?></span>
							</a>
						</span>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<div class="row">
			<div class="col col-lg-10 ml-auto mr-auto">
				<div class="news-content fr-view">
					<?= $noticia[0]->texto; ?>
				</div>
			</div>
		</div>
	</div>