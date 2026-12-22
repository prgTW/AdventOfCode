<?php

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;
use SplMinHeap;
use UnexpectedValueException;

class Day12 extends AbstractDayChallenge
{
    private const INF      = 1 << 60;
    private const TOP_ROOM = 'T';
    private const NORTH    = 0;
    private const EAST     = 1;
    private const SOUTH    = 2;
    private const WEST     = 3;

    public function part1(int $expansions = 8): int
    {
        [$templates, $shapes] = $this->parseRooms();

        $costs   = [];
        $entries = [];
        foreach ($shapes as $name => $shape) {
            [$costs[$name], $entries[$name]] = $this->shapeTables($shape);
        }

        for ($expansion = 0; $expansion < $expansions; ++$expansion) {
            $nextCosts   = [];
            $nextEntries = [];
            foreach ($templates as $name => $template) {
                [$nextCosts[$name], $nextEntries[$name]] = $this->templateTables($template, $costs, $entries);
            }
            $costs   = $nextCosts;
            $entries = $nextEntries;
        }

        return $this->crossingDistance($templates[self::TOP_ROOM], $costs, $entries);
    }

    /**
     * @return array{array<string[]>, array<string[]>}
     */
    private function parseRooms(): array
    {
        $rooms = [];
        $name  = null;
        foreach ($this->lines() as $line) {
            $line = trim($line);
            if ('' === $line) {
                continue;
            }
            if (preg_match('/^Room "(.)":$/', $line, $matches)) {
                $name         = $matches[1];
                $rooms[$name] = [];
            } elseif (null !== $name) {
                $rooms[$name][] = $line;
            }
        }

        $templates = [];
        $shapes    = [];
        foreach ($rooms as $name => $rows) {
            $size = intdiv(count($rows), 2);
            if (count($rows) !== 2 * $size || array_filter($rows, fn (string $row) => strlen($row) !== $size)) {
                throw new UnexpectedValueException('Bad room '.$name);
            }
            $templates[$name] = array_slice($rows, 0, $size);
            $shapes[$name]    = array_slice($rows, $size);
        }

        return [$templates, $shapes];
    }

    private function portCells(int $size): array
    {
        $middle = intdiv($size, 2);

        return [
            self::NORTH => [0, $middle],
            self::EAST  => [$middle, $size - 1],
            self::SOUTH => [$size - 1, $middle],
            self::WEST  => [$middle, 0],
        ];
    }

    private function sideCells(int $size, int $side): array
    {
        $cells = [];
        for ($i = 0; $i < $size; ++$i) {
            $cells[] = match ($side) {
                self::NORTH => [0, $i],
                self::EAST  => [$i, $size - 1],
                self::SOUTH => [$size - 1, $i],
                self::WEST  => [$i, 0],
            };
        }

        return $cells;
    }

    private function breadthFirstSearch(array $grid, array $sources): array
    {
        $size     = count($grid);
        $distance = array_fill(0, $size, array_fill(0, $size, self::INF));
        $queue    = [];
        foreach ($sources as [$row, $column]) {
            if ('.' === $grid[$row][$column] && self::INF === $distance[$row][$column]) {
                $distance[$row][$column] = 0;
                $queue[]                 = [$row, $column];
            }
        }

        for ($head = 0; $head < count($queue); ++$head) {
            [$row, $column] = $queue[$head];
            foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$rowStep, $columnStep]) {
                $nextRow    = $row + $rowStep;
                $nextColumn = $column + $columnStep;
                if ($nextRow >= 0 && $nextRow < $size && $nextColumn >= 0 && $nextColumn < $size
                    && '.' === $grid[$nextRow][$nextColumn] && self::INF === $distance[$nextRow][$nextColumn]) {
                    $distance[$nextRow][$nextColumn] = $distance[$row][$column] + 1;
                    $queue[]                         = [$nextRow, $nextColumn];
                }
            }
        }

        return $distance;
    }

    /**
     * @return array{int[][], int[][]} port to port distances and side to port distances
     */
    private function shapeTables(array $shape): array
    {
        $size    = count($shape);
        $ports   = $this->portCells($size);
        $costs   = [];
        $entries = [];
        foreach ($ports as $from => $port) {
            $distance = $this->breadthFirstSearch($shape, [$port]);
            foreach ($ports as $to => [$row, $column]) {
                $costs[$from][$to] = $distance[$row][$column];
            }
        }
        foreach (array_keys($ports) as $side) {
            $distance = $this->breadthFirstSearch($shape, $this->sideCells($size, $side));
            foreach ($ports as $to => [$row, $column]) {
                $entries[$side][$to] = $distance[$row][$column];
            }
        }

        return [$costs, $entries];
    }

    /**
     * @param array<int, int> $sources start distance by node, where node is cell * 4 + port
     */
    private function dijkstra(array $template, array $costs, array $sources): array
    {
        $size     = count($template);
        $distance = array_fill(0, 4 * $size * $size, self::INF);
        $heap     = new SplMinHeap();
        foreach ($sources as $node => $start) {
            $distance[$node] = $start;
            $heap->insert([$start, $node]);
        }

        while (!$heap->isEmpty()) {
            [$current, $node] = $heap->extract();
            if ($current > $distance[$node]) {
                continue;
            }
            $cell   = $node >> 2;
            $port   = $node & 3;
            $row    = intdiv($cell, $size);
            $column = $cell % $size;

            foreach ($costs[$template[$row][$column]][$port] as $exit => $cost) {
                if ($exit !== $port && $cost < self::INF) {
                    $next = $cell * 4 + $exit;
                    if ($current + $cost < $distance[$next]) {
                        $distance[$next] = $current + $cost;
                        $heap->insert([$current + $cost, $next]);
                    }
                }
            }

            $neighbour = match (true) {
                self::EAST === $port && $column + 1 < $size => ($cell + 1) * 4 + self::WEST,
                self::WEST === $port && $column > 0         => ($cell - 1) * 4 + self::EAST,
                self::SOUTH === $port && $row + 1 < $size   => ($cell + $size) * 4 + self::NORTH,
                self::NORTH === $port && $row > 0           => ($cell - $size) * 4 + self::SOUTH,
                default                                     => null,
            };
            if (null !== $neighbour && $current + 1 < $distance[$neighbour]) {
                $distance[$neighbour] = $current + 1;
                $heap->insert([$current + 1, $neighbour]);
            }
        }

        return $distance;
    }

    /**
     * @return array{int[][], int[][]} port to port distances and side to port distances
     */
    private function templateTables(array $template, array $childCosts, array $childEntries): array
    {
        $size  = count($template);
        $ports = $this->portCells($size);
        $nodes = [];
        foreach ($ports as $port => [$row, $column]) {
            $nodes[$port] = ($row * $size + $column) * 4 + $port;
        }

        $costs = [];
        foreach ($nodes as $from => $node) {
            $distance = $this->dijkstra($template, $childCosts, [$node => 0]);
            foreach ($nodes as $to => $target) {
                $costs[$from][$to] = $distance[$target];
            }
        }

        $entries = [];
        foreach (array_keys($ports) as $side) {
            $sources = [];
            foreach ($this->sideCells($size, $side) as [$row, $column]) {
                foreach ($childEntries[$template[$row][$column]][$side] as $port => $start) {
                    if ($start < self::INF) {
                        $sources[($row * $size + $column) * 4 + $port] = $start;
                    }
                }
            }
            $distance = $this->dijkstra($template, $childCosts, $sources);
            foreach ($nodes as $to => $target) {
                $entries[$side][$to] = $distance[$target];
            }
        }

        return [$costs, $entries];
    }

    private function crossingDistance(array $template, array $childCosts, array $childEntries): int
    {
        $size    = count($template);
        $sources = [];
        for ($row = 0; $row < $size; ++$row) {
            foreach ($childEntries[$template[$row][0]][self::WEST] as $port => $start) {
                if ($start < self::INF) {
                    $sources[$row * $size * 4 + $port] = $start;
                }
            }
        }
        $distance = $this->dijkstra($template, $childCosts, $sources);

        $best = self::INF;
        for ($row = 0; $row < $size; ++$row) {
            foreach ($childEntries[$template[$row][$size - 1]][self::EAST] as $port => $finish) {
                $reached = $distance[($row * $size + $size - 1) * 4 + $port];
                if ($reached < self::INF && $finish < self::INF) {
                    $best = min($best, $reached + $finish);
                }
            }
        }

        return $best;
    }
}
