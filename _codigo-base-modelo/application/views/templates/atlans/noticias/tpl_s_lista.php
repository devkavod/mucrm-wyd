<div class="box-news" style="background-image: url(<?=base_url('assets/images/download_block_bg.png');?>);">
	<span class="title">Noticias</span>
</div>
<div class="breadcrumbs">
	<div class="container">
		<div class="row">
			<div class="col">
				<ul class="breadcrumbs-list">
					<li>
						<a href="#">W.Y.D ARCH</a>
					</li> 
					<li class="active">
						<a href="#">News</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</div>
<div class="container">
	<div class="row">
		<?php foreach ($noticia as $noticias) { ?>
			<div class="col">			
				<div class="news-list-item">
					<a href="<?=base_url();?>news/<?php echo $noticias->id; ?>" class="news-list-item-cover">
						<img style="width: 245px; height: 185px;" src="<?php echo $noticias->imagem; ?>">
					</a> 
					<div class="news-list-item-content">
						<span class="news-list-item-content-title">
							<a href="<?=base_url('web/news/');?><?php echo $noticias->id; ?>">
								<?php 
								switch ($noticias->categoria) {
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
									echo '<span class="bg-main-4">[PATCH LIST</span>';
									break;
									case '5':
									echo '<span class="bg-main-5">[MANUTENCAO]</span>';
									break;

									default:
									echo '<span class="bg-main-6">ERROR</span>';        
									break;
								} ?>
								<?= $noticias->titulo; ?>
							</a>
						</span> 
						<span class="news-list-item-content-teaser">
							<?php echo 'Clique para ler mais sobre a noticia';?>
						</span> 
						<span class="news-list-item-content-detail">
							<span title="<?= $noticias->data; ?>">
								<i class="fa fa-oclok"></i>
								<?= $noticias->data; ?> Postador: <?= $noticias->postador; ?> 
							</span> 
							<span>

							</span>
						</span>
					</div>
				</div>
			</div>
		<?php }?>
	</div> 
</div>
