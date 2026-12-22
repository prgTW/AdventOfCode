<?php

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;
use RuntimeException;

class Day11 extends AbstractDayChallenge
{
    private const ITEM = 2026;

    private const PATTERN = '/^acc = (?:acc \+ (?P<add>-?\d+)|(?P<sub>-?\d+) - acc)(?: if acc (?P<op>[<>]) (?P<bound>-?\d+))?$/';

    public function part1(): int
    {
        $acc = self::ITEM;
        foreach ($this->program() as [$isAdd, $x, $op, $bound]) {
            if (($op === '<' && $acc >= $bound) || ($op === '>' && $acc <= $bound)) {
                continue;
            }
            $acc = $isAdd ? $acc + $x : $x - $acc;
        }

        return $acc;
    }

    public function part2(): int
    {
        // Walk backwards: the intervals hold the values of acc that end up as the item number.
        $intervals = [[self::ITEM, self::ITEM]];
        foreach (array_reverse($this->program()) as [$isAdd, $x, $op, $bound]) {
            $back = [];
            foreach ($intervals as [$from, $to]) {
                $back[] = $isAdd ? [$from - $x, $to - $x] : [$x - $to, $x - $from];
            }

            $intervals = match ($op) {
                null => $back,
                '<'  => $this->merge(array_merge(
                    $this->clip($back, PHP_INT_MIN, $bound - 1),
                    $this->clip($intervals, $bound, PHP_INT_MAX),
                )),
                '>'  => $this->merge(array_merge(
                    $this->clip($back, $bound + 1, PHP_INT_MAX),
                    $this->clip($intervals, PHP_INT_MIN, $bound),
                )),
            };
        }

        $count = 0;
        foreach ($intervals as [$from, $to]) {
            $count += $to - $from + 1;
        }

        return $count;
    }

    /**
     * @return array{bool, int, ?string, ?int}[] is addition, operand, comparison and its bound
     */
    private function program(): array
    {
        $program = [];
        foreach ($this->lines() as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (!preg_match(self::PATTERN, $line, $matches, PREG_UNMATCHED_AS_NULL)) {
                throw new RuntimeException("Bad line: $line");
            }
            $program[] = [
                $matches['add'] !== null,
                (int)($matches['add'] ?? $matches['sub']),
                $matches['op'] ?? null,
                isset($matches['bound']) ? (int)$matches['bound'] : null,
            ];
        }

        return $program;
    }

    /**
     * @param array{int, int}[] $intervals
     *
     * @return array{int, int}[] the parts of the intervals within the limits
     */
    private function clip(array $intervals, int $low, int $high): array
    {
        $clipped = [];
        foreach ($intervals as [$from, $to]) {
            $from = max($from, $low);
            $to   = min($to, $high);
            if ($from <= $to) {
                $clipped[] = [$from, $to];
            }
        }

        return $clipped;
    }

    /**
     * @param array{int, int}[] $intervals
     *
     * @return array{int, int}[] sorted intervals with overlapping and adjacent ones joined
     */
    private function merge(array $intervals): array
    {
        sort($intervals);
        $merged = [];
        foreach ($intervals as [$from, $to]) {
            $last = count($merged) - 1;
            if ($last >= 0 && $from <= $merged[$last][1] + 1) {
                $merged[$last][1] = max($merged[$last][1], $to);
            } else {
                $merged[] = [$from, $to];
            }
        }

        return $merged;
    }
}
