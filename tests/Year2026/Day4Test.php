<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day4;

class Day4Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day4(__DIR__.'/../fixtures/2026/day4/day4_1.txt');
        self::assertSame(16, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day4(__DIR__.'/../../input/2026/day4.txt');
        self::assertSame(7971, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day4(__DIR__.'/../fixtures/2026/day4/day4_2.txt');
        self::assertSame(16, $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day4(__DIR__.'/../../input/2026/day4.txt');
        self::assertSame(1655, $challenge->part2());
    }
}
