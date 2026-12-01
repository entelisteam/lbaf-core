<?php

namespace EntelisTeam\Lbaf\Core\Application\RunSequence;

use EntelisTeam\Lbaf\Core\Controller\AbstractController;
use Throwable;

class RunSequenceItem
{

    /**
     * @param AbstractController|string $controller
     * @param string $action
     * @param array $arguments
     * @param Throwable|null $exception ошибка подготовки вызова (создание контроллера, Inject) — будет брошена вместо вызова action
     */
    public function __construct(public AbstractController|string &$controller, public string $action, public array $arguments = [], public bool $isStatic = false, public ?Throwable $exception = null)
    {
    }

}
