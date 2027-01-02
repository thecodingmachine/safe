<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Safe\Exceptions\FilesystemException;
use Safe\Exceptions\PcreException;

class SpecialCasesTest extends TestCase
{

    public function testPregReplace(): void
    {
        $this->expectException(PcreException::class);
        $this->expectExceptionMessage('PREG_BAD_UTF8_ERROR: Invalid UTF8 character');
        \Safe\preg_replace("/([\s,]+)/u", "foo", "\xc3\x28");
    }

    public function testFgetcsvWithTrailingNewline(): void
    {
        if (($handle = \fopen(__DIR__."/csv/test.csv", "r")) === false) {
            throw new \RuntimeException('Test file could not be opened.');
        }

        while (($data = \Safe\fgetcsv($handle, 1000, ",")) !== false) {
            $this->assertEquals(['test', 'test'], $data);
        }
        \fclose($handle);
    }

    public function testFgetcsvReturnFalseonEndOfFile(): void
    {
        if (($handle = \fopen(__DIR__."/csv/test2.csv", "r")) === false) {
            throw new \RuntimeException('Test file could not be opened.');
        }

        while (($data = \Safe\fgetcsv($handle, 1000, ",")) !== false) {
            $this->assertEquals(['test', 'test'], $data);
        }
        $this->assertEquals(false, $data);
        \fclose($handle);
    }

    public function testUnserialize(): void
    {
        $data = new stdClass();
        $serialized_data = \serialize($data);
        $this->assertEquals($data, \Safe\unserialize($serialized_data));

        $serialized_data = \serialize(false);
        $this->assertFalse(\Safe\unserialize($serialized_data));
    }

    public function testUnserializeOnInvalidData(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('unserialize(): Error at offset 0 of 8 bytes');
        \Safe\unserialize('invalid{');
    }

    public function testSocketWriteSignatureMatchesPhp(): void
    {
        $safe = new \ReflectionFunction('Safe\\socket_write');
        $params = $safe->getParameters();
        $this->assertCount(3, $params);
        $this->assertSame('socket', $params[0]->getName());
        $this->assertSame('data', $params[1]->getName());
        $this->assertSame('length', $params[2]->getName());
        $this->assertSame('?int', (string) $params[2]->getType());
        $this->assertTrue($params[2]->isDefaultValueAvailable());
        $this->assertNull($params[2]->getDefaultValue());

        if (!function_exists('socket_write')) {
            return;
        }
        $native = new \ReflectionFunction('socket_write');
        foreach ($native->getParameters() as $i => $param) {
            $this->assertSame($param->getName(), $params[$i]->getName());
            $this->assertSame((string) $param->getType(), (string) $params[$i]->getType());
            $this->assertSame(
                $param->isDefaultValueAvailable() ? $param->getDefaultValue() : null,
                $params[$i]->isDefaultValueAvailable() ? $params[$i]->getDefaultValue() : null
            );
        }
    }

    public function testSocketWriteWritesNothingForZeroLength(): void
    {
        if (!function_exists('socket_create_pair')) {
            $this->markTestSkipped('The sockets extension is not available.');
        }
        if (!\socket_create_pair(\AF_UNIX, \SOCK_STREAM, 0, $pair)) {
            $this->markTestSkipped('socket_create_pair failed: ' . \socket_strerror(\socket_last_error()));
        }
        [$writer, $reader] = $pair;

        // An explicit zero means "write nothing", as it does for socket_write() itself.
        $this->assertSame(0, \Safe\socket_write($writer, 'secret', 0));
        \socket_set_nonblock($reader);
        $this->assertFalse(@\socket_read($reader, 1024));
        \socket_set_block($reader);

        // A null length means "write all of it", as it does for socket_write() itself.
        $this->assertSame(6, \Safe\socket_write($writer, 'secret', null));
        $this->assertSame('secret', \socket_read($reader, 1024));

        $this->assertSame(6, \Safe\socket_write($writer, 'secret'));
        $this->assertSame('secret', \socket_read($reader, 1024));
    }

    /*public function testFgetcsvThrowsOnError()
    {
        if (($handle = \fopen(__DIR__."/csv/test3.csv", "r")) === false) {
            throw new \RuntimeException('Test file could not be opened.');
        }

        $this->expectException(FilesystemException::class);
        while (($data = \Safe\fgetcsv($handle, 1000, ",")) !== false) {
            echo var_export($data, true);
        }
    }*/
}
