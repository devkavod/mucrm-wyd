<meta http-equiv="refresh" content="604800" />
Ranking de guild atualizado com sucesso<br> Donas das cidades <br>

<?php 
require_once("BD/conexao.php");
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password1);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql ="DELETE FROM `ranking_cidade` WHERE `ranking_cidade`.`id`";
      $conn->exec($sql);
      
      }
    catch(PDOException $e)
      {
      echo $sql . "<br>" . $e->getMessage();
      }
    $data = explode(" ", file_get_contents('C:/Servidor/TMSRV/run/Guild.txt'));
    echo 'ARMIA <img style="width: 30px; height: 30px;" src="https://wydlon.com.br/site/assets/guilds/img_guilds/b010000'.$data[1].'.bmp"> .<br>';
    echo 'NOATUN <img style="width: 30px; height: 30px;" src="https://wydlon.com.br/site/assets/guilds/img_guilds/b010000'.$data[2].'.bmp"> .<br>';
    echo 'ARZRAN <img style="width: 30px; height: 30px;" src="https://wydlon.com.br/site/assets/guilds/img_guilds/b010000'.$data[3].'.bmp"> .<br>';
    echo 'ERION <img style="width: 30px; height: 30px;" src="https://wydlon.com.br/site/assets/guilds/img_guilds/b010000'.$data[4].'.bmp"> .<br>';
    echo 'GELO <img style="width: 30px; height: 30px;" shttps://wydlon.com.br/site/assets/guilds/img_guilds/b010000'.$data[5].'.bmp"> .<br>';
    
    try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password1);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql ="INSERT INTO `ranking_cidade` (`id`, `cidade_armia`, `cidade_noatun`, `cidade_arzan`, `cidade_erion`, `cidade_garden`) VALUES (NULL, '$data[0]', '$data[1]', '$data[2]', '$data[5]','$data[6]')";
      $conn->exec($sql);
      
      }
    catch(PDOException $e)
      {
      echo $sql . "<br>" . $e->getMessage();
      }

$conn = null;


?>
</tbody>
</table>