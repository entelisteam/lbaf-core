<?php

namespace Tests\integration\Errors;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\integration\App\RecordingLogger;
use Tests\integration\Harness;

/**
 * Неверный тип во входных данных должен давать 400 (а не 500), понятное сообщение и запись в логе.
 */
class InjectTypeErrorsTest extends TestCase
{
    public static function badRequestProvider(): array
    {
        return [
            'string instead of array' => ['/inject-errors/array-of-dto', ['list' => 'abc'], '"items" must be of type ?array<ItemDto>, string given from InjectPost(\'list\')'],
            'numeric string instead of array' => ['/inject-errors/array-of-dto', ['list' => '5'], 'string given'],
            'int instead of array' => ['/inject-errors/array', ['items' => 5], '"items" must be of type ?array, int given'],
            'bool instead of array' => ['/inject-errors/array', ['items' => true], 'bool given'],
            'object instead of array' => ['/inject-errors/array', ['items' => (object)['a' => 1]], 'stdClass given'],
            'json object instead of array' => ['/inject-errors/packed-array', ['items' => '{"a":1}'], 'stdClass given from InjectPostPacked(\'items\')'],
            'scalar instead of DTO' => ['/inject-errors/dto', ['item' => 'abc'], '"item" must be of type ?Tests\integration\App\Dto\ItemDto, string given'],
            'string instead of nested array' => ['/inject-errors/nested', ['list' => ['items' => 'abc']], 'items must be an array at path: (ItemListDto)->items from InjectPost(\'list\')'],
            'array instead of int' => ['/inject-errors/int', ['count' => ['1']], '"count" must be of type int, array given'],
            'json object instead of int' => ['/inject-errors/packed-int', ['count' => '{"a":1}'], '"count" must be of type int, stdClass given from InjectPostPacked(\'count\')'],
            'invalid unit enum value' => ['/inject-errors/unit-enum', ['color' => 'Purple'], 'Required argument "color"'],
            'missing required' => ['/inject-errors/int', [], 'Required argument "count" (int) is missing from InjectPost(\'count\')'],
            'missing required union' => ['/inject-errors/union', [], 'Required argument "value" (string|int) is missing'],
        ];
    }

    #[DataProvider('badRequestProvider')]
    public function testInvalidInputReturns400AndIsLogged(string $path, array $body, string $message): void
    {
        $logger = new RecordingLogger();
        $response = Harness::http('POST', $path, $body, logger: $logger);

        self::assertSame(400, $response->getHttpResponseCode());
        $error = json_decode($response->pack(), true)['error'];
        self::assertSame(400, $error['code']);
        self::assertStringContainsString($message, $error['error_message']);

        $records = $logger->notInfo();
        self::assertCount(1, $records);
        self::assertSame('notice', $records[0]['level']);
        self::assertStringContainsString('[400] POST ' . $path . ':', $records[0]['message']);
        self::assertStringContainsString('InjectTypeErrorsController', $records[0]['message']);
    }

    public static function validProvider(): array
    {
        return [
            'null array' => ['/inject-errors/array-of-dto', [], '{"count":null}'],
            'empty array' => ['/inject-errors/array-of-dto', ['list' => []], '{"count":0}'],
            'array of strings without ArrayTypeOf' => ['/inject-errors/array', ['items' => ['19:00']], '{"items":["19:00"]}'],
            'valid unit enum value' => ['/inject-errors/unit-enum', ['color' => 'Green'], '{"color":"Green"}'],
            'json array' => ['/inject-errors/packed-array', ['items' => '[1,2]'], '{"items":[1,2]}'],
        ];
    }

    #[DataProvider('validProvider')]
    public function testValidInputStillWorks(string $path, array $body, string $expected): void
    {
        $response = Harness::http('POST', $path, $body);

        self::assertSame($expected, $response->pack());
    }

    public function testUnionTypeIsDeveloperErrorWith500(): void
    {
        $logger = new RecordingLogger();
        $response = Harness::http('POST', '/inject-errors/union', ['value' => '1'], logger: $logger);

        self::assertSame(500, $response->getHttpResponseCode());
        self::assertStringContainsString('is not supported', json_decode($response->pack(), true)['error']['error_message']);

        $records = $logger->notInfo();
        self::assertCount(1, $records);
        self::assertSame('error', $records[0]['level']);
        self::assertStringContainsString('<union> method', $records[0]['message']);
    }

    public function testControllerConstructorErrorReturns500AndIsLogged(): void
    {
        $logger = new RecordingLogger();
        $response = Harness::http('GET', '/broken-constructor', logger: $logger);

        self::assertSame(500, $response->getHttpResponseCode());
        self::assertSame('db down', json_decode($response->pack(), true)['error']['error_message']);

        $records = $logger->notInfo();
        self::assertCount(1, $records);
        self::assertSame('error', $records[0]['level']);
        self::assertStringContainsString('message <db down> caught when executing <__construct> method', $records[0]['message']);
    }

    public function testQueryStringIsNotLogged(): void
    {
        $logger = new RecordingLogger();
        Harness::http('POST', '/inject-errors/int?secret=123', logger: $logger);

        self::assertStringNotContainsString('secret', $logger->notInfo()[0]['message']);
    }
}
