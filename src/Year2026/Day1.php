<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;

class Day1 extends AbstractDayChallenge
{
    public function part1(): int
    {
        $counts = $this->counts();
        arsort($counts);

        return $this->product(array_slice($counts, 0, 3, true));
    }

    public function part2(): int
    {
        $counts = $this->counts();
        asort($counts);

        return $this->product(array_slice($counts, 0, 3, true));
    }

    /**
     * @return array<string, int>
     */
    private function counts(): array
    {
        return array_count_values(preg_split('/\s+/', $this->input, -1, PREG_SPLIT_NO_EMPTY));
    }

    /**
     * @param array<string, int> $counts
     */
    private function product(array $counts): int
    {
        $product = 1;
        foreach (array_keys($counts) as $id) {
            $product *= (int)$id;
        }

        return $product;
    }
}
