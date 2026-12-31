<?php

namespace Loco\Tests\Meta;

use PHPUnit\Framework\Attributes\Group;

/**
 * Tests PSR-2 code style of all files.
 */
#[Group('meta')]
class CodeStyleTest extends \PHPUnit\Framework\TestCase
{
    /**
     * Find path to php-cs-fixer executable
     */
    private function findLinter(): string
    {
        foreach (['cs-fixer','php-cs-fixer','php-cs-fixer.phar'] as $name) {
            if ($command = rtrim(shell_exec('which '.$name))) {
                return $command;
            }
        }
        $this->markTestSkipped('Install php-cs-fixer or run with --exclude-group meta');
    }

    public function testCodeStyleLinterPasses(): void
    {
        $executable = $this->findLinter();
        foreach (['src','dev','tests','example'] as $name) {
            $path = realpath(__DIR__.'/../../'.$name);
            $this->assertTrue(is_dir($path), 'Failed to find "'.$name.'" directory');
            $command = $executable.' fix '.escapeshellarg($path).' --dry-run --quiet';
            exec($command, $output, $code);
            $this->assertSame(0, $code, 'Invalid PSR-2: fix with `'.basename($executable).' fix '.$name.'`');
        }
    }
}
