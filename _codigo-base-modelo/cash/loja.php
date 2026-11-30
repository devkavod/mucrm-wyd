<?php if(!$_Func)return false;

if(empty($_GET['pages']) || !is_numeric($_GET['pages']) || empty($_GET['pages']))
//if(empty($_GET['item']) || !is_numeric($_GET['item']) || empty($_POST['key']))
  $_GET['pages'] = 1;


?>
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
    <div id="bar-center">
      <div class="select">
       <select name="cat" id="selectMenu">
          <option value="0">[Item]> Lista de Itens</option>
          <option value="0">----------------------</option>
          <?php $_Func->GetProdListSelect(); ?>
		   <option value="0">----------------------</option>
        </select>
		
      </div>
      <div class="id">
        <label>ID <input type="text" value="<?php echo $_Func->account['login'];?>" disabled/></label>
      </div>
      <div class="serv">
        <label>Server <input type="text" value="WYD-ARCH" disabled/></label>
      </div>
      <div class="cash">
        <label>ROL Cash <input type="text" value="<?php echo $_Func->account['cash'];?>" disabled/></label>
      </div>
      <button class="buy" onclick="location.href='?page=premium'">Premium</button>
	   <button class="buy" onclick="location.href='?page=loja'">Regular</button>
    </div>
    <div id="content">
      <div class="prods">
        <?php $_Func->GetProdList(); ?>

      </div>

      <div class="page">
          <?php if($_GET['pages'] > 1){ ?>
            <a href="?page=home&pages=<?php echo ($_GET['pages']-1); ?>"> Previous </a>
          <?php 
		  }
            $a = $_GET['pages'];
            $a -= 5;
            if($a <= 0)
              $a = 1;

            for($i=($a); $i<($a+0); $i++)
              if($i == @$_GET['pages'])
                echo '<a href="?page=home&pages='.$i.'" class="a">'.$i.'</a>';
              else
                echo '<a href="?page=home&pages='.$i.'">'.$i.'</a>';
          ?>

          <a href="?page=home&pages=<?php echo ($_GET['pages']=1); ?>"> 1 ></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=2); ?>"> 2 ></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=3); ?>"> 3 ></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=4); ?>"> 4 ></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=5); ?>"> 5 ></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=6); ?>"> 6 ></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=7); ?>"> TK></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=8); ?>"> FM></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=9); ?>"> BM></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=10); ?>"> HT></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=11); ?>"> CRIT></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=12); ?>"> DEF></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=13); ?>"> ? ></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=14); ?>"> ? ></a>
		  <a href="?page=home&pages=<?php echo ($_GET['pages']=15); ?>"> ? ></a>
		 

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
