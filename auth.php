<?php
declare(strict_types=1);

final class Cfg_The
{
    public const BUILD = 'q8w7-b62525';
    private const SCORES = ["core" => 8, "utils" => 7, "misc" => 2];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// sxuz-ab43
