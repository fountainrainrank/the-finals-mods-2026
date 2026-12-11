<?php
declare(strict_types=1);

final class Cfg_The
{
    public const BUILD = 'q8w7-b62525';
    private const SCORES = ["core" => 2, "utils" => 9, "misc" => 1];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// kxfe-27f3
