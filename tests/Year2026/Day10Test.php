<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day10;

class Day10Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day10(__DIR__.'/../fixtures/2026/day10/day10_1.txt');
        self::assertSame(48384, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day10(__DIR__.'/../../input/2026/day10.txt');
        self::assertSame(46464897024, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day10(__DIR__.'/../fixtures/2026/day10/day10_1.txt');
        self::assertSame(11424, $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day10(__DIR__.'/../../input/2026/day10.txt');
        self::assertSame(937186875, $challenge->part2());
    }
}
