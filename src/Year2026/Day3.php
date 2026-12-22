<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;

class Day3 extends AbstractDayChallenge
{
    public function part1(): int
    {
        $grid = $this->grid();
        $trees = $this->trees($grid);

        $count = 0;
        foreach ($trees as [$r, $c]) {
            for ($side = 1; $r + $side < count($grid) && $c + $side < strlen($grid[$r + $side]); ++$side) {
                if (isset($trees[$r.','.($c + $side)], $trees[($r + $side).','.$c], $trees[($r + $side).','.($c + $side)])) {
                    ++$count;
                }
            }
        }

        return $count;
    }

    public function part2(): int
    {
        $grid = $this->grid();
        $trees = $this->trees($grid);

        $count = 0;
        foreach ($trees as [$pr, $pc]) {
            foreach ($trees as [$qr, $qc]) {
                if ($pr === $qr && $pc === $qc) {
                    continue;
                }
                $vr = $qr - $pr;
                $vc = $qc - $pc;
                $wr = $vc;
                $wc = -$vr;
                if (isset($trees[($pr + $wr).','.($pc + $wc)], $trees[($qr + $wr).','.($qc + $wc)])) {
                    ++$count;
                }
            }
        }

        return intdiv($count, 4);
    }

    /**
     * @return string[]
     */
    private function grid(): array
    {
        return preg_split('/\s+/', $this->input, -1, PREG_SPLIT_NO_EMPTY);
    }

    /**
     * @param string[] $grid
     *
     * @return array<string, array{int, int}>
     */
    private function trees(array $grid): array
    {
        $trees = [];
        foreach ($grid as $r => $row) {
            foreach (str_split($row) as $c => $char) {
                if ($char === '#') {
                    $trees[$r.','.$c] = [$r, $c];
                }
            }
        }

        return $trees;
    }
}
