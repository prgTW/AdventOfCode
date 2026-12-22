<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day5;

class Day5Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day5(__DIR__.'/../fixtures/2026/day5/day5_1.txt');
        self::assertSame(4268, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day5(__DIR__.'/../../input/2026/day5.txt');
        self::assertSame(23672, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day5(__DIR__.'/../fixtures/2026/day5/day5_1.txt');
        self::assertSame(35332647, $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day5(__DIR__.'/../../input/2026/day5.txt');
        self::assertSame(40676585, $challenge->part2());
    }
}
