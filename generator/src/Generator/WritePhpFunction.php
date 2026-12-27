<?php

declare(strict_types=1);

namespace Safe\Generator;

use Safe\XmlDocParser\Method;
use Safe\XmlDocParser\Parameter;
use Safe\XmlDocParser\ErrorType;

class WritePhpFunction
{
    private const MODULES_WITH_OWN_ERROR_API = ['Curl', 'Json', 'Openssl', 'Pcre'];

    public function __construct(private Method $method)
    {
    }

    /*
     * @return string
     */
    public function getPhpPrototypeFunction(): string
    {
        if ($this->method->getFunctionName()) {
            $returnType = $this->method->getSignatureReturnType();
            $returnType = $returnType ? ': '.$returnType : '';
            return 'function '.$this->method->getFunctionName().'('.$this->displayParamsWithType($this->method->getParams()).')'.$returnType.'{}';
        }
        return '';
    }

    /*
     * return string
     */
    public function getPhpFunctionalFunction(): string
    {
        if ($this->getPhpPrototypeFunction()) {
            return $this->writePhpFunction();
        }
        return '';
    }

    /*
     * return string
     */
    private function writePhpFunction(): string
    {
        $phpFunction = $this->method->getPhpDoc();
        $returnType = $this->method->getSignatureReturnType();
        $returnType = $returnType ? ': '.$returnType : '';
        $returnStatement = '';
        if ($this->method->getSignatureReturnType() !== 'void') {
            $returnStatement = "    return \$safeResult;\n";
        }
        $moduleName = $this->method->getModuleName();

        $capturesPhpError = $this->capturesPhpError();
        $indent = $capturesPhpError ? '        ' : '    ';

        $phpFunction .= "function {$this->method->getFunctionName()}({$this->displayParamsWithType($this->method->getParams())}){$returnType}
{
";
        $phpFunction .= $capturesPhpError
            ? "    \$safeErrorCapture = new \\Safe\\Internal\\ErrorCapture();\n    try {\n"
            : "    error_clear_last();\n";

        if (!$this->method->isOverloaded()) {
            $phpFunction .= $indent.'$safeResult = '.$this->printFunctionCall($this->method);
        } else {
            $method = $this->method;
            $inElse = false;
            do {
                $lastParameter = $method->getParams()[count($method->getParams())-1];
                if ($inElse) {
                    $phpFunction .= ' else';
                } else {
                    $phpFunction .= $indent;
                }
                if ($lastParameter->isVariadic()) {
                    $defaultValueToString = '[]';
                } else {
                    $defaultValue = $lastParameter->getDefaultValue();
                    $defaultValueToString = $this->defaultValueToString($defaultValue);
                }
                $phpFunction .= 'if ($'.$lastParameter->getParameterName().' !== '.$defaultValueToString.') {'."\n";
                $phpFunction .= $indent.'    $safeResult = '.$this->printFunctionCall($method)."\n";
                $phpFunction .= $indent.'}';
                $inElse = true;
                $method = $method->cloneAndRemoveAParameter();
                if (!$method->isOverloaded()) {
                    break;
                }
            } while (true);
            $phpFunction .= ' else {'."\n";
            $phpFunction .= $indent.'    $safeResult = '.$this->printFunctionCall($method)."\n";
            $phpFunction .= $indent.'}';
        }

        if ($capturesPhpError) {
            $phpFunction .= "\n    } finally {\n        \$safeErrorCapture->release();\n    }";
        }

        $phpFunction .= $this->generateExceptionCode($moduleName, $this->method).$returnStatement. '}
';

        return $phpFunction;
    }

    private function generateExceptionCode(string $moduleName, Method $method) : string
    {
        $errorValue = match ($method->getErrorType()) {
            ErrorType::FALSY => 'false',
            ErrorType::NULLSY => 'null',
            ErrorType::EMPTY => "''",
            ErrorType::MINUS_ONE => "-1",
            ErrorType::UNKNOWN => null,
        };

        if ($errorValue === null) {
            return "\n";
        }

        $curlHandle = $this->curlHandleParameterName();
        if ($curlHandle !== null) {
            return "
    if (\$safeResult === $errorValue) {
        throw CurlException::createFromPhpError(\$$curlHandle);
    }
";
        }

        $exceptionName = FileCreator::toExceptionName($moduleName);
        $errorArgument = $this->capturesPhpError() ? '$safeErrorCapture->lastError()' : '';
        return "
    if (\$safeResult === $errorValue) {
        throw {$exceptionName}::createFromPhpError($errorArgument);
    }
";
    }

    /**
     * Whether the thrown exception is built from the PHP error raised by the native call,
     * as opposed to an error API of the extension itself (curl_error(), json_last_error(), …).
     */
    private function capturesPhpError(): bool
    {
        if ($this->method->getErrorType() === ErrorType::UNKNOWN) {
            return false;
        }
        return !in_array($this->method->getModuleName(), self::MODULES_WITH_OWN_ERROR_API, true);
    }

    private function curlHandleParameterName(): ?string
    {
        if ($this->method->getModuleName() !== 'Curl') {
            return null;
        }
        $params = $this->method->getParams();
        if (\count($params) > 0 && in_array($params[0]->getParameterType(), ['\CurlHandle', '\CurlMultiHandle', '\CurlShareHandle'])) {
            return $params[0]->getParameterName();
        }
        return null;
    }

    /**
     * @param Parameter[] $params
     */
    private function displayParamsWithType(array $params): string
    {
        $paramsAsString = [];
        $optDetected = false;

        foreach ($params as $param) {
            $typeDetected = false;
            $paramAsString = $param->getSignatureType();

            if ($paramAsString !== '') {
                $paramAsString .= ' ';
                $typeDetected = true;
            }

            $paramName = $param->getParameterName();
            if ($param->isVariadic()) {
                $paramAsString .= '...$'.$paramName;
            } else {
                if ($param->isByReference()) {
                    $paramAsString .= '&';
                }
                $paramAsString .= '$'.$paramName;
            }

            if ($param->hasDefaultValue() || $param->isOptionalWithNoDefault()) {
                $optDetected = true;
            }
            $defaultValue = $param->getDefaultValue();
            if ($defaultValue !== null) {
                $paramAsString .= ' = '.$this->defaultValueToString($defaultValue);
            } elseif ($optDetected && !$param->isVariadic()) {
                $paramAsString .= ' = null';

                if ($typeDetected && $paramAsString[0] !== "?") {
                    $paramAsString = "?" . $paramAsString;
                }
            }
            $paramsAsString[] = $paramAsString;
        }

        return implode(', ', $paramsAsString);
    }

    private function printFunctionCall(Method $function): string
    {
        $functionCall = '\\'.$function->getFunctionName().'(';
        $functionCall .= implode(', ', \array_map(function (Parameter $parameter) {
            $str = '';
            if ($parameter->isVariadic()) {
                $str = '...';
            }
            return $str.'$'.$parameter->getParameterName();
        }, $function->getParams()));
        $functionCall .= ');';
        return $functionCall;
    }

    private function defaultValueToString(?string $defaultValue): string
    {
        if ($defaultValue === null) {
            return 'null';
        }
        if ($defaultValue === '') {
            return "''";
        }
        return $defaultValue;
    }
}
