<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;

class Day8 extends AbstractDayChallenge
{
    public function part1(): string
    {
        [$seed, $start, $length] = $this->parse();
        $s = $this->extend($seed, $start - 1 + $length);

        return implode('', array_slice($s, $start - 1, $length));
    }

    public function part2(): string
    {
        [$seed, $start, $length] = $this->parse();
        $offset = 10 ** 14;
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= self::letterAt($seed, $start + $offset + $i);
        }

        return $password;
    }

    /**
     * @return array{0: string, 1: int, 2: int}
     */
    private function parse(): array
    {
        $values = [];
        foreach ($this->lines() as $line) {
            if (str_contains($line, ':')) {
                [$key, $value] = explode(':', $line, 2);
                $values[trim($key)] = trim($value);
            }
        }

        return [$values['Seed'], (int)$values['Password start'], (int)$values['Password length']];
    }

    /**
     * @return string[]
     */
    private function extend(string $seed, int $needed): array
    {
        $s = str_split($seed);
        $n = 1;
        while (count($s) < $needed) {
            $block = array_slice($s, $n - 1, $n);
            array_push($s, ...array_reverse($block));
            $n++;
        }

        return $s;
    }

    private static function letterAt(string $seed, int $p): string
    {
        $base = strlen($seed);
        while ($p > $base) {
            $d = $p - $base;
            $n = intdiv(self::isqrt(8 * $d + 1) - 1, 2);
            if (intdiv($n * ($n + 1), 2) !== $d) {
                $n++;
            }
            $j = $d - intdiv(($n - 1) * $n, 2);
            $p = 2 * $n - $j;
        }

        return $seed[$p - 1];
    }

    private static function isqrt(int $x): int
    {
        $r = (int)sqrt($x);
        while ($r * $r > $x) {
            $r--;
        }
        while (($r + 1) * ($r + 1) <= $x) {
            $r++;
        }

        return $r;
    }
}
