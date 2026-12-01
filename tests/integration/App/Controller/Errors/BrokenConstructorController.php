<?php

namespace Tests\integration\App\Controller\Errors;

use EntelisTeam\Lbaf\Core\Controller\AbstractApiController;
use EntelisTeam\Lbaf\Core\Router\Attribute\Route;
use RuntimeException;

class BrokenConstructorController extends AbstractApiController
{
    public function __construct()
    {
        throw new RuntimeException('db down');
    }

    #[Route('GET', '/broken-constructor')]
    public function index()
    {
        return ['ok' => true];
    }
}
