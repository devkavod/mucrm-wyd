<?php

namespace MUCRM\shared\services\vault;

use MUCRM\engine\support\config\config;
use MUCRM\shared\services\vault\contracts\item_decoder_interface;
use MUCRM\shared\services\vault\decoders\item_decoder_factory;
use MUCRM\shared\services\vault\support\item_identity;
use MUCRM\shared\services\vault\tooltip\item_tooltip_builder;
use MUCRM\shared\services\vault\tooltip\item_tooltip_html_renderer;

/**
 * Ponto único de leitura de um item: decodifica o hex, completa com os atributos
 * base do shop e monta o tooltip. Usado pelo mercado e pelo baú para que as duas
 * telas nunca mostrem informações diferentes do mesmo item.
 */
class item_presenter
{
    private static ?item_decoder_interface $decoder = null;

    public static function decoder(): item_decoder_interface
    {
        if (self::$decoder === null) {
            $dbVersion = (int) config::get('webshop.db_version', 2);

            self::$decoder = item_decoder_factory::make($dbVersion > 1 ? 'NEW' : 'OLD');
        }

        return self::$decoder;
    }

    /**
     * @return array{details: array, tooltip: array}
     */
    public static function describe(?string $hex, ?object $proto, bool $withTooltip = true): array
    {
        $details = $hex ? self::decoder()->decode($hex) : null;

        if (!$details) {
            return ['details' => [], 'tooltip' => []];
        }

        $details = self::mergeProto($details, $proto);

        return [
            'details' => $details,
            'tooltip' => $withTooltip ? item_tooltip_builder::build($details, $proto) : [],
        ];
    }

    /**
     * Completa o hex decodificado com os atributos base cadastrados no shop.
     */
    public static function mergeProto(array $details, ?object $proto): array
    {
        $section = (int) ($details['section'] ?? 0);
        $index   = (int) ($details['id_item'] ?? 0);

        if ($proto) {
            $details['damage_min']  = (int) ($proto->damage_min ?: 0);
            $details['damage_max']  = (int) ($proto->damage_max ?: 0);
            $details['defense']     = (int) ($proto->defense ?: 0);
            $details['attackspeed'] = (int) ($proto->attackspeed ?: 0);

            // SkillIndex do Item.txt (coluna Skill). Sem coluna no banco, cai no mapa estático.
            $protoSkill          = isset($proto->skill) ? (int) $proto->skill : 0;
            $details['skill_id'] = $protoSkill > 0
                ? $protoSkill
                : (int) (config("webshop.item_skills.{$section}:{$index}") ?: 0);

            $details['quantity'] = item_identity::stack_quantity(
                $section,
                $index,
                (int) ($details['level'] ?? 0),
                (int) ($details['durability'] ?? 0),
                $proto->name ?? null
            );
        } else {
            $details['skill_id'] = (int) (config("webshop.item_skills.{$section}:{$index}") ?: 0);
        }

        // Item sem SkillIndex no Item.txt não pode ter skill, mesmo com o bit ligado no hex.
        if (($details['skill_id'] ?? 0) <= 0) {
            $details['skill'] = false;
        }

        $details['quantity']     = max(1, (int) ($details['quantity'] ?? 1));
        $details['is_stackable'] = $details['quantity'] > 1;

        return $details;
    }

    /**
     * HTML do tooltip pronto pra embutir na view (sem AJAX).
     */
    public static function tooltip_html(array $details, ?object $proto): string
    {
        if (!empty($details['is_stackable'])) {
            return '';
        }

        return item_tooltip_html_renderer::render(
            item_tooltip_builder::build($details, $proto),
            (bool) ($details['is_excellent'] ?? false)
        );
    }

    /**
     * Anexa details + tooltip_html em cada anúncio (hover sem fetch).
     *
     * Não use `$ad->proto ?? null`: o `??` chama isset() e a relação não está
     * em attributes — o proto virava null e o tooltip perdia defense/reqs/classes.
     */
    public static function hydrate(iterable $ads, string $hexColumn = 'item_hex', string $protoRelation = 'proto'): iterable
    {
        foreach ($ads as $ad) {
            $proto = $ad->{$protoRelation};

            $described = self::describe(
                $ad->{$hexColumn} ?? null,
                $proto,
                true
            );

            $ad->details      = $described['details'];
            $ad->tooltip      = $described['tooltip'];
            $ad->tooltip_html = item_tooltip_html_renderer::render(
                $described['tooltip'],
                (bool) ($described['details']['is_excellent'] ?? false)
            );
        }

        return $ads;
    }
}
