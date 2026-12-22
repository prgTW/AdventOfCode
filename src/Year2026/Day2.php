<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;

class Day2 extends AbstractDayChallenge
{
    private const PATTERN = 'roygbv';

    public function part1(): int
    {
        $pos   = 0;
        $total = 0;
        foreach (str_split(trim($this->input)) as $color) {
            $step = $this->distance($color, $pos);
            $total += $step;
            $pos += $step;
        }

        return $total;
    }

    public function part2(): int
    {
        $left  = array_count_values(str_split(trim($this->input)));
        $pos   = 0;
        $total = 0;
        while ($left) {
            $best     = null;
            $bestStep = 0;
            foreach (array_keys($left) as $color) {
                $step = $this->distance((string)$color, $pos);
                if ($step > $bestStep) {
                    $best     = (string)$color;
                    $bestStep = $step;
                }
            }
            $total += $bestStep;
            $pos += $bestStep;
            if (--$left[$best] === 0) {
                unset($left[$best]);
            }
        }

        return $total;
    }

    private function distance(string $color, int $pos): int
    {
        $step = strpos(self::PATTERN, $color) - $pos % strlen(self::PATTERN);
        if ($step <= 0) {
            $step += strlen(self::PATTERN);
        }

        return $step;
    }
}
