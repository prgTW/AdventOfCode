<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day12;

class Day12Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day12(__DIR__.'/../fixtures/2026/day12/day12_1.txt');
        self::assertSame(40, $challenge->part1(0));
        self::assertSame(19472200, $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day12(__DIR__.'/../../input/2026/day12.txt');
        self::assertSame(908905322234438, $challenge->part1());
    }
}
