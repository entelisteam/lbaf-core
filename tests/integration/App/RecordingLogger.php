<?php

namespace Tests\integration\App;

use Psr\Log\AbstractLogger;
use Stringable;

class RecordingLogger extends AbstractLogger
{
    /**
     * @var array<int, array{level: string, message: string, context: array}>
     */
    public array $records = [];

    public function log($level, string|Stringable $message, array $context = []): void
    {
        $this->records[] = ['level' => (string)$level, 'message' => (string)$message, 'context' => $context];
    }

    /**
     * @return array<int, array{level: string, message: string, context: array}>
     */
    public function notInfo(): array
    {
        return array_values(array_filter($this->records, fn($r) => $r['level'] !== 'info'));
    }
}
