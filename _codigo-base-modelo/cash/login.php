<?php if(!$_Func)return false; ?>
<!DOCTYPE html>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="BR" lang="PT-BR" >
<head>	
<title>Neil</title>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" >
<style type="text/css">

html{
  overflow: hidden;
}
body {
	margin:0;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
	overflow:hidden;
	background:url(images/mail2.jpg) no-repeat;
	color:#fff;
	text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;
}

</style>
</head>
<body>
<?php if(!empty($alert)){echo "<script>alert('".$alert."');</script>";} ?>
<table align="left" cellpadding="0" cellspacing="0">
<tr>
<td width="800" height="500">
</td>
</tr>
  <tr>
    <td align="left" align="center" height="0px"><div align="center">
    <?php
	
  if(!isset($_SESSION['logado'])){ ?>
    <form method="post" style="position:absolute;left:260px;top:470px;" name="login" value="<?php echo $_GET['login'];?>"/>
    Senha: <input type="password" name="pass" placeholder=""/>
	
    <input type="submit" name="ddsg" value="Entar"/>
	</form>
<?php 
}
  ?>
</div></td>
  </tr>
</table>
</body>
</html>
