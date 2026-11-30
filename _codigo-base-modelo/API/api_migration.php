<?php
require_once("BD/conexao.php");
session_start();

date_default_timezone_set("America/Santiago");

$img = "http://www.arteshowestruturas.com.br/wp-content/uploads/sites/699/2017/01/SEM-IMAGEM.jpg";
$date = date('d/m/Y - H:i:s');


$login = $_GET['login'];
$emailpost = $_POST['email'];
$dir = substr("$login",0,1);

$handle = fopen('C:\\Users\\Administrator\\Desktop\\Release\\DataServer\\account'.$dir.'\\'.$login.'', 'r');
if($handle)
{
  $buffer = fgets($handle, 4096);


               //Separa os dados aqui
    $user = preg_replace('/[^[:alpha:][:alnum:]@-_]/', '',substr($buffer, 0, 8));
    $senha = preg_replace('/[^[:alpha:][:alnum:]@-_]/', '',substr($buffer, 8, 25));
    $email = preg_replace('/[^[:alpha:][:alnum:]@-_]/', '',substr($buffer, 26, 59));


    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password1);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql ="INSERT INTO `users` (`id`, `nome`, `nick`, `user_nome`, `email`, `data_nascimento`, `sexo`, `pass`, `pw2`, `phone`, `acess`, `status`, `indicador`, `image`, `data_cadastro`, `endereco`, `cep`, `cidade`, `codigo`, `cshop`, `status_perfil`) VALUES (NULL, '$user', '$user', '$user', '$user@hotmail.com', '0', '0', '".md5($senha)."', '$senha', '0', '1', '1', '0', '$img', '$date', '0', '0', '0', '0', '0', '0')";
        $conn->exec($sql);
        echo '
        <script type="text/javascript">

        alert("Cadastrado com Sucesso.");

        </script>
        ';
      }
      catch(PDOException $e)
      {
        echo $sql . "<br>" . $e->getMessage();
      }

      $conn = null;


  fclose($handle);
}


?>