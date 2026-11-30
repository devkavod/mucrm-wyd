<?php
require_once("BD/conexao.php");
session_start();
$nome = preg_replace('/[^[:alpha:][:alnum:]_]/', '', $_POST['nome']);
$email = preg_replace('/[^[:alpha:][:alnum:]@_]/', '', $_POST['email']);
$login = preg_replace('/[^[:alpha:][:alnum:]_]/', '', $_POST['login']);
$senha = preg_replace('/[^[:alpha:][:alnum:]_]/', '', $_POST['senha']);
@$indicador = preg_replace('/[^[:alpha:][:alnum:]_]/', '', $_POST['indicador']);
$data_nasc = preg_replace('/[^[:alpha:][:alnum:]_]/', '', $_POST['data_nasc']);
$data_cadastro = filter_var($_POST['data_cadastro']);
//$cod_secreto = preg_replace('/[^[:alpha:][:alnum:]_]/', '',$_POST['cod_secreto']);
$redirect = filter_var($_POST['website']);
$nick = preg_replace('/[^[:alpha:][:alnum:]_]/', '', $_POST['nick']);
$sexo = preg_replace('/[^[:alpha:][:alnum:]_]/', '', $_POST['sexo']);
$img = "http://www.arteshowestruturas.com.br/wp-content/uploads/sites/699/2017/01/SEM-IMAGEM.jpg";
$userid = trim($_POST['login']);
$password = @trim($_POST['senha']);
$initial = substr($userid, 0, 1);
$userlenght = strlen($userid);
$passlenght = strlen($password);
$loc = "C:\\Users\\Administrador\\Desktop\\Release\\DBSrv\\run\\account";
if (preg_match('/[^a-zA-Z0-9]/', $userid)) {
  echo '<script type="text/javascript">
  alert("Seu login so pode ter caracteres,a-z,A-Z ");
  window.location="' . $redirect . '";
  </script>';
}
if (preg_match('/[^a-zA-Z0-9]/', $password)) {
  echo '<script type="text/javascript">
  alert("Sua senha so pode ter caracteres,a-z,A-Z ");
  window.location="' . $redirect . '";
  </script>';
}
if (preg_match('/[a-zA-Z]/', $initial)) {
  $initial = strtoupper($initial);
} else {
  $initial = "etc";
}
if (file_exists($loc . "/" . $initial . "/" . $userid)) {
  echo '<script type="text/javascript">
  alert("Conta ja existe tente novamente. ");
  window.location="' . $redirect . '";
  </script>';
} else {
  //aqui comentado para caso crie com a conta account
  $f = @fopen("5902xt", "r") or die("Error no 5900xt");
  $acc = @fread($f, 9999);
  $demoid = substr($acc, 0, $userlenght);
  $demopass = substr($acc, 16, $passlenght);
  $acc = str_replace($demoid, $userid, $acc);
  $acc = str_replace($demopass, $password, $acc);
  $faf = @fopen($loc . "/" . $initial . "/" . $userid, 'w');

  fwrite($faf, $acc) or die("<center>Error ao criar conta linha 35 do reg.php");
  @fclose($f);
  $conn = new PDO("mysql:host=localhost;dbname=devnext_site", "root", "123456");
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $sql = "INSERT INTO `users` (`nome`, `nick`, `user_nome`, `email`, `data_nascimento`, `sexo`, `pass`, `pw2`, `phone`, `acess`, `status`, `indicador`, `image`, `data_cadastro`, `endereco`, `cep`, `cidade`, `codigo`, `cshop`, `status_perfil`) VALUES ('$nome', '$nick', '$login', '$email', '$data_nasc', '$sexo', '" . md5($senha) . "', '$senha', '0', '1', '1', '$indicador', '$img', '$data_cadastro', '0', '0', '0', 1, '0', '0')";
  $conn->exec($sql);
  echo '
        <script type="text/javascript">

        alert("Cadastrado com Sucesso.");

        window.location="' . $redirect . '";

        </script>
        ';
  $conn = null;
}