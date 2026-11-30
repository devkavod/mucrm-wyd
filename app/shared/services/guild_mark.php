<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\shared\services;

/**
 * Class guild_mark
 *
 * Responsável por decodificar e renderizar o emblema (Mark) das Guilds do MuOnline.
 * Converte o código binário do SQL Server em um vetor SVG escalonável de 8x8 pixels.
 *
 * @package MUCRM\shared\services\guild_mark
 */
class guild_mark
{
    /**
     * Ponto de entrada para obter o SVG do emblema.
     *
     * @param string|null $mark O valor binário (G_Mark) vindo do banco de dados.
     * @param int $size Tamanho final do SVG em pixels (largura e altura).
     * @return string|null Retorna a string do SVG ou null se a mark for inválida.
     */
    public static function get(?string $mark, int $size = 120): ?string
    {
        if (is_null($mark)) {
            return null;
        }

        // Converte o binário bruto para hexadecimal para processamento
        $guildCode = bin2hex($mark);

        return self::render_logo($guildCode, $size);
    }

    /**
     * Renderiza a estrutura do logo em formato SVG.
     *
     * @param string $guildCode String hexadecimal de 64 caracteres (ou 32 dependendo da versão).
     * @param int $size Tamanho total da imagem.
     * @return string
     */
    public static function render_logo(string $guildCode, int $size): string
    {
        // Cada emblema de MuOnline é uma grade de 8x8
        $pixelSize = $size / 8;
        $svg       = '<svg width="' . $size . '" height="' . $size . '" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges">';

        for ($row = 0; $row < 8; $row++) {
            for ($col = 0; $col < 8; $col++) {
                // Calcula a posição do caractere no hexadecimal
                $index = ($row * 8) + $col;

                // Pega o código da cor (1 caractere hex)
                $colorCode = substr($guildCode, $index, 1);

                // Busca a cor correspondente no mapa de cores do Mu
                $color = self::get_color($colorCode);

                // Calcula as coordenadas X e Y
                $x = $col * $pixelSize;
                $y = $row * $pixelSize;

                // Adiciona o retângulo (pixel) ao SVG
                $svg .= '<rect x="' . $x . '" y="' . $y . '" width="' . $pixelSize . '" height="' . $pixelSize . '" fill="' . $color . '"/>';
            }
        }

        $svg .= '</svg>';

        return $svg;
    }

    /**
     * Retorna o código Hexadecimal da cor baseado no padrão do protocolo MuOnline.
     * * @param string $mark Código da cor (0-F).
     * @return string Hex da cor CSS.
     */
    public static function get_color(string $mark): string
    {
        $colors = [
            '0' => "#FFFFFF", // Transparente/Branco (depende da versão, '0' costuma ser vazio)
            '1' => "#000000", // Preto
            '2' => "#8C8A8D", // Cinza
            '3' => "#FFFFFF", // Branco
            '4' => "#FE0000", // Vermelho
            '5' => "#FF8A00", // Laranja
            '6' => "#FFFF00", // Amarelo
            '7' => "#8CFF01", // Verde Limão
            '8' => "#00FF00", // Verde
            '9' => "#01FF8D", // Verde Água
            'A' => "#00FFFF", // Ciano
            'B' => "#008AFF", // Azul Claro
            'C' => "#0000FE", // Azul
            'D' => "#8C00FF", // Roxo
            'E' => "#FF00FE", // Rosa/Magenta
            'F' => "#FF008C", // Rosa Choque
        ];

        return $colors[strtoupper($mark)] ?? "transparent";
    }
}
