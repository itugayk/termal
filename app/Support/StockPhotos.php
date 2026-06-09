<?php

namespace App\Support;

/**
 * Curated, verified Unsplash photo IDs grouped by theme.
 * Used by seeders (Spatie media) and as front-end fallbacks so the
 * showcase always renders even if a media file is missing.
 */
class StockPhotos
{
    public const HERO = '1571896349842-33c89424de2d';

    /** Thermal pools / steaming water / springs */
    public const THERMAL = [
        '1540555700478-4be289fbecef',
        '1571896349842-33c89424de2d',
        '1600334089648-b0d9d3028eb2',
        '1571902943202-507ec2618e8f',
        '1582719478250-c89cae4dc85b',
        '1590490360182-c33d57733427',
    ];

    /** Spa, wellness, relaxation */
    public const SPA = [
        '1544161515-4ab6ce6db874',
        '1583416750470-965b2707b355',
        '1545389336-cf090694435e',
        '1570172619644-dfd03ed5d881',
        '1596178065887-1198b6148b2b',
        '1610641818989-c2051b5e2cfd',
        '1591088398332-8a7791972843',
    ];

    /** Massage / treatments */
    public const MASSAGE = [
        '1611892440504-42a792e24d32',
        '1614957004131-9e8f2a13123c',
        '1551882547-ff40c63fe5fa',
        '1559599189-fe84dea4eb79',
    ];

    /** Hotel rooms / suites */
    public const ROOMS = [
        '1566073771259-6a8506099945',
        '1631049307264-da0ec9d70304',
        '1618773928121-c32242e63f39',
        '1578683010236-d716f9a3f461',
        '1584132967334-10e028bd69f7',
    ];

    /** Nature / mountains / calm landscapes */
    public const NATURE = [
        '1505577058444-a3dab90d4253',
        '1563911302283-d2bc129e7570',
        '1507652313519-d4e9174996dd',
        '1540202404-a2f29016b523',
        '1445019980597-93fa8acb246c',
        '1520250497591-112f2f40a3f4',
        '1517823382935-51bfcb0ec6bc',
    ];

    /** Healthy food / detox */
    public const WELLNESS = [
        '1540541338287-41700207dee6',
        '1571003123894-1f0594d2b5d9',
        '1564501049412-61c2a3083791',
    ];

    public static function url(string $id, int $w = 1600, int $h = 1000, int $q = 80): string
    {
        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&h={$h}&q={$q}";
    }

    public static function pick(array $pool, int $index, int $w = 1600, int $h = 1000): string
    {
        $id = $pool[$index % count($pool)];

        return self::url($id, $w, $h);
    }
}
