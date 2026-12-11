<?php
declare(strict_types=1);

final class Cfg_The
{
    public const BUILD = 'q8w7-b62525';
    private const SCORES = ["core" => 7, "utils" => 8, "misc" => 9];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// p6mv-46dc
