<?php

namespace App\Services\Theme\Experience;

/**
 * The colours of the garden: how a page is lit by day and by night when the merchant chose nothing else.
 *
 * A role that still holds the contract's own colour is drawn as the garden has it, and a colour the merchant chose is drawn as chosen and carried into every light, pane
 * and lamp that is made of it. The customer app holds the same table in garden_colors.dart, so the two are one house.
 */
final class GardenPalette
{
    public const DAY = 'light';

    public const NIGHT = 'dark';

    private const ROLES = [
        self::DAY => [
            'on_accent' => '#490D2B', 'background' => '#F8E6F0', 'surface' => '#FFFBFD', 'surface_alt' => '#F7DAE9', 'text' => '#4A0D2B', 'muted_text' => '#79475B',
            'border' => '#E9D3DF', 'highlight' => '#F0C061', 'success' => '#26623F', 'warning' => '#744608', 'error' => '#8B2D0E', 'glass_tint' => '#FEFDFE',
        ],
        self::NIGHT => [
            'primary' => '#F8CE7E', 'on_primary' => '#490D2B', 'on_accent' => '#490D2B', 'background' => '#1F0612', 'surface' => '#4A0E2B', 'surface_alt' => '#60213D',
            'muted_text' => '#CBA3B7', 'border' => '#57283B', 'highlight' => '#F0C061', 'success' => '#6EDC9E', 'warning' => '#F2CF93', 'error' => '#F6B097',
            'glass_tint' => '#511A32',
        ],
    ];

    private const SAND_LAMP = 'linear-gradient(150deg,#EFE9E5,#F0C061 46%,#D5A547)';

    private const LIGHTS = [
        self::DAY => [
            'ground' => 'linear-gradient(180deg,#FCF3F9,#F7E5EE 46%,#F7D8E9)', 'light-above' => 'rgba(249,227,176,.9)', 'light-below' => 'rgba(237,183,211,.72)',
            'pane' => 'linear-gradient(180deg,rgba(255,255,255,.94),rgba(254,242,247,.82) 46%,rgba(254,242,248,.78))', 'pane-over' => '#FEFDFE',
            'lit-edge' => '#FFFFFF', 'side-edge' => 'rgba(255,255,255,.9)', 'hair' => 'rgba(87,18,52,.11)', 'hair-strong' => 'rgba(87,18,52,.22)',
            'fill' => 'rgba(87,18,52,.055)', 'fill-strong' => 'rgba(87,18,52,.1)', 'shade' => 'rgba(112,28,70,.42)', 'second-ink' => '#673348',
            'sand' => '#9F751F', 'sand-bright' => '#856219', 'sand-text' => '#694B0C', 'before' => '#A38544', 'rest' => '#A7778C',
            'good' => '#347850', 'good-fill' => '#D1EFDB', 'back' => '#B3421D', 'back-fill' => '#FCE5DC', 'warning-fill' => '#FAEACB',
            'lamp' => 'linear-gradient(150deg,#B52570,#8F1D55 48%,#571134)', 'lamp-glow' => 'rgba(159,30,98,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
        self::NIGHT => [
            'ground' => 'linear-gradient(180deg,#2B081A,#1E0513 46%,#2F0B1C)', 'light-above' => 'rgba(213,165,71,.14)', 'light-below' => 'rgba(193,47,124,.22)',
            'pane' => 'linear-gradient(180deg,rgba(144,29,87,.36),rgba(77,23,46,.46) 46%,rgba(58,15,36,.56))', 'pane-over' => '#4B0F2B',
            'lit-edge' => 'rgba(252,226,177,.7)', 'side-edge' => 'rgba(249,217,232,.17)', 'hair' => 'rgba(240,207,223,.12)', 'hair-strong' => 'rgba(240,207,223,.24)',
            'fill' => 'rgba(248,217,232,.07)', 'fill-strong' => 'rgba(248,217,232,.14)', 'shade' => 'rgba(0,0,0,.85)', 'second-ink' => '#E5CFDB',
            'sand' => '#EBBB5D', 'sand-bright' => '#F0E9E5', 'sand-text' => '#F8CE7E', 'before' => '#99814F', 'rest' => '#AC6884',
            'good' => '#42C882', 'good-fill' => '#1E412C', 'back' => '#FC9874', 'back-fill' => '#561B09', 'warning-fill' => '#542B46',
            'lamp' => self::SAND_LAMP, 'lamp-glow' => 'rgba(240,192,97,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
    ];

    /** How far a chosen colour is darkened before white is written on it in an evening pane. */
    private const EVENING_LEAST = 11.0;

    /** The deep green the shop's stages, films and evening panes are built of, in every light; the sand is what is written and lit on it. */
    private const EVENING = [
        'evening-lit' => '#8F2A57', 'evening-soft' => '#6E1941', 'evening' => '#541832', 'evening-ink' => '#571134', 'evening-deep' => '#2D0919', 'evening-sand' => '#F5C669',
    ];

    private readonly ExperienceContrast $contrast;

    /**
     * @param  array<string, string>  $asked  the palette the look asks for, as the contract names it
     * @param  int|null  $depth  how deep the shop's shadows are; as deep as the garden's own when nothing is said
     */
    public function __construct(private readonly array $asked, private readonly string $light, private readonly ?int $depth = null)
    {
        $this->contrast = new ExperienceContrast();
    }

    /**
     * The palette as it is worn: the garden's colour wherever the look says nothing of its own.
     *
     * @return array<string, string>
     */
    public function worn(): array
    {
        $garden = array_filter(self::ROLES[$this->light], fn (string $role): bool => $this->isUsual($role), ARRAY_FILTER_USE_KEY);

        return array_intersect_key($garden, $this->asked) + $this->asked;
    }

    /**
     * What a page is lit and filled with beyond the palette, by the name its custom property has.
     *
     * @return array<string, string>
     */
    public function lights(): array
    {
        $worn = $this->worn();
        $isNight = $this->light === self::NIGHT;
        $chosen = [];

        if (!$this->isUsual('background')) {
            $chosen['ground'] = $this->groundOf($worn['background']);
        }
        if (!$this->isUsual('accent')) {
            $grounds = [$worn['surface'], $worn['background']];
            $chosen = [
                'light-above' => $isNight ? $this->clear($worn['accent'], 14) : $this->clear($this->mixed($worn['accent'], '#FFFFFF', 55), 70),
                'sand' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::GRAPHICS),
                'sand-bright' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'sand-text' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'lamp-card' => $this->lampOf($worn['accent'], share: 50),
            ] + $chosen;
        }
        if (!$this->isUsual('surface')) {
            [$above, $middle, $below] = array_map(fn (int $share): string => $this->clear($worn['surface'], $share), $isNight ? [62, 72, 80] : [96, 88, 84]);
            $chosen += ['pane' => "linear-gradient(180deg,{$above},{$middle} 46%,{$below})", 'pane-over' => $worn['surface']];
        }
        if (!$this->isUsual('text')) {
            $chosen += ['second-ink' => $this->mixed($worn['text'], $worn['surface'], 18)];
            foreach ($isNight ? ['hair' => 12, 'hair-strong' => 24, 'fill' => 7, 'fill-strong' => 14] : ['hair' => 11, 'hair-strong' => 22, 'fill' => 5, 'fill-strong' => 10] as $name => $share) {
                $chosen[$name] = $this->clear($worn['text'], $share);
            }
        }
        foreach (['success' => 'good', 'error' => 'back', 'warning' => 'warning'] as $role => $name) {
            if (!$this->isUsual($role)) {
                $chosen += [$name => $worn[$role], "{$name}-fill" => $this->mixed($worn['surface'], $worn[$role], 14)];
            }
        }
        if (!$this->isUsual('primary')) {
            $chosen['lamp'] = $this->lampOf($worn['primary'], share: 18);
            $chosen['light-below'] = $isNight ? $this->clear($this->mixed($worn['primary'], '#000000', 45), 24) : $this->clear($this->mixed($worn['primary'], '#FFFFFF', 65), 60);
        } elseif ($isNight && isset($chosen['lamp-card'])) {
            $chosen['lamp'] = $chosen['lamp-card'];
        }
        if (!$this->isUsual('primary') || !$this->isUsual('accent')) {
            $chosen['lamp-glow'] = $this->clear($worn[$isNight ? 'accent' : 'primary'], 34);
        }

        if (!$this->isUsual('highlight')) {
            $ink = $this->contrast->inkOn($worn['highlight']);
            $chosen += ['offer' => $worn['highlight'], 'offer-ink' => $ink, 'highlight-ink' => $ink];
        }

        $usualDepth = ExperienceContract::defaults()['shape']['shadow'];
        if ($this->depth !== null && $this->depth !== $usualDepth) {
            $chosen['shade'] = $this->castAt($this->depth / $usualDepth);
        }

        // An offer is marked in the light of the shop until the look gives the offers a colour of their own.
        return $chosen + self::LIGHTS[$this->light] + [
            'lamp-ink' => $worn['on_primary'], 'lamp-card-ink' => $worn['on_accent'],
            'offer' => 'var(--lk-lamp)', 'offer-ink' => $worn['on_primary'], 'highlight-ink' => '#4C0E2C',
        ];
    }

    /**
     * The evening of the shop, made of the colours it wears by day: a stage is as dark in a light page as in a dark one.
     *
     * @return array<string, string>
     */
    public function evening(): array
    {
        $worn = $this->worn();
        $chosen = [];

        if (!$this->isUsual('primary')) {
            $ink = $this->readable($worn['primary'], on: ['#FFFFFF'], ink: '#000000', least: self::EVENING_LEAST);
            $chosen = [
                'evening-lit' => $this->mixed($ink, '#FFFFFF', 18), 'evening-soft' => $this->mixed($ink, '#FFFFFF', 7), 'evening' => $ink, 'evening-ink' => $ink,
                'evening-deep' => $this->mixed($ink, '#000000', 48),
            ];
        }
        if (!$this->isUsual('accent')) {
            $chosen['evening-sand'] = $this->readable($worn['accent'], on: [($chosen + self::EVENING)['evening-lit']], ink: '#FDF3FA', least: ExperienceContrast::TEXT);
        }

        return $chosen + self::EVENING;
    }

    private function isUsual(string $role): bool
    {
        return ($this->asked[$role] ?? null) === ExperienceContract::defaults()[$this->light][$role];
    }

    /** A page in the merchant's own colour with the same fall of light the garden has. */
    private function groundOf(string $background): string
    {
        $isDark = $this->contrast->inkOn($background) === ExperienceContrast::LIGHT_INK;
        $above = $this->mixed($background, '#FFFFFF', $isDark ? 3 : 30);
        $below = $this->mixed($background, '#000000', $isDark ? 16 : 4);

        return "linear-gradient(180deg,{$above},{$background} 46%,{$below})";
    }

    /** The garden's own shadow, as many times as dark. */
    private function castAt(float $times): string
    {
        return (string) preg_replace_callback('/[\d.]+(?=\)$)/', static fn (array $share): string => (string) round(min(1, (float) $share[0] * $times), 3), self::LIGHTS[$this->light]['shade']);
    }

    /** A lamp in one colour: lit where the light falls on it, itself where it ends. */
    private function lampOf(string $colour, int $share): string
    {
        return sprintf('linear-gradient(150deg,%s,%s 48%%,%s)', $this->mixed($colour, '#FFFFFF', $share), $this->mixed($colour, '#FFFFFF', (int) ($share * .4)), $colour);
    }

    /**
     * A colour brought towards the ink until it can be told from whatever it stands on: a pane, or the page itself.
     *
     * @param  list<string>  $on
     */
    private function readable(string $colour, array $on, string $ink, float $least): string
    {
        for ($share = 0; $share < 100; $share += 10) {
            $brought = $this->mixed($colour, $ink, $share);
            if (min(array_map(fn (string $ground): float => $this->contrast->ratio($brought, $ground), $on)) >= $least) {
                return $brought;
            }
        }

        return $ink;
    }

    private function mixed(string $over, string $color, int $share): string
    {
        return ExperienceStyles::mix(over: $over, color: $color, share: $share);
    }

    private function clear(string $colour, int $share): string
    {
        return 'rgba(' . ExperienceStyles::channels($colour) . ',' . round($share / 100, 2) . ')';
    }
}
