<?php
declare(strict_types=1);

namespace EntelisTeam\Lbaf\Core\Container\Exception;

use EntelisTeam\Lbaf\Exception\BadRequestException;
use ReflectionParameter;
use ReflectionProperty;
use Throwable;

//@todo Переименовать

class InjectRequiredArgumentException extends BadRequestException
{
    /**
     * @param string $source откуда пытались заполнить, например InjectPost('foo')
     * @param Throwable|null $previous исключение гидратора; если его нет — значение просто не передано
     */
    function __construct(ReflectionParameter|ReflectionProperty $param, string $path = '', string $source = '', ?Throwable $previous = null)
    {
        $message = 'Required argument "' . $param->getName() . '" (' . ($param->getType() ?? 'mixed') . ') is ' . ($previous ? 'missing or invalid' : 'missing');
        if ($path !== '') {
            $message .= ' at path: ' . $path;
        }
        if ($source !== '') {
            $message .= ' from ' . $source;
        }
        parent::__construct($message, previous: $previous);
        //ошибки Inject логируем (уровень Notice), иначе неверный запрос клиента не видно в логах
        $this->isError = true;
    }
}
