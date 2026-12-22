<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day11;

class Day11Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day11(__DIR__.'/../fixtures/2026/day11/day11_1.txt');
        self::assertSame(3545, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day11(__DIR__.'/../../input/2026/day11.txt');
        self::assertSame(7411264, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day11(__DIR__.'/../fixtures/2026/day11/day11_1.txt');
        self::assertSame(40, $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day11(__DIR__.'/../../input/2026/day11.txt');
        self::assertSame(150079585754576, $challenge->part2());
    }
}
