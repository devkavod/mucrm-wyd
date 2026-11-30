<div class="container">
	<div class="row home-header justify-content-between align-items-center">
		<div class="last-news col-lg-6 col-sm-12">
			<a class="title"><?= $vps[0]->titulo; ?></a>
			<span class="content">
				<iframe width="560" height="315" src="https://www.youtube.com/embed/<?= $vps[0]->link_youtube; ?>" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
			</span>
		</div>
		<div class="realm-info col-lg-6 col-sm-12">
			<div class="realm ">
				<div class="info">
					<div class="realm_name">
						Canal 1
					</div>
					<div class="realm_status">
						<span class="realm_status_uptime">Status: </span>
						<span>Online</span>

					</div>
				</div>
				 
				<div class="fractions">
					<span class="icon_ally"></span>
					<?php 
					$query = $this->db->query('SELECT * FROM ranking where reino = 7');
					?>
					<span><?php echo $query->num_rows();?>%</span>
					<?php 
					$query = $this->db->query('SELECT * FROM ranking where reino = 8');
					?>
					<span><?php echo $query->num_rows();?>%</span>
					<span class="icon_horde"></span>
				</div>
			</div>
			<div class="realm ">
				<div class="info">
					<div class="realm_name">
						Próxima Manutenção
					</div>
					<div class="realm_status">
						<span class="realm_status_uptime"><?= $vps[0]->manutencao_age; ?> </span>
					</div>
				</div>
				<div class="players">
					<span class="realm_status_uptime">Time Server: </span>
					<span><?php echo date('d/m/Y -H:i:s')?></span>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<?php 
		foreach ($noticia as $noticias) {
			?>
			<div class="col-lg-4 col-sm-12">
				<a href="<?=base_url()?>web/news/<?php echo $noticias->id; ?>" class="last-news-item" style="background-image: url('<?php echo $noticias->imagem; ?>');">
					<span>
						<span class="info">
							<span class="date">
								Postado por: <?= $noticias->postador; ?> Data: <?= $noticias->data; ?>
							</span>
						</span>
						<span class="title">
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
								echo '<span class="bg-main-4">[PATCH LIST]</span>';
								break;
								case '5':
								echo '<span class="bg-main-5">[MANUTENCAO]</span>';
								break;

								default:
								echo '<span class="bg-main-6">ERROR</span>';        
								break;
							} ?>
							<?php echo $noticias->titulo; ?>
						</span>
					</span>
				</a>
			</div>
		<?php } ?>
	</div>
</div>
<div class="home-connection-guide">
	<div class="container">
		<div class="row">
			<div class="col col-stone">
				<div class="row align-items-center">
					<div class="d-flex home-connection-guide-play">
						<span class="home-connection-guide-play-title">
							Sobrecarregado? <span>Acesse nosso forum</span>
						</span>
						<a target="_blank" class="home-connection-guide-play-trigger"  href="https://www.tiktok.com/@wydarch"></a> 
					</div>
					<div class="d-flex home-connection-guide-info ">
						<span class="home-connection-guide-info-board">
							<span class="oi" data-glyph="chat"></span>
							<a target="_blank"  href="https://chat.whatsapp.com/KikIOcxnQow8mP0TuCrTWO">
								Como Jogar <span class="oi" data-glyph="external-link"></span>
							</a>
						</span>
						<span class="home-connection-guide-info-realmlist">
							<span>Tutorias</span>
							<span>https://chat.whatsapp.com/KikIOcxnQow8mP0TuCrTWO</span>
						</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>  