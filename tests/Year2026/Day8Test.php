<?php

declare(strict_types=1);

namespace prgTW\AdventOfCode\Tests\Year2026;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Depends;
use prgTW\AdventOfCode\Impl\Year2026\Day8;

class Day8Test extends TestCase
{
    public function testPart1TestInput(): void
    {
        $challenge = new Day8(__DIR__.'/../fixtures/2026/day8/day8_1.txt');
        self::assertSame('dceacbed', $challenge->part1());
    }

    #[Depends('testPart1TestInput')]
    public function testPart1RealInput(): void
    {
        $challenge = new Day8(__DIR__.'/../../input/2026/day8.txt');
        self::assertSame('gfdnbpnvpfdnvrgf', $challenge->part1());
    }

    public function testPart2TestInput(): void
    {
        $challenge = new Day8(__DIR__.'/../fixtures/2026/day8/day8_1.txt');
        self::assertSame('edebcaac', $challenge->part2());
    }

    #[Depends('testPart2TestInput')]
    public function testPart2RealInput(): void
    {
        $challenge = new Day8(__DIR__.'/../../input/2026/day8.txt');
        self::assertSame('fpvnbprgndfpvbpr', $challenge->part2());
    }
}
