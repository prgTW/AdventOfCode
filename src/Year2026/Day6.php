<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;

class Day6 extends AbstractDayChallenge
{
    private const ANCHORS = [1 => [47, 30], 2 => [29, 59], 3 => [56, 35]];
    private const TARGET = 2026;

    public function part1(): int
    {
        $grid = $this->buildGrid();
        $middle = intdiv(count($grid), 2);

        return $grid[$middle][$middle];
    }

    /**
     * @param array<int, int[]> $anchors
     */
    public function part2(array $anchors = self::ANCHORS, int $target = self::TARGET): string
    {
        $found = [];
        foreach ($this->orientations($this->buildGrid()) as $grid) {
            $pos = [];
            foreach ($grid as $x => $row) {
                foreach ($row as $y => $node) {
                    $pos[$node] = [$x, $y];
                }
            }
            $offsets = [];
            foreach ($anchors as $node => [$anchorX, $anchorY]) {
                $dx = $anchorX - $pos[$node][0];
                $dy = $anchorY - $pos[$node][1];
                $offsets["$dx,$dy"] = [$dx, $dy];
            }
            if (count($offsets) === 1) {
                [$dx, $dy] = reset($offsets);
                $found[($pos[$target][0] + $dx).','.($pos[$target][1] + $dy)] = true;
            }
        }
        if (count($found) !== 1) {
            throw new \RuntimeException('Expected exactly one position, got '.count($found));
        }

        return (string)array_key_first($found);
    }

    /**
     * @return array<int, array<int, int>>
     */
    private function buildGrid(): array
    {
        $graph = $this->parse();
        $size = (int)sqrt(count($graph));
        $corners = array_values(array_filter(
            array_keys($graph),
            static fn (int $node): bool => count($graph[$node]) === 2
        ));
        $fromA = $this->distances($graph, $corners[0]);
        $b = null;
        foreach ($corners as $corner) {
            if ($fromA[$corner] === $size - 1) {
                $b = $corner;
                break;
            }
        }
        $fromB = $this->distances($graph, $b);
        $grid = array_fill(0, $size, array_fill(0, $size, 0));
        foreach (array_keys($graph) as $node) {
            $row = intdiv($fromA[$node] + $fromB[$node] - $size + 1, 2);
            $col = intdiv($fromA[$node] - $fromB[$node] + $size - 1, 2);
            $grid[$row][$col] = $node;
        }

        return $grid;
    }

    /**
     * @return array<int, array<int, true>>
     */
    private function parse(): array
    {
        $graph = [];
        foreach (preg_split('/\s+/', $this->input, -1, PREG_SPLIT_NO_EMPTY) as $line) {
            [$light, $others] = explode('-', $line);
            foreach (explode(',', $others) as $other) {
                $graph[(int)$light][(int)$other] = true;
                $graph[(int)$other][(int)$light] = true;
            }
        }

        return $graph;
    }

    /**
     * @param array<int, array<int, true>> $graph
     * @return array<int, int>
     */
    private function distances(array $graph, int $start): array
    {
        $dist = [$start => 0];
        $queue = [$start];
        while ($queue !== []) {
            $node = array_shift($queue);
            foreach (array_keys($graph[$node]) as $other) {
                if (!isset($dist[$other])) {
                    $dist[$other] = $dist[$node] + 1;
                    $queue[] = $other;
                }
            }
        }

        return $dist;
    }

    /**
     * @param array<int, array<int, int>> $grid
     * @return array<int, array<int, array<int, int>>>
     */
    private function orientations(array $grid): array
    {
        $result = [];
        for ($i = 0; $i < 4; $i++) {
            $grid = $this->rotate($grid);
            $result[] = $grid;
            $result[] = array_reverse($grid);
        }

        return $result;
    }

    /**
     * Same as Python's [list(row) for row in zip(*grid[::-1])].
     *
     * @param array<int, array<int, int>> $grid
     * @return array<int, array<int, int>>
     */
    private function rotate(array $grid): array
    {
        $size = count($grid);
        $rotated = [];
        for ($i = 0; $i < $size; $i++) {
            $row = [];
            for ($k = $size - 1; $k >= 0; $k--) {
                $row[] = $grid[$k][$i];
            }
            $rotated[] = $row;
        }

        return $rotated;
    }
}
