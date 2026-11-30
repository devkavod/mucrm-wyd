
<?php
/*
Logica Guild Marck:

b030(00000+$guildid).bmp
b030(00000+$guildid).bmp
*/
       $guildid = $_POST['guildid'];

       $img = ".\\guilds\\b0".(3000000+$guildid).".bmp";
      
       if (isset($_FILES['arquivo']['name']))
       {
               $uploaddir = '.\\guilds\\';

               $arquivo = $uploaddir."b0".(3000000+$guildid).".bmp";

               $dimensao = getimagesize($_FILES['arquivo']['tmp_name']);
               if($_FILES['arquivo']["type"] == "image/bmp")
               {
                       if(($dimensao[0] <= 16) && ($dimensao[1] <= 12))
                       {
                               if($_FILES['arquivo']["size"] <= 2000)
                               {
                                       if (move_uploaded_file($_FILES['arquivo']['tmp_name'], $arquivo))
                                       {
                                               copy($arquivo,$uploaddir."b0".(2000000+$guildid).".bmp");
                                               copy($arquivo,$uploaddir."b0".(1000000+$guildid).".bmp");
                                               echo "O arquivo foi enviado com sucesso.<br>";
                                               $img = "imags_guilds/b0".(3000000+$guildid).".bmp";
                                       }
                                       else
                                       {
                                               echo "[Error]: O arquivo não foi enviado.<br>";
                                       }
                               }
                               else
                               {
                                       echo "[Error]: Imagem muito pesada.<br>";
                               }
                       }
                       else
                       {
                               echo "[Error]: Imagem muito grande.<br>";
                       }
               }
               else
               {
                       echo "[Error]: Formato de imagem invalida.<br>";
               }
       }
?>
<br>
<form method="post" enctype="multipart/form-data">
<table width="452" border="0">
 <tr>
   <td width="147" align="center">Index da Guild:</td>
   <td width="218" align="center"><input name="guildid" type="text" /></td>
   <td width="73" align="center"></td>
 </tr>
 <tr>
   <td align="center">Imagem da Guild:</td>
   <td align="center"><input name="arquivo" type="file" /></td>
   <td align="center"><input type="submit" value="Confirmar" /></td>
 </tr>
</table>
</form><br />
<br />
<br />
Para Criar sua guild e bem simples.<br />
1- Entre In-Game e Crie sua guild<br />
automaticamente voce ganhara um<br />
Index "Digite /guild" usando<br />
esse comando voce sabera o index<br />
de sua guild.<br />
<br />
2- Saia do jogo e crie uma Imagen de <br />
sua preferencia com o tamanho de <br />
"16x12" feito isso salve-a com<br />
formato "bmp 24 bits".<br />
<br />
3- Feito isso envie a imagen criada<br />
no site do jogo e pronto.<br />
<br />
<br /> 