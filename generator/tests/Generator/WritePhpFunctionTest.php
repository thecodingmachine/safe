<?php

declare(strict_types=1);

namespace Safe\Generator;

use PHPUnit\Framework\TestCase;
use Safe\PhpStanFunctions\PhpStanFunctionMapReader;
use Safe\XmlDocParser\ErrorType;
use Safe\XmlDocParser\DocPage;
use Safe\XmlDocParser\Method;

class WritePhpFunctionTest extends TestCase
{
    public function testGetPhpPrototypeFunctionRegular(): void
    {
        $docPage = new DocPage(DocPage::referenceDir() . '/pcre/functions/preg-match.xml');
        $xmlObject = $docPage->getMethodSynopsis();
        $method = new Method($xmlObject[0], $docPage->loadAndResolveFile(), $docPage->getModule(), new PhpStanFunctionMapReader(), ErrorType::FALSY);

        $writePhpFunction = new WritePhpFunction($method);
        $funcStr = $writePhpFunction->getPhpFunctionalFunction();
        $this->assertStringContainsString('function preg_match(string $pattern', $funcStr);
    }

    public function testGetPhpPrototypeFunctionOverloaded(): void
    {
        $docPage = new DocPage(DocPage::referenceDir() . '/filesystem/functions/file-get-contents.xml');
        $xmlObject = $docPage->getMethodSynopsis();
        $method = new Method($xmlObject[0], $docPage->loadAndResolveFile(), $docPage->getModule(), new PhpStanFunctionMapReader(), ErrorType::FALSY);

        $writePhpFunction = new WritePhpFunction($method);
        $funcStr = $writePhpFunction->getPhpFunctionalFunction();
        $this->assertStringContainsString('} else {', $funcStr);
    }

    public function testPhpErrorIsCapturedAroundTheNativeCall(): void
    {
        $funcStr = $this->generate('/filesystem/functions/chmod.xml');

        $this->assertStringContainsString(<<<'PHP'
    $safeErrorCapture = new \Safe\Internal\ErrorCapture();
    try {
        $safeResult = \chmod($filename, $permissions);
    } finally {
        $safeErrorCapture->release();
    }
    if ($safeResult === false) {
        throw FilesystemException::createFromPhpError($safeErrorCapture->lastError());
    }
PHP, $funcStr);
        $this->assertStringNotContainsString('error_clear_last', $funcStr);
    }

    public function testOverloadedCallsAreAllInsideTheCapture(): void
    {
        $funcStr = $this->generate('/filesystem/functions/file-get-contents.xml');

        $tryPos = strpos($funcStr, '    try {');
        $finallyPos = strpos($funcStr, '} finally {');
        $this->assertNotFalse($tryPos);
        $this->assertNotFalse($finallyPos);
        $this->assertSame(substr_count($funcStr, '$safeResult = \file_get_contents('), substr_count(substr($funcStr, $tryPos, $finallyPos - $tryPos), '$safeResult = \file_get_contents('));
    }

    public function testCurlHandleErrorsAreReadFromTheHandle(): void
    {
        $funcStr = $this->generate('/curl/functions/curl-copy-handle.xml');

        $this->assertStringContainsString('CurlException::createFromPhpError($handle)', $funcStr);
        $this->assertStringNotContainsString('ErrorCapture', $funcStr);
    }

    public function testCurlFunctionsWithoutHandleDoNotCapture(): void
    {
        $funcStr = $this->generate('/curl/functions/curl-init.xml');

        $this->assertStringContainsString('CurlException::createFromPhpError()', $funcStr);
        $this->assertStringNotContainsString('ErrorCapture', $funcStr);
    }

    public function testModulesWithTheirOwnErrorApiDoNotCapture(): void
    {
        $funcStr = $this->generate('/json/functions/json-encode.xml');

        $this->assertStringContainsString('JsonException::createFromPhpError()', $funcStr);
        $this->assertStringNotContainsString('ErrorCapture', $funcStr);
    }

    private function generate(string $docFile): string
    {
        $docPage = new DocPage(DocPage::referenceDir() . $docFile);
        $xmlObject = $docPage->getMethodSynopsis();
        $method = new Method($xmlObject[0], $docPage->loadAndResolveFile(), $docPage->getModule(), new PhpStanFunctionMapReader(), ErrorType::FALSY);

        return (new WritePhpFunction($method))->getPhpFunctionalFunction();
    }
}
