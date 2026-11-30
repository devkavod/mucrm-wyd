<?php if(!$_Func)return false; ?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>WYD</title>
    <link rel="stylesheet" href="css/style.css" charset="utf-8">
  </head>
        <style type="text/css">
html{
  overflow: hidden;
}
body {
	margin:0;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
	overflow:hidden;
	background:url(images/mail.jpg) no-repeat;
	color:#fff;
	text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;
}

</style>
  <body>
      <img src="" />
    <div class="bar-center"></div>
    <div id="content">
      <div class="title"></div>
      <div class="form">
        <div class="erro">
          <big><big><big><big><font color=\"#FF0000\">SUCESSO</font></big></big></big></big><br><br>
          <span class="tarea">
            <?php echo $_Func->_Sucess;?>
          </span>
		        <div class="return">
        <a href="?page=home">
  		      <img src="img/botton-03.gif" width="70" height="21" name="Image3" border="0">
	
        </div>
      </div>

        </a>
      </div>
    </div>
  </body>
</html>
