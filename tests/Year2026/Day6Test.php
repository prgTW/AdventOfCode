<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use prgTW\AdventOfCode\Impl\Year2026\Day6;

class Day6Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day6(__DIR__.'/../fixtures/2026/day6/day6_1.txt');
        self::assertSame(6, $challenge->part1());
    }

    /**
     * @depends testPart1TestInput
     */
    public function testPart1RealInput(): void
    {
        $challenge = new Day6(__DIR__.'/../../input/2026/day6.txt');
        self::assertSame(625, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day6(__DIR__.'/../fixtures/2026/day6/day6_1.txt');
        $anchors = [1 => [11, 20], 2 => [10, 22], 3 => [12, 20]];
        self::assertSame('12,22', $challenge->part2($anchors, 7));
    }

    /**
     * @depends testPart2TestInput
     */
    public function testPart2RealInput(): void
    {
        $challenge = new Day6(__DIR__.'/../../input/2026/day6.txt');
        self::assertSame('43,37', $challenge->part2());
    }
}
