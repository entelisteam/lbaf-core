<?php
declare(strict_types=1);

namespace EntelisTeam\Lbaf\Core\Container\Exception;

use EntelisTeam\Lbaf\Exception\BadRequestException;
use Throwable;

class InjectArgumentTypeException extends BadRequestException
{
    function __construct(string $message, string $path = '', ?Throwable $previous = null)
    {
        if ($path !== '') {
            $message .= ' at path: ' . $path;
        }
        parent::__construct($message, previous: $previous);
        //ошибки Inject логируем (уровень Notice), иначе неверный запрос клиента не видно в логах
        $this->isError = true;
    }
}
