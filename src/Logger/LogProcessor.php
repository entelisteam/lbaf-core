<?php

namespace EntelisTeam\Lbaf\Core\Logger;

use EntelisTeam\Lbaf\Exception\CustomException;
use EntelisTeam\Lbaf\Exception\LogLevelEnum;
use Psr\Log\LoggerInterface;
use Throwable;

class LogProcessor
{
    /**
     * @throws Throwable
     */
    static function process(?LoggerInterface $logger, Throwable $throwable, array $context = [], ?string $message = null): void
    {

        if ($throwable instanceof CustomException && $throwable->isError === false) {
            //это "ошибка" которая является валидным ответом, ее нужно просто отдать наружу и все.
            //мы не считаем это ошибкой при которой нужно логировать/возбуждаться

            //echo('<pre>'); print_r($throwable::class); echo('</pre>'); //die('!');
            //echo('<pre>'); print_r($throwable->getTraceAsString()); echo('</pre>'); //die('!');

            return;
        }

        if (is_null($logger)) {
            $logLevel = ($throwable instanceof CustomException) ? $throwable->logLevel : LogLevelEnum::Error;

            //цепочка getPrevious(): место каждой ошибки, trace — только у первопричины (он самый полный)
            $text = 'Exception occurred: [' . $logLevel->value . '] ' . ($message ?: $throwable::class . ' ' . $throwable->getMessage());
            for ($e = $throwable; $e !== null; $e = $e->getPrevious()) {
                if ($e !== $throwable) {
                    $text .= PHP_EOL . 'Caused by: ' . $e::class . ' ' . $e->getMessage();
                }
                $text .= PHP_EOL . 'in ' . $e->getFile() . ' line ' . $e->getLine();
                if ($e->getPrevious() === null) {
                    $text .= PHP_EOL . $e->getTraceAsString();
                }
            }
            error_log($text);

            //@todo fixme временное решение чтобы получить ошибку в index.php
            //не-ошибки (например неверный запрос клиента, Notice) только логируем
            if (defined('STDIN') && !in_array($logLevel, [LogLevelEnum::Notice, LogLevelEnum::Info, LogLevelEnum::Debug], true)) {
                throw $throwable;
            }
        } else {
            $logLevel = ($throwable instanceof CustomException) ? $throwable->logLevel->value : LogLevelEnum::Error->value;
            $logger->log(
                $logLevel,
                $message ?: $throwable->getMessage(),
                array_merge(
                    $context,
                    (isset($throwable->context) && is_array($throwable->context) ? $throwable->context : []),
                    ['exception' => $throwable],
                ),
            );
        }
    }

}
