<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Impl\Year2026;

use prgTW\AdventOfCode\Impl\Contracts\AbstractDayChallenge;

class Day7 extends AbstractDayChallenge
{
    private const RULE = '/^(\w+) is (?:at (-?\d+),(-?\d+)|([+-]\d+),([+-]\d+) from (\w+)|between (\w+) and (\w+))$/';

    public function part1(): string
    {
        [$x, $y] = $this->resolve('SHOVEL')['SHOVEL'];

        return self::format($x).','.self::format($y);
    }

    public function part2(): string
    {
        [$x, $y] = $this->solveSystem('X');

        return self::format($x).','.self::format($y);
    }

    /**
     * @return array<int, array{0: string, 1: array<int, string>}>
     */
    private function parseRules(): array
    {
        $rules = [];
        foreach ($this->lines() as $line) {
            $line = trim($line);
            if ($line !== '') {
                $rules[] = $this->parseLine($line);
            }
        }

        return $rules;
    }

    /**
     * @return array{0: string, 1: array<int, string>}
     */
    private function parseLine(string $line): array
    {
        if (preg_match(self::RULE, $line, $m) !== 1) {
            throw new \InvalidArgumentException($line);
        }
        $name = $m[1];
        if (($m[2] ?? '') !== '') {
            return [$name, ['at', (string)(int)$m[2], (string)(int)$m[3]]];
        }
        if (($m[6] ?? '') !== '') {
            return [$name, ['from', (string)(int)$m[4], (string)(int)$m[5], $m[6]]];
        }

        return [$name, ['between', $m[7], $m[8]]];
    }

    /**
     * @return array<string, array{0: array{0: string, 1: string}, 1: array{0: string, 1: string}}>
     */
    private function resolve(string $target): array
    {
        $pending = [];
        foreach ($this->parseRules() as [$name, $rule]) {
            $pending[$name] = $rule;
        }
        $known = [];
        while (!isset($known[$target])) {
            $progress = false;
            foreach (array_keys($pending) as $name) {
                $rule = $pending[$name];
                if ($rule[0] === 'at') {
                    $known[$name] = [self::rat($rule[1]), self::rat($rule[2])];
                } elseif ($rule[0] === 'from') {
                    if (!isset($known[$rule[3]])) {
                        continue;
                    }
                    [$baseX, $baseY] = $known[$rule[3]];
                    $known[$name] = [self::add($baseX, self::rat($rule[1])), self::add($baseY, self::rat($rule[2]))];
                } else {
                    if (!isset($known[$rule[1]], $known[$rule[2]])) {
                        continue;
                    }
                    [$aX, $aY] = $known[$rule[1]];
                    [$bX, $bY] = $known[$rule[2]];
                    $two = self::rat('2');
                    $known[$name] = [self::div(self::add($aX, $bX), $two), self::div(self::add($aY, $bY), $two)];
                }
                unset($pending[$name]);
                $progress = true;
            }
            if (!$progress) {
                throw new \RuntimeException('unresolvable target '.$target);
            }
        }

        return $known;
    }

    /**
     * @return array{0: array{0: string, 1: string}, 1: array{0: string, 1: string}}
     */
    private function solveSystem(string $target): array
    {
        $rules = $this->parseRules();
        $names = [];
        foreach ($rules as [$name, $rule]) {
            $names[$name] = true;
            if ($rule[0] === 'from') {
                $names[$rule[3]] = true;
            } elseif ($rule[0] === 'between') {
                $names[$rule[1]] = true;
                $names[$rule[2]] = true;
            }
        }
        $sorted = array_keys($names);
        sort($sorted, SORT_STRING);
        $index = array_flip($sorted);

        $pivots = [];
        foreach ($rules as [$name, $rule]) {
            if ($rule[0] === 'at') {
                $row = [$index[$name] => self::rat('1')];
                $bx = self::rat($rule[1]);
                $by = self::rat($rule[2]);
            } elseif ($rule[0] === 'from') {
                $row = [$index[$name] => self::rat('1'), $index[$rule[3]] => self::rat('-1')];
                $bx = self::rat($rule[1]);
                $by = self::rat($rule[2]);
            } else {
                $row = [
                    $index[$name] => self::rat('2'),
                    $index[$rule[1]] => self::rat('-1'),
                    $index[$rule[2]] => self::rat('-1'),
                ];
                $bx = self::rat('0');
                $by = self::rat('0');
            }

            while (true) {
                $c = null;
                foreach (array_keys($row) as $col) {
                    if (isset($pivots[$col])) {
                        $c = $col;
                        break;
                    }
                }
                if ($c === null) {
                    break;
                }
                $f = $row[$c];
                [$prow, $px, $py] = $pivots[$c];
                foreach ($prow as $k => $v) {
                    $row[$k] = self::sub($row[$k] ?? self::rat('0'), self::mul($f, $v));
                    if (self::isZero($row[$k])) {
                        unset($row[$k]);
                    }
                }
                $bx = self::sub($bx, self::mul($f, $px));
                $by = self::sub($by, self::mul($f, $py));
            }

            if ($row === []) {
                if (!self::isZero($bx) || !self::isZero($by)) {
                    throw new \RuntimeException('inconsistent system');
                }
                continue;
            }
            $c = min(array_keys($row));
            $f = $row[$c];
            $pivots[$c] = [
                array_map(static fn (array $v): array => self::div($v, $f), $row),
                self::div($bx, $f),
                self::div($by, $f),
            ];
        }

        $solved = [];
        $cols = array_keys($pivots);
        rsort($cols);
        foreach ($cols as $c) {
            [$prow, $bx, $by] = $pivots[$c];
            $others = array_values(array_filter(array_keys($prow), static fn (int $k): bool => $k !== $c));
            $ready = true;
            foreach ($others as $k) {
                if (!isset($solved[$k])) {
                    $ready = false;
                    break;
                }
            }
            if (!$ready) {
                continue;
            }
            foreach ($others as $k) {
                $bx = self::sub($bx, self::mul($prow[$k], $solved[$k][0]));
                $by = self::sub($by, self::mul($prow[$k], $solved[$k][1]));
            }
            $solved[$c] = [$bx, $by];
        }

        return $solved[$index[$target]];
    }

    /**
     * Exact rationals as [numerator, denominator] decimal strings, using bcmath.
     *
     * @return array{0: string, 1: string}
     */
    private static function rat(string $num, string $den = '1'): array
    {
        if (bccomp($den, '0') < 0) {
            $num = bcmul($num, '-1');
            $den = bcmul($den, '-1');
        }
        if (bccomp($num, '0') === 0) {
            return ['0', '1'];
        }
        $gcd = self::gcd(self::abs($num), $den);

        return [bcdiv($num, $gcd, 0), bcdiv($den, $gcd, 0)];
    }

    private static function gcd(string $a, string $b): string
    {
        while (bccomp($b, '0') !== 0) {
            [$a, $b] = [$b, bcmod($a, $b)];
        }

        return $a;
    }

    private static function abs(string $num): string
    {
        return bccomp($num, '0') < 0 ? bcmul($num, '-1') : $num;
    }

    /**
     * @param array{0: string, 1: string} $a
     * @param array{0: string, 1: string} $b
     * @return array{0: string, 1: string}
     */
    private static function add(array $a, array $b): array
    {
        return self::rat(bcadd(bcmul($a[0], $b[1]), bcmul($b[0], $a[1])), bcmul($a[1], $b[1]));
    }

    /**
     * @param array{0: string, 1: string} $a
     * @param array{0: string, 1: string} $b
     * @return array{0: string, 1: string}
     */
    private static function sub(array $a, array $b): array
    {
        return self::rat(bcsub(bcmul($a[0], $b[1]), bcmul($b[0], $a[1])), bcmul($a[1], $b[1]));
    }

    /**
     * @param array{0: string, 1: string} $a
     * @param array{0: string, 1: string} $b
     * @return array{0: string, 1: string}
     */
    private static function mul(array $a, array $b): array
    {
        return self::rat(bcmul($a[0], $b[0]), bcmul($a[1], $b[1]));
    }

    /**
     * @param array{0: string, 1: string} $a
     * @param array{0: string, 1: string} $b
     * @return array{0: string, 1: string}
     */
    private static function div(array $a, array $b): array
    {
        return self::rat(bcmul($a[0], $b[1]), bcmul($a[1], $b[0]));
    }

    /**
     * @param array{0: string, 1: string} $a
     */
    private static function isZero(array $a): bool
    {
        return bccomp($a[0], '0') === 0;
    }

    /**
     * @param array{0: string, 1: string} $a
     */
    private static function format(array $a): string
    {
        return $a[1] === '1' ? $a[0] : $a[0].'/'.$a[1];
    }
}
