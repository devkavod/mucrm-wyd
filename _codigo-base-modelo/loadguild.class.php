<?php

class LoadGuild
{
    /* Config de Diretórios */
    public $DIR_GUILD = 'C:/xampp/htdocs/guilds';
    public $DIR_GUILDS = array('C:/Users/wydplus/Desktop/SERVER/TMSrv/run/Guild.txt',
                               'C:/Users/wydplus/Desktop/SERVER/TMSrv/run/Guild.txt'
                              );

    /* Config de Variáveis */
    public $index = 0;
    public $GuildMark, $GuildID, $Name, $Sub1, $Sub2, $Sub3, $Unk1, $Unk2, $Unk3, $Reino, $Fama, $Buffer;
    public $Channel = 0;
    /* Config de Client */
    public $Client = "b";// w = SD   b = BR
    public $ServerGroup = 3;//depende do client mais normalente � 3
    public $ServerIndex = 0;

    /* Config de Cidades */
    public $Armia = 1;
    public $Arzam = 2;
    public $Erion = 3;
    public $Noatun = 4;
    public $Gelo = 5;

    function __construct($Canal)
    {
        $this->Channel = $Canal;
    }
    public function hexTobin($data)
    {
        return pack("H".strlen($data),$data);
    }
    public function inverterhex($data)
    {
        $tamanho = strlen($data);
        if(($tamanho % 2) != 0)
        {
            $data = "0".$data;
        }
        $data = wordwrap($data, 2, "/", true);
        $explode = explode("/", $data);
        $a = 0;
        for($i=(count($explode)-1); $i>=0; $i--)
        {
            $join[$a] = $explode[$i];
            $a++;
        }
        $data = implode("", $join);
        return $data;
    }
    public function hex2num($data)
    {
        return hexdec($this->inverterhex($data));
    }
    public function num2hex($data)
    {
        return $this->inverterhex(dechex($data));
    }
    public function Open($index)
    {
        $Dir = $this->DIR_GUILD.$index.'.bin';

        if(!file_exists($Dir))
            return 0;

        $open = fopen($Dir,'r');
        $leitura = fread($open, filesize($Dir));
        return trim(strtoupper(bin2hex($leitura)));
    }
    public function GetGuildMark($GuildID)
    {
        $server = str_pad($this->ServerGroup, 2, '0', STR_PAD_LEFT );
        $canal = str_pad($this->ServerIndex, 2, '0', STR_PAD_LEFT );
        $index = str_pad($GuildID, 4, '0', STR_PAD_LEFT );
        return $this->Client.$server.$canal.$index.".bmp";
    }
    public function Load($GuildIndex)
    {
        if($GuildIndex < 0 || $GuildIndex > 4096)
        {
            echo sprintf('wrong guildIndex in function Load(): %s'.$GuildIndex);
            return;
        }
        if(empty($GuildIndex) || !$GuildIndex)
        {
            $this->Name = 'Nenhuma';
            return;
        }
        $this->index = trim($GuildIndex);
        $this->Buffer = trim($this->Open($this->index));
        $this->GuildID = trim($this->hex2num(substr($this->Buffer,0,4)));//ID
        $this->Name = trim(utf8_encode($this->hexTobin(substr($this->Buffer,4,26))));//Name
        $this->Sub1 = trim(utf8_encode($this->hexTobin(substr($this->Buffer,30,32))));//Sub
        $this->Sub2 = trim(utf8_encode($this->hexTobin(substr($this->Buffer,54,24))));//Sub2
        $this->Sub3 = trim(utf8_encode($this->hexTobin(substr($this->Buffer,78,24))));//Sub3
        $this->Unk1 = trim($this->hexTobin(substr($this->Buffer,100,2)));//unk
        $this->Unk2 = trim($this->hex2num(substr($this->Buffer,104,2)));//unk
        $this->Unk3 = trim($this->hex2num(substr($this->Buffer,106,2)));//unk
        $this->MemberCount = trim($this->hex2num(substr($this->Buffer,108,4)));//MemberCount
        $this->Fama = trim($this->hex2num(substr($this->Buffer,112,16)));//Fama
        $this->GuildMark = trim($this->GetGuildMark($this->index));
    }
    public function GetGuildByCity($CityID, $getName = false)
    {
        $Arquivo = file($this->DIR_GUILDS[$this->Channel]);
        $Linha = explode(" ",$Arquivo[0]);
        $this->Load($Linha[$CityID == $this->Gelo ? 4 : $CityID]);
        return $getName == false ? (int)$Linha[$CityID] : $this->Name;
    }
    public function BASE_GetGuildMark($guildid,$server = '3' ,$canal = '0')
    {
        $canal = str_pad( $canal, 2, '0', STR_PAD_LEFT );
        $server = str_pad( $server, 2, '0', STR_PAD_LEFT );
        $guildid = str_pad( $guildid, 4, '0', STR_PAD_LEFT );

        $GuildMark = "b".$server.$canal.$guildid.".bmp";

        if(file_exists("./guilds/".$GuildMark))
        {
            $arquivo_imagem = "./guilds/".$GuildMark;
            return "<img src=".$arquivo_imagem." alt=".$guildid."width='16' height='12' align='absmiddle'>";
        }
        else
            return "<img src='./guilds/default.bmp' width='16' height='12' align='absmiddle'>";
    }
}


?>


