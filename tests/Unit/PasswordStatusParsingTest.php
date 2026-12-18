<?php

namespace DivineOmega\PasswordExposed\Tests;

use DivineOmega\PasswordExposed\Enums\PasswordStatus;
use DivineOmega\PasswordExposed\PasswordExposedChecker;
use PHPUnit\Framework\TestCase;

class PasswordStatusParsingTest extends TestCase
{
    // sha1('password')
    private const HASH = '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8';
    private const SUFFIX = '1E4C9B93F3F0682250B6CF8331B7EE68FD8';
    private const OTHER = '00000000000000000000000000000000000';

    /**
     * @return array<string, array{string, string}>
     */
    public function responseProvider(): array
    {
        return [
            'crlf' => [self::OTHER.":1\r\n".self::SUFFIX.":42\r\n", PasswordStatus::EXPOSED],
            'lf only' => [self::OTHER.":1\n".self::SUFFIX.":42\n", PasswordStatus::EXPOSED],
            'cr only' => [self::OTHER.":1\r".self::SUFFIX.":42", PasswordStatus::EXPOSED],
            'trailing whitespace' => [self::OTHER.":1\r\n".self::SUFFIX.":42\r\n \r\n\r\n", PasswordStatus::EXPOSED],
            'line without colon' => ["garbage\r\n".self::SUFFIX.":42", PasswordStatus::EXPOSED],
            'not exposed' => [self::OTHER.":1\r\n", PasswordStatus::NOT_EXPOSED],
            'not exposed, lf only' => [self::OTHER.":1\n".self::OTHER.":2\n", PasswordStatus::NOT_EXPOSED],
            'empty body' => ['', PasswordStatus::NOT_EXPOSED],
            'whitespace body' => [" \r\n ", PasswordStatus::NOT_EXPOSED],
        ];
    }

    /**
     * @dataProvider responseProvider
     */
    public function testGetPasswordStatus(string $responseBody, string $expectedStatus): void
    {
        $method = new \ReflectionMethod(PasswordExposedChecker::class, 'getPasswordStatus');
        $method->setAccessible(true);

        $this->assertSame($expectedStatus, $method->invoke(new PasswordExposedChecker(), self::HASH, $responseBody));
    }
}
