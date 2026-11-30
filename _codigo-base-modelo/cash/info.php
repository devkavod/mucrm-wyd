<?php if(!$_Func)return false; ?>
<!DOCTYPE html>
<html>
  <head>
  <meta charset="utf-8">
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
    <div class="top-bar"></div>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Portal L.O.D</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <div id="bar-center">
      <div class="select">
        <select name="cat" id="selectMenu">
          <option value="0">[Item]> Lista de Itens</option>
          <option value="0">----------------------</option>
          <?php $_Func->GetProdListSelect(); ?>
        </select>
      </div>
      <div class="id">
        <label>ID <input type="text" value="<?php echo $_Func->account['login'];?>" disabled/></label>
      </div>
      <div class="serv">
        <label>Server <input type="text" value="serv0" disabled/></label>
      </div>
      <div class="cash">
        <label>Cash <input type="text" value="<?php echo $_Func->account['cash'];?>" disabled/></label>
      </div>
      <button class="buy" onclick="location.href='?page=donate'">WYDCash</button>
    </div>
    <div id="content">
      <?php $item = $_Func->GetItemInfo(); ?>
      <div class="info-prod">
        <div class="ptitle"><?php echo $item['item_name']; ?></div>
        <div class="info">
          <div class="img"><img src="img/itens/<?php echo $item['item__img']; ?>.gif" width="116" height="100"/></div>
          <div class="infos">
            <div class="text"><?php echo $item['item_desc']; ?></div>
            <div class="shop-info">ESTE ITEM CONTEM: <font color=\"#FF0000\"><?php echo $item['item_type']; ?></font> UNIDADE(S).<!-- <?php echo $item['item_price']; ?> Cash--></div>
          </div>
          <div class="clear"></div>
        </div>
        <div class="bg-bottom"></div>
		    <br /><center>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;Caso adquira o item acima, Será  <br>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;descontado. Como o valor mostrado.<br>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;Deseja prosseguir?</center><br /> 
        <div class="clear"></div>
      </div>
	  
      <div class="clear"></div>
      <div class="conf-buy">
	  
        <div class="c">
		
          <label>Cash atual:<input type="text" value="<?php echo $_Func->account['cash']; ?>" disabled/></label>
        </div>
        <div class="p">
          <label>Cash a ser pago: <input type="text" value="<?php echo $item['item_price']; ?>" disabled/></label>
        </div>
        <div class="nc">
          <label>Cash Restante:<input type="text" value="<?php echo ($_Func->account['cash']-$item['item_price']); ?>" disabled/></label>
        </div>
		 
        <br><br><br><br>
        <center><button style="margin: 0 0 0 25px;" onclick="document.confirm.submit();">Confirmar</button>
        <button style="margin: 0 0 0 20px;" onclick="JavaScript: window.history.back();">Cancelar</button>

        <form method="post" name="confirm" style="display:none;">
          <input type="hiden" name="key" value="<?php echo @time();?>" />
          <input type="submit"/>
        </form>

      </div>
    </div>
  </body>

  <script type="text/javascript">
  var selectmenu=document.getElementById("selectMenu");
  selectmenu.onchange=function(){ //run some code when "onchange" event fires
     var chosenoption=this.options[this.selectedIndex] //this refers to "selectmenu"
     if (chosenoption.value!="0"){
       location.href="?item="+chosenoption.value;
     }
   }
   </script>
</html>
