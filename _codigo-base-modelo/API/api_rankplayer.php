<meta http-equiv="refresh" content="3600" />
Ranking sera atualizado a cada 1 hora

<?php 
require_once("BD/conexao.php");
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password1);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql ="DELETE FROM `ranking` WHERE `ranking`.`id`";
      $conn->exec($sql);
      
      }
    catch(PDOException $e)
      {
      echo $sql . "<br>" . $e->getMessage();
      }
$handle = fopen("C:/Ranking/rankingUser.txt", "r");
if ($handle) {
    $total = 0;
    while (($line = fgets($handle)) !== false) {

        $data = explode(",",$line);

    try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password1);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql ="INSERT INTO `ranking` (`id`, `id_rank`, `nome`, `classe`, `evolucao`, `level`, `guild`, `reino`, `resets`) VALUES (NULL, '$data[0]', '$data[1]', '$data[2]', '$data[3]', '$data[4]', '$data[5]', '$data[6]', '$data[7]')";
      $conn->exec($sql);
      
      }
    catch(PDOException $e)
      {
      echo $sql . "<br>" . $e->getMessage();
      }

$conn = null;

  }
	
  }

    fclose($handle);

?>
</tbody>
</table>