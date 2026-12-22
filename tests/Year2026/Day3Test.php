<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day3;

class Day3Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day3(__DIR__.'/../fixtures/2026/day3/day3_1.txt');
        self::assertSame(5, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day3(__DIR__.'/../../input/2026/day3.txt');
        self::assertSame(405, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day3(__DIR__.'/../fixtures/2026/day3/day3_2.txt');
        self::assertSame(196, $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day3(__DIR__.'/../../input/2026/day3.txt');
        self::assertSame(2433, $challenge->part2());
    }
}
