<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;

class Day4 extends AbstractDayChallenge
{
    public function part1(): int
    {
        $sum = 0;
        foreach (preg_split('/\s+/', $this->input, -1, PREG_SPLIT_NO_EMPTY) as $barcode) {
            $sum += $this->shortest($barcode);
        }

        return $sum;
    }

    public function part2(): int
    {
        return $this->shortest(preg_replace('/\s+/', '', $this->input));
    }

    private function shortest(string $barcode): int
    {
        for ($size = 1; $size <= strlen($barcode); ++$size) {
            if ($this->fitsPeriod($barcode, $size)) {
                return $size;
            }
        }

        return 0;
    }

    private function fitsPeriod(string $barcode, int $size): bool
    {
        for ($offset = 0; $offset < $size; ++$offset) {
            $colors = [];
            for ($i = $offset; $i < strlen($barcode); $i += $size) {
                if ($barcode[$i] !== '?') {
                    $colors[$barcode[$i]] = true;
                }
            }
            if (count($colors) > 1) {
                return false;
            }
        }

        return true;
    }
}
