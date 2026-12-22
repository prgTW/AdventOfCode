<?php

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;
use RuntimeException;

class Day10 extends AbstractDayChallenge
{
    private const DIRS = [[1, 0], [-1, 0], [0, 1], [0, -1]];

    public function part1(): int
    {
        $product = 1;
        foreach ($this->regions() as $region) {
            $product *= $this->regionCost($region);
        }

        return $product;
    }

    public function part2(): int
    {
        $product = 1;
        foreach ($this->regions() as $region) {
            $product *= $this->broadcastCost($region);
        }

        return $product;
    }

    /**
     * @return iterable<string[]>
     */
    private function regions(): iterable
    {
        foreach (explode("\n\n", trim($this->input, "\n")) as $block) {
            yield explode("\n", $block);
        }
    }

    /**
     * @param string[] $grid
     *
     * @return array<string, array{int, int}> positions of the given tiles, in reading order
     */
    private function find(array $grid, string $tile): array
    {
        $found = [];
        foreach ($grid as $r => $row) {
            for ($c = 0, $length = strlen($row); $c < $length; ++$c) {
                if ($row[$c] === $tile) {
                    $found["$r,$c"] = [$r, $c];
                }
            }
        }

        return $found;
    }

    /**
     * Breadth-first walk over the tiles reachable from the start.
     *
     * @param string[]        $grid
     * @param array{int, int} $start
     *
     * @return array{array<int, array{int, int}>, array<string, int>, array<string, int>}
     *         cells in visiting order, cell numbers and distances by position
     */
    private function explore(array $grid, array $start): array
    {
        $key      = "$start[0],$start[1]";
        $cells    = [$start];
        $index    = [$key => 0];
        $distance = [$key => 0];
        for ($i = 0; $i < count($cells); ++$i) {
            [$r, $c] = $cells[$i];
            foreach (self::DIRS as [$dr, $dc]) {
                $nr = $r + $dr;
                $nc = $c + $dc;
                if (isset($index["$nr,$nc"]) || ($grid[$nr][$nc] ?? '#') === '#' || $nr < 0 || $nc < 0) {
                    continue;
                }
                $index["$nr,$nc"]    = count($cells);
                $distance["$nr,$nc"] = $distance["$r,$c"] + 1;
                $cells[]             = [$nr, $nc];
            }
        }

        return [$cells, $index, $distance];
    }

    /**
     * @param string[] $grid
     */
    private function regionCost(array $grid): int
    {
        $shelters = $this->find($grid, 'S');
        $cost     = [];
        foreach ($this->find($grid, '@') as $robot) {
            [, , $distance] = $this->explore($grid, $robot);
            $row            = [];
            foreach ($shelters as $position => $shelter) {
                $row[] = $distance[$position] ?? 10 ** 9;
            }
            $cost[] = $row;
        }

        return $this->assignment($cost);
    }

    /**
     * Hungarian algorithm for the minimal cost of a square assignment problem.
     *
     * @param int[][] $cost
     */
    private function assignment(array $cost): int
    {
        $n   = count($cost);
        $u   = array_fill(0, $n + 1, 0);
        $v   = array_fill(0, $n + 1, 0);
        $p   = array_fill(0, $n + 1, 0);
        $way = array_fill(0, $n + 1, 0);
        for ($i = 1; $i <= $n; ++$i) {
            $p[0] = $i;
            $j0   = 0;
            $minv = array_fill(0, $n + 1, PHP_INT_MAX);
            $used = array_fill(0, $n + 1, false);
            do {
                $used[$j0] = true;
                $i0        = $p[$j0];
                $delta     = PHP_INT_MAX;
                $j1        = 0;
                for ($j = 1; $j <= $n; ++$j) {
                    if ($used[$j]) {
                        continue;
                    }
                    $current = $cost[$i0 - 1][$j - 1] - $u[$i0] - $v[$j];
                    if ($current < $minv[$j]) {
                        $minv[$j] = $current;
                        $way[$j]  = $j0;
                    }
                    if ($minv[$j] < $delta) {
                        $delta = $minv[$j];
                        $j1    = $j;
                    }
                }
                for ($j = 0; $j <= $n; ++$j) {
                    if ($used[$j]) {
                        $u[$p[$j]] += $delta;
                        $v[$j]     -= $delta;
                    } else {
                        $minv[$j] -= $delta;
                    }
                }
                $j0 = $j1;
            } while ($p[$j0] !== 0);
            do {
                $j1     = $way[$j0];
                $p[$j0] = $p[$j1];
                $j0     = $j1;
            } while ($j0 !== 0);
        }

        return -$v[0];
    }

    /**
     * @param string[] $grid
     *
     * @return array{int[][][], int[]} per robot the cell reached from each cell in each direction,
     *                                 and per robot the cell of its shelter
     */
    private function components(array $grid): array
    {
        $tables   = [];
        $shelters = [];
        foreach ($this->find($grid, '@') as $robot) {
            [$cells, $index] = $this->explore($grid, $robot);
            $table           = [[], [], [], []];
            foreach ($cells as $i => [$r, $c]) {
                foreach (self::DIRS as $d => [$dr, $dc]) {
                    $nr          = $r + $dr;
                    $nc          = $c + $dc;
                    $table[$d][] = $index["$nr,$nc"] ?? $i;
                }
                if ($grid[$r][$c] === 'S') {
                    $shelters[count($tables)] ??= $i;
                }
            }
            $tables[] = $table;
        }

        return [$tables, $shelters];
    }

    /**
     * Pattern database: exact distances to the shelters for a few robots on their own.
     *
     * @param int[][][][] $tables
     * @param int[]       $shelters
     * @param int[]       $members
     *
     * @return array{array<int, int>, int[]} multiplier per member and distance per state of the group
     */
    private function groupDistances(array $tables, array $shelters, array $members): array
    {
        $multipliers = [];
        $total       = 1;
        $goal        = 0;
        $previous    = [];
        foreach ($members as $m) {
            $multipliers[$m] = $total;
            $goal            += $shelters[$m] * $total;
            foreach ($tables[$m] as $d => $table) {
                $previous[$d][$m] = array_fill(0, count($table), []);
                foreach ($table as $from => $to) {
                    $previous[$d][$m][$to][] = $from * $total;
                }
            }
            $total *= count($tables[$m][0]);
        }

        $distance        = array_fill(0, $total, -1);
        $distance[$goal] = 0;
        $frontier        = [$goal];
        for ($steps = 1; $frontier; ++$steps) {
            $next = [];
            foreach ($frontier as $code) {
                $digits = [];
                $rest   = $code;
                foreach ($members as $m) {
                    $size       = count($tables[$m][0]);
                    $digits[$m] = $rest % $size;
                    $rest       = intdiv($rest, $size);
                }
                foreach ($previous as $perRobot) {
                    $codes = [0];
                    foreach ($members as $m) {
                        $combined = [];
                        foreach ($perRobot[$m][$digits[$m]] as $from) {
                            foreach ($codes as $partial) {
                                $combined[] = $partial + $from;
                            }
                        }
                        if (!$combined) {
                            continue 2;
                        }
                        $codes = $combined;
                    }
                    foreach ($codes as $predecessor) {
                        if ($distance[$predecessor] < 0) {
                            $distance[$predecessor] = $steps;
                            $next[]                 = $predecessor;
                        }
                    }
                }
            }
            $frontier = $next;
        }

        return [$multipliers, $distance];
    }

    /**
     * A* over the positions of all robots, encoded as one mixed radix number.
     *
     * @param string[] $grid
     */
    private function broadcastCost(array $grid): int
    {
        [$tables, $shelters] = $this->components($grid);
        $count               = count($tables);

        $groups = [];
        $chunk  = [];
        foreach ($tables as $i => $table) {
            $chunk[] = $i;
            $large   = count($chunk) === 3 && count($table[0]) > 200;
            if (count($chunk) === 4 || $large || $i === $count - 1) {
                $groups[] = $this->groupDistances($tables, $shelters, $chunk);
                $chunk    = [];
            }
        }

        $sizes       = [];
        $multipliers = [];
        $total       = 1;
        $goal        = 0;
        foreach ($tables as $i => $table) {
            $sizes[$i]       = count($table[0]);
            $multipliers[$i] = $total;
            $goal            += $shelters[$i] * $total;
            $total           *= $sizes[$i];
        }
        if (!is_int($total)) {
            throw new RuntimeException('Too many states to encode in an integer');
        }

        $heuristic = static function (array $positions) use ($groups): int {
            $best = 0;
            foreach ($groups as [$groupMultipliers, $distance]) {
                $code = 0;
                foreach ($groupMultipliers as $m => $multiplier) {
                    $code += $positions[$m] * $multiplier;
                }
                if ($distance[$code] > $best) {
                    $best = $distance[$code];
                }
            }

            return $best;
        };

        // All robots start in the first cell of their area, so the start state is 0.
        $estimate = $heuristic(array_fill(0, $count, 0));
        $bestCost = [0 => 0];
        $buckets  = [$estimate => [0]];

        // The heuristic is consistent, so the estimated total cost never decreases.
        for ($f = $estimate; $buckets; ++$f) {
            while (!empty($buckets[$f])) {
                $state     = array_pop($buckets[$f]);
                $g         = $bestCost[$state];
                $positions = [];
                $rest      = $state;
                foreach ($sizes as $i => $size) {
                    $positions[$i] = $rest % $size;
                    $rest          = intdiv($rest, $size);
                }
                if ($state === $goal) {
                    return $g;
                }
                if ($g + $heuristic($positions) < $f) {
                    continue;
                }
                ++$g;
                for ($d = 0; $d < 4; ++$d) {
                    $moved = [];
                    $next  = 0;
                    foreach ($positions as $i => $position) {
                        $moved[$i] = $tables[$i][$d][$position];
                        $next      += $moved[$i] * $multipliers[$i];
                    }
                    if (isset($bestCost[$next]) && $bestCost[$next] <= $g) {
                        continue;
                    }
                    $bestCost[$next]                     = $g;
                    $buckets[$g + $heuristic($moved)][] = $next;
                }
            }
            unset($buckets[$f]);
        }

        throw new RuntimeException('Shelters cannot be reached');
    }
}
