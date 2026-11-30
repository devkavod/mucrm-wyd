<?php
require_once("rkdb.php");
define("RNK_LNK","localhost");
define("RNK_PRT","3306");
define("RNK_USR","root");
define("RNK_PWD","");
define("RNK_DBS","aondb");

define("GUILD_LINK","http://ageofnordic.com.br/guilds/img_guilds/");

//Make connection
DB::$user     = RNK_USR;
DB::$password = RNK_PWD;
DB::$dbName   = RNK_DBS;
DB::$host     = RNK_LNK;
DB::$port     = RNK_PRT;

$rnkProccess = DB::query("SELECT * FROM ranking ORDER BY evol DESC, level DESC LIMIT 20");

$i = 1;
foreach ($rnkProccess as $character)
{
  if($character["level"] > 400) continue;
  
  $guildIndex  = $character["guild"];
  $guildType   = $character["fame"];
  $guildFmtStr = "";

  $classIndex = $character["evol"]; $classIndex++;
  $className = "";

  if($guildIndex < 10){
    $guildFmtStr = "b0100000{$guildIndex}.bmp";
  }else if($guildIndex < 100){
    $guildFmtStr = "b010000{$guildIndex}.bmp";
  }else if($guildIndex < 1000){
    $guildFmtStr = "b010000{$guildIndex}.bmp";
  }else{
    $guildFmtStr = "b010000{$guildIndex}.bmp";
    if($guildIndex > 10000){
      $guildFmtStr = "";
      $guildIndex = 0;
    }
  }

  if($classIndex == 1){
    $className = "Mortal";
  }else if($classIndex == 2){
    $className = "Arch";
  }else if($classIndex == 3){
    $className = "Celestial";
  }else{
    $className = "";
  }

  $guildImgLnk = GUILD_LINK . $guildFmtStr;

  echo "Posicao {$i}<br>";
  if($guildIndex > 0){
    if($guildType == 509)
    {
      $guildForm   = '<img src="'. $guildImgLnk .'" border="2" style="border-color: gold;">';
      echo $guildForm . $character["nick"] . "<br>Nv. ". ($character["level"] + 1) ." ". $className;
    }
    else if($guildType >= 526 && $guildType <= 531){
      $guildForm   = '<img src="'. $guildImgLnk .'" border="2" style="border-color: lightgray;">';
      echo $guildForm . $character["nick"] . "<br>Nv. ". ($character["level"] + 1) ." ". $className;
    }else{
      $guildForm   = '<img src="'. $guildImgLnk .'">';
      echo $guildForm . $character["nick"] . "<br>Nv. ". ($character["level"] + 1) ." ". $className;
    }
  }else{
    echo $character["nick"] . "<br>Nv. ". $character["level"] ." ". $className;
  }
  //var_dump($character);
  echo "<br><br>";

  $i++;
}
?>
