<?php
  require_once("BD/conexao.php");

  $accdir = filter_var($_POST['dir_conta']);
  $redirect = filter_var($_POST['website']);	
  @$idconta = preg_replace('/[^[:eg_alpha:][:alnum:]_]/', '',$_POST['idusuario']);	

  $userid=trim($_POST['userid']);
  $password=trim($_POST['password']);
  $newpass=trim($_POST['newpass']);
  $initial=substr($userid,0,1);
  $userlenght=strlen($userid);
  $passlenght=strlen($password);
  $newpasslenght=strlen($newpass);
  
if (preg_match('/[^a-zA-Z0-9]/',$userid))
{
  	echo '
		<script type="text/javascript">
			window.location="'.$redirect.'/3";
		</script>
	';}
if (preg_match('/[^a-zA-Z0-9]/',$password)){
  	echo '
		<script type="text/javascript">
			window.location="'.$redirect.'/4";
		</script>
	';}
if (preg_match('/[^a-zA-Z0-9]/',$newpass)){
  	echo '
		<script type="text/javascript">
			window.location="'.$redirect.'/5";
		</script>
	';}
  if (preg_match('/[a-zA-Z]/',$initial))
  {$initial=strtoupper($initial);}
  else
  {$initial="etc";}
  if(!file_exists($accdir."\\".$initial."\\".$userid)){
    echo '
		<script type="text/javascript">
			window.location="'.$redirect.'/6";
		</script>
	';}
  else
  {
      $f=@fopen($accdir."\\".$initial."\\".$userid,r) or die("Falha ao mudar Password, Clique no baotao voltar!");
      $acc = @fread($f,9999);
      $oldpass=substr($acc,16,16);
	  $empty=substr($acc,32,15-$newpasslenght);
	  if(strcmp(trim($oldpass), $password)==0)
	  { 
      $acc = substr_replace($acc,$newpass,16, $newpasslenght); 
	  $acc = substr_replace($acc, $empty, 16+$newpasslenght, 15-$newpasslenght);
      $f2=@fopen($accdir."\\".$initial."\\".$userid,w);
      @fwrite($f2,$acc) or die("Falha ao mudar Password, Clique no baotao voltar!");
      @fclose($f);
      
	
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password1);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		    $sql ="UPDATE users SET pass='".md5($newpass)."', pw2='$newpass' WHERE id='$idconta'";
	    $conn->exec($sql);
	    echo '
			<script type="text/javascript">
				window.location="'.$redirect.'/1";
			</script>
	    ';
	    }
		catch(PDOException $e)
	    {
	    echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
	  }
	  else{
	  	echo '
			<script type="text/javascript">
				window.location="'.$redirect.'/2";
			</script>
	    ';
	  }
  }




?>
