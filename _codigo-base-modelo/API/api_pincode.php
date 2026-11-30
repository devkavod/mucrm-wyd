<?php

require_once("BD/conexao.php");
	
	$usuario = filter_var($_POST['usuario']);
	$pincode = filter_var($_POST['pincode']);
	$valor = filter_var($_POST['valor']);
	$qtd = filter_var($_POST['quant_wcoins']);
	$date = filter_var($_POST['data']);
	echo $dir = filter_var($_POST['dir_shop']);
	$redirect = filter_var($_POST['website']);

if ($usuario == null or $pincode == null) {
	echo "POST ESTA NULL";
}else{

			$arquivo = "$dir/".$pincode.".txt";
            $texto  = $qtd;
            $abrindo = fopen($arquivo, 'a+');
            fwrite($abrindo, $texto);
            fclose($abrindo);
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		    $sql ="INSERT INTO pincode (`id`, `usuario`, `pincode`, `valor`, `wcoins`, `data`) 
		    VALUES (NULL, '$usuario', '$pincode', '$valor', '$qtd', '$date')";
	    $conn->exec($sql);
	    echo '
			<script type="text/javascript">
				window.location="'.$redirect.'";
			</script>
	    ';
	    }
		catch(PDOException $e)
	    {
	    echo $sql . "<br>" . $e->getMessage();
	    }

	$conn = null;

}
?>