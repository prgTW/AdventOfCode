<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day2;

class Day2Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day2(__DIR__.'/../fixtures/2026/day2/day2_1.txt');
        self::assertSame(16, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day2(__DIR__.'/../../input/2026/day2.txt');
        self::assertSame(3840, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day2(__DIR__.'/../fixtures/2026/day2/day2_2.txt');
        self::assertSame(32, $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day2(__DIR__.'/../../input/2026/day2.txt');
        self::assertSame(6493, $challenge->part2());
    }
}
