<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row panel-body-divided">
                                <div class="col-12 col-lg-5 d-flex align-items-center text-center">
                                    <span>
                                        <i class="far fa-image mb-3"></i>
                                        <h4 class="mb-3 text-white">Guild Marker</h4>
                                        Nunca passe a id da sua guild para a sua segurança, para ver a index de sua guild coloque o mouse sobre a <b>Medalha de Líder</b>
                                    </span>
                                </div> <!----> <!----> 
                                <div class="col-12 col-lg-7 pl-5">
                                    <?php
/*
Logica Guild Marck:
 
b030(00000+$guildid).bmp
b030(00000+$guildid).bmp
*/
@$guildid = $_POST['guildid'];

$img = "assets//guilds//img_guilds//b0".(3000000+$guildid).".bmp";

if (isset($_FILES['arquivo']['name']))
{
    $uploaddir = 'assets//guilds//img_guilds//';

    $arquivo = $uploaddir."b0".(3000000+$guildid).".bmp";

    $dimensao = @getimagesize($_FILES['arquivo']['tmp_name']);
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
                    echo "
                    <script Language='javascript'>
                    alert('O arquivo foi enviado com sucesso.');
                    location.href='guildmarker';
                    </script>";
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
<form method="POST" enctype="multipart/form-data" action="http://26.33.128.59/api_guildmark.php">
    <div class="form-row">
        <label>Index da Guild</label> 
        <input  type="number" required="" name="guildid" class="form-control" placeholder="Digite a Index de sua guild" class="form-control">
    </div> 
    <div class="form-row">
        <label>Emblema da Guild</label> 
        <input type="file" required="required"  name="arquivo" class="form-control">
    </div> 
    <div class="form-row mt-4">
        <button type="submit" class="btn btn-yellow">Enviar</button>
    </div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div> 
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
