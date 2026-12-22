<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;

class Day5 extends AbstractDayChallenge
{
    public function part1(): int
    {
        return array_sum($this->reachable(3, PHP_INT_MAX));
    }

    public function part2(): int
    {
        return array_sum($this->reachable(PHP_INT_MAX, 9999));
    }

    /**
     * @return int[]
     */
    private function reachable(int $presses, int $limit): array
    {
        $buttons = array_map(
            static fn (string $token): string => trim($token, '[]'),
            preg_split('/\s+/', $this->input, -1, PREG_SPLIT_NO_EMPTY)
        );
        $seen = [0 => 0];
        $frontier = [0];
        while ($frontier !== [] && $presses > 0) {
            $results = [];
            foreach ($frontier as $value) {
                foreach ($buttons as $button) {
                    $results[$this->press($button, $value)] = true;
                }
            }
            $frontier = [];
            foreach (array_keys($results) as $value) {
                if ($value <= $limit && !isset($seen[$value])) {
                    $frontier[] = $value;
                    $seen[$value] = $value;
                }
            }
            $presses--;
        }

        return array_values($seen);
    }

    private function press(string $button, int $value): int
    {
        if ($button === 'oct') {
            return (int)decoct($value);
        }
        if ($button === 'bksp') {
            return intdiv($value, 10);
        }
        if ($button[0] === '*') {
            return $value * (int)substr($button, 1);
        }
        if ($button[0] === '/') {
            return intdiv($value, (int)substr($button, 1));
        }
        if (str_contains($button, '->')) {
            [$old, $new] = explode('->', $button);

            return (int)str_replace($old, $new, (string)$value);
        }

        return (int)((string)$value.$button);
    }
}
