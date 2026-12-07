<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

/**
 * Replays the TextTest fixture over thirty days and compares it with the recorded output.
 * It guards the whole inventory at once whenever the code is refactored.
 */
class GoldenMasterTest extends TestCase
{
    public function testThirtyDaysOfTheTextTestFixtureMatchTheRecordedOutput(): void
    {
        $argv = ['', '30'];

        ob_start();
        include __DIR__ . '/../fixtures/texttest_fixture.php';
        $actualOutput = (string) ob_get_clean();

        $recordedOutput = (string) file_get_contents(__DIR__ . '/golden-master/texttest-fixture-30-days.txt');

        $this->assertSame($this->withUnixLineEndings($recordedOutput), $this->withUnixLineEndings($actualOutput));
    }

    private function withUnixLineEndings(string $text): string
    {
        return str_replace("\r\n", "\n", $text);
    }
}
