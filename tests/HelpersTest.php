<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class HelpersTest extends TestCase
{
    public function testEnvDefaultWhenMissing(): void
    {
        $this->assertSame('x', env('THIS_KEY_DOES_NOT_EXIST', 'x'));
    }

    public function testLoadEnvLoadsValues(): void
    {
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'simplestore-test.env';
        file_put_contents($tmp, "FOO=bar\nHELLO=\"world\"\n");
        loadEnv($tmp);
        @unlink($tmp);

        $this->assertSame('bar', env('FOO'));
        $this->assertSame('world', env('HELLO'));
    }
}

