<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day9;

class Day9Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day9(__DIR__.'/../fixtures/2026/day9/day9_1.txt');
        self::assertSame(1853455, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day9(__DIR__.'/../../input/2026/day9.txt');
        self::assertSame(7963537566, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day9(__DIR__.'/../fixtures/2026/day9/day9_2.txt');
        self::assertSame(662985, $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day9(__DIR__.'/../../input/2026/day9.txt');
        self::assertSame(8696103807, $challenge->part2());
    }
}
