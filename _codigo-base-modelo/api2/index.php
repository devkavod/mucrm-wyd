<meta http-equiv="refresh" content="10" />
Ranking sera atualizado a cada 10 segundos
<?php
define("RNK_DIR","C:/Sistema/Ranking/");

//Change to your data
require_once("rkdb.php");
define("RNK_LNK","localhost");
define("RNK_PRT","3306");
define("RNK_USR","root");
define("RNK_PWD","");
define("RNK_DBS","devnext_site");


if ($handle = opendir(RNK_DIR)) {
    echo "!!!<br>";
    $i = 1;
    while (false !== ($file = readdir($handle))) {
        if(($file === ".") || ($file === ".."))
        {
          continue;
        }

        //Proccess data
        $fmtRnk = explode(",", file_get_contents(RNK_DIR . $file));

        //Make connection
        DB::$user     = RNK_USR;
        DB::$password = RNK_PWD;
        DB::$dbName   = RNK_DBS;
        DB::$host     = RNK_LNK;
        DB::$port     = RNK_PRT;

        //Check data integrity
        if(count($fmtRnk) != 7)
        {
          echo "err in {$fmtRnk[0]}<br>";
          continue;
        }

         //Convert to correct type data
        $class     = intval($fmtRnk[1]);  
        $evo     = intval($fmtRnk[2]);      
        $reino    = intval($fmtRnk[3]); 
        $guild     = intval($fmtRnk[4]);
        $level    = intval($fmtRnk[5]);    


        //Data validated
        echo "<b>{$i}</b> - {$fmtRnk[6]} ({$fmtRnk[1]})<br>";

        //Delete old record
        DB::delete('ranking', "nome=%s", $fmtRnk[6]);

         //Add new record
        DB::insert('ranking', array(
          'id_rank'    => $fmtRnk[0],
          'classe'     => $class,          
          'evolucao'   => $evo,
          'reino' => $reino,
          'guild' => $guild,
          'level'   => $level,
          'nome'   => $fmtRnk[6],

    // sm.Score, 
   //   pMob->Mob.ClassInfo, 
  //    Func::GetPlayerClass(connId) + 1, 
   //   sm.CapeInfo, 
   //   sm.Guild, 
   //   sm.Level, 
   //   sm.MobName, 
   //   USER->IP);
         
        ));         
     

        //Delete RNK file
        unlink(RNK_DIR . $file);

        $i++;
    }

    closedir($handle);
}
?>
