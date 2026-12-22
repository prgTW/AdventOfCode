<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day1;

class Day1Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day1(__DIR__.'/../fixtures/2026/day1/day1_1.txt');
        self::assertSame(186276, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day1(__DIR__.'/../../input/2026/day1.txt');
        self::assertSame(206750750, $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day1(__DIR__.'/../fixtures/2026/day1/day1_1.txt');
        self::assertSame(193050, $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day1(__DIR__.'/../../input/2026/day1.txt');
        self::assertSame(25145320, $challenge->part2());
    }
}
