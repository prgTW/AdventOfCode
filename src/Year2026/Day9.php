<?php

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;
use RuntimeException;

class Day9 extends AbstractDayChallenge
{
    private const NORTH = 1;
    private const EAST  = 2;
    private const SOUTH = 4;
    private const WEST  = 8;

    // Bit number of a shape in a domain mask; the search tries shapes in this order.
    private const SHAPES = ['#', '-', '7', 'F', 'J', 'L', '|'];
    private const LINKS  = [
        0,
        self::EAST | self::WEST,
        self::SOUTH | self::WEST,
        self::SOUTH | self::EAST,
        self::NORTH | self::WEST,
        self::NORTH | self::EAST,
        self::NORTH | self::SOUTH,
    ];
    private const COST = [0, 3, 7, 5, 13, 11, 2];

    private const OBSTRUCTION = 1 << 0;
    private const ANY_TRACE   = 0b1111110;

    private int $rows;
    private int $cols;
    private int $width;

    /** @var int[] domain mask per cell, with a border of obstructions around the board */
    private array $domains;

    /** @var int number of cells that are not obstructions */
    private int $total;

    /** @var int[] directions in which some shape of a domain mask has a link */
    private array $canLink = [];

    /** @var int[] directions in which some shape of a domain mask has no link */
    private array $canSkip = [];

    /** @var int[] shapes per (required links << 4 | allowed links) */
    private array $fitting = [];

    /** @var int[] shape number per single-shape domain mask */
    private array $shapeOf = [];

    /** @var int[] directions of the links of a single-shape domain mask */
    private array $linksOf = [];

    /** @var array{int, int}[] changed cells with their previous domains */
    private array $trail = [];

    public function part1(): int
    {
        $this->load();
        $this->propagate($this->cells());

        return $this->printTime();
    }

    public function part2(): int
    {
        $this->load();
        if (!$this->propagate($this->cells())) {
            throw new RuntimeException('Contradiction');
        }
        if (!$this->search($this->width + 1)) {
            throw new RuntimeException('No single loop found');
        }

        return $this->printTime();
    }

    private function load(): void
    {
        $grid        = array_values(array_filter(iterator_to_array($this->lines()), 'trim'));
        $this->rows  = count($grid);
        $this->cols  = strlen($grid[0]);
        $this->width = $this->cols + 2;
        $this->total = 0;
        $this->trail = [];

        $this->domains = array_fill(0, ($this->rows + 2) * $this->width, self::OBSTRUCTION);
        foreach ($grid as $r => $line) {
            for ($c = 0; $c < $this->cols; ++$c) {
                $this->domains[($r + 1) * $this->width + $c + 1] = $line[$c] === '.'
                    ? self::ANY_TRACE
                    : 1 << array_search($line[$c], self::SHAPES, true);
                $this->total += (int)($line[$c] !== '#');
            }
        }

        for ($mask = 0; $mask < 1 << count(self::SHAPES); ++$mask) {
            $this->canLink[$mask] = 0;
            $this->canSkip[$mask] = 0;
            foreach (self::LINKS as $shape => $links) {
                if ($mask & (1 << $shape)) {
                    $this->canLink[$mask] |= $links;
                    $this->canSkip[$mask] |= 15 ^ $links;
                }
            }
        }
        for ($key = 0; $key < 256; ++$key) {
            $required            = $key >> 4;
            $allowed             = $key & 15;
            $this->fitting[$key] = 0;
            foreach (self::LINKS as $shape => $links) {
                if (($links & $required) === $required && ($links & $allowed) === $links) {
                    $this->fitting[$key] |= 1 << $shape;
                }
            }
        }
        foreach (self::LINKS as $shape => $links) {
            $this->shapeOf[1 << $shape] = $shape;
            $this->linksOf[1 << $shape] = $links;
        }
    }

    /**
     * @return int[]
     */
    private function cells(): array
    {
        $cells = [];
        for ($r = 1; $r <= $this->rows; ++$r) {
            for ($c = 1; $c <= $this->cols; ++$c) {
                $cells[] = $r * $this->width + $c;
            }
        }

        return $cells;
    }

    /**
     * @param int[] $todo cells to re-check
     */
    private function propagate(array $todo): bool
    {
        $width = $this->width;
        $end   = ($this->rows + 1) * $width;

        while ($todo) {
            $cell    = array_pop($todo);
            $column  = $cell % $width;
            $current = $this->domains[$cell];
            if ($cell < $width || $cell >= $end || $column === 0 || $column === $width - 1) {
                continue;
            }

            $north = $this->domains[$cell - $width];
            $east  = $this->domains[$cell + 1];
            $south = $this->domains[$cell + $width];
            $west  = $this->domains[$cell - 1];

            $allowed = (($this->canLink[$north] & self::SOUTH) ? self::NORTH : 0)
                | (($this->canLink[$east] & self::WEST) ? self::EAST : 0)
                | (($this->canLink[$south] & self::NORTH) ? self::SOUTH : 0)
                | (($this->canLink[$west] & self::EAST) ? self::WEST : 0);
            $required = (($this->canSkip[$north] & self::SOUTH) ? 0 : self::NORTH)
                | (($this->canSkip[$east] & self::WEST) ? 0 : self::EAST)
                | (($this->canSkip[$south] & self::NORTH) ? 0 : self::SOUTH)
                | (($this->canSkip[$west] & self::EAST) ? 0 : self::WEST);

            $keep = $current & $this->fitting[$required << 4 | $allowed];
            if ($keep === $current) {
                continue;
            }
            if ($keep === 0) {
                return false;
            }

            $this->trail[]        = [$cell, $current];
            $this->domains[$cell] = $keep;
            $todo[]               = $cell - $width;
            $todo[]               = $cell + 1;
            $todo[]               = $cell + $width;
            $todo[]               = $cell - 1;
        }

        return true;
    }

    private function search(int $from): bool
    {
        $end = ($this->rows + 1) * $this->width;
        for ($cell = $from; $cell < $end; ++$cell) {
            $domain = $this->domains[$cell];
            if ($domain & ($domain - 1)) {
                break;
            }
        }
        if ($cell === $end) {
            return $this->isSingleLoop();
        }

        for ($options = $this->domains[$cell]; $options; $options &= $options - 1) {
            $mark                 = count($this->trail);
            $this->trail[]        = [$cell, $this->domains[$cell]];
            $this->domains[$cell] = $options & -$options;

            $width = $this->width;
            $valid = $this->propagate([$cell - $width, $cell + 1, $cell + $width, $cell - 1])
                && !$this->hasEarlyLoop($mark);
            if ($valid && $this->search($cell + 1)) {
                return true;
            }

            while (count($this->trail) > $mark) {
                [$changed, $previous]    = array_pop($this->trail);
                $this->domains[$changed] = $previous;
            }
        }

        return false;
    }

    /**
     * A loop closed by the latest changes has to go through one of the changed cells.
     */
    private function hasEarlyLoop(int $mark): bool
    {
        $seen = [];
        for ($i = count($this->trail) - 1; $i >= $mark; --$i) {
            $start = $this->trail[$i][0];
            if (isset($seen[$start]) || empty($this->linksOf[$this->domains[$start]])) {
                continue;
            }
            $length = $this->loopLength($start, $seen);
            if ($length > 0 && $length < $this->total) {
                return true;
            }
        }

        return false;
    }

    /**
     * Follows the trace from a cell with a known shape.
     *
     * @param array<int, true> $seen
     *
     * @return int length of the loop, or 0 when the trace does not come back
     */
    private function loopLength(int $start, array &$seen): int
    {
        $cell   = $start;
        $links  = $this->linksOf[$this->domains[$cell]];
        $out    = $links & -$links;
        $length = 0;

        do {
            $seen[$cell] = true;
            ++$length;

            if ($out === self::NORTH) {
                $cell -= $this->width;
                $back = self::SOUTH;
            } elseif ($out === self::EAST) {
                ++$cell;
                $back = self::WEST;
            } elseif ($out === self::SOUTH) {
                $cell += $this->width;
                $back = self::NORTH;
            } else {
                --$cell;
                $back = self::EAST;
            }

            if ($cell === $start) {
                return $length;
            }
            $domain = $this->domains[$cell];
            if (isset($seen[$cell]) || !isset($this->linksOf[$domain])) {
                return 0;
            }
            $out = $this->linksOf[$domain] ^ $back;
        } while (true);
    }

    private function isSingleLoop(): bool
    {
        $traces = [];
        foreach ($this->cells() as $cell) {
            if ($this->linksOf[$this->domains[$cell]]) {
                $traces[] = $cell;
            }
        }
        if (!$traces) {
            return false;
        }

        $seen = [];

        return $this->loopLength($traces[0], $seen) === count($traces);
    }

    private function printTime(): int
    {
        $sum = 0;
        for ($r = 0; $r < $this->rows; ++$r) {
            for ($c = 0; $c < $this->cols; ++$c) {
                $domain = $this->domains[($r + 1) * $this->width + $c + 1];
                if (isset($this->shapeOf[$domain])) {
                    $sum += self::COST[$this->shapeOf[$domain]] * (1 + $r + 1000 * $c);
                }
            }
        }

        return $sum;
    }
}
