<meta http-equiv="refresh" content="5" />
<div class="box-news" style="background-image: url(<?=base_url(' ');?>);">
    <span class="title">Ranking</span>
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
                        <a href="#">Ranking</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="row mt-3 mb-3">
        <div class="col">
            <div class="banlist-account-status ">
                <span class="icon">
                    <i class="fas fa-check-circle"></i>
                </span> 
                <span class="info">Ranking atualiza a cada 10 Segundos caso não esteja no rank dê personagem para atualizar. </span>
            </div>
        </div>
    </div> 
    <div class="row mt-4 mb-4">
        <div class="col">
            <div>
                <div class="row mt-4 mb-4">
                    
                </div> 
                <div class="row mt-5 mb-5">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <table class="table table-striped table-banlist">
                                    <thead>
                                        <tr>
                                            <th><center>Score</center></th>
                                            <th><center>Nome</center></th>
                                            <th><center>Classe</center></th>
                                            <th><center>Evolução</center></th>
                                            <th><center>Reino</center></th> 
                                            <th><center>Level</center></th>
                                        </tr>
                                    </thead> 
                                    <tbody>
                                        <?php 
                                        foreach ($ranking_user as $ranking_users) {
                                           ?>
                                           <tr>
                                            <td><center><?= $ranking_users->id_rank; ?></center></td>
                                            <td><center><?= $ranking_users->nome; ?></center></td>
                                            <?php
                                            switch ($ranking_users->classe) {
                                                case '0':
                                                echo '<td class="nk-widget-match-center"><center><img style="width: 30px; height: 30px;" src="'.base_url().'assets/images/classes/TK.gif"></center></td>';
                                                break;
                                                case '1':
                                                echo '<td class="nk-widget-match-center"><center><img style="width: 30px; height: 30px;" src="'.base_url().'assets/images/classes/FM.gif"></center></td>';
                                                break;
                                                case '2':
                                                echo '<td class="nk-widget-match-center"><center><img style="width: 30px; height: 30px;" src="'.base_url().'assets/images/classes/BM.gif"></center></td>';
                                                break;
                                                case '3':
                                                echo '<td class="nk-widget-match-center"><center><img style="width: 30px; height: 30px;" src="'.base_url().'assets/images/classes/HT.gif"></center></td>';
                                                break;
                                                default:
                                                echo '<center><td>-error casse-</td></center>';
                                                break;
                                            }

                                            switch ($ranking_users->evolucao) {
                                                case '1':
                                                echo '<td><center>[M]</center></td>';
                                                break;
                                                case '2':
                                                echo '<td><center>[A]</center></td>';
                                                break;
                                                case '3':
                                                echo '<td><center>[C]</center></td>';
                                                break;
                                                case '4':
                                                echo '<td><center>[SC]</center></td>';
                                                break;
                                                case '5':
                                                echo '<td><center>[HC]</center></td>';
                                                break;

                                                default:
                                                echo '<center><td>-error evolucao-</td></center>';
                                                break;
                                            }

                                            switch ($ranking_users->reino) {
                                                case '0':
                                                echo '<td><center><img style="width: 30px; height: 30px;" src="'.base_url().'assets/images/capas/SEMCAPA.gif"></td>';
                                                break;
                                                case '7':
                                                echo '<td><center><img style="width: 30px; height: 30px;" src="'.base_url().'assets/images/capas/BLUE.gif"></td>';
                                                break;
                                                case '8':
                                                echo '<td><center><img style="width: 30px; height: 30px;" src="'.base_url().'assets/images/capas/RED.gif"></td>';
                                                break;
                                                default:
                                                echo '<center><td>-error capa-</td></center>';
                                                break;
                                            }
                                            if ($ranking_users->guild == 'noguild') {
                                                echo '<td><center>SEM GUILD</center></td>';
                                            }else{
                                                ?>
                                                
                                            <?php }?>
                                            <td><center><?= $ranking_users->level +1 ?></center></td></td>
                                        </tr>

                                    <?php }?>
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
