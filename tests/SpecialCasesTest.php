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

    public function testOpenSslEncryptAcceptsPhpParameterNames(): void
    {
        $data = 'test';
        $cipherAlgo = 'aes-256-cbc';
        $passphrase = pack('H*', 'a2e8ccd0e7985cc0b6213a55815a1034afc252980e970ca90e5202689f9473b0');
        $iv = pack('H*', '123ce954203b7caaaa9da67f59839456');

        // PHP 8 renamed $method to $cipher_algo and $key to $passphrase, so the
        // names have to match for a call with named arguments to work.
        $expected = \openssl_encrypt(
            data: $data,
            cipher_algo: $cipherAlgo,
            passphrase: $passphrase,
            options: \OPENSSL_RAW_DATA,
            iv: $iv
        );

        $this->assertSame($expected, \Safe\openssl_encrypt(
            data: $data,
            cipher_algo: $cipherAlgo,
            passphrase: $passphrase,
            options: \OPENSSL_RAW_DATA,
            iv: $iv
        ));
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
