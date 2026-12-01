<?php

namespace Tests\integration\App\Controller\Errors;

use EntelisTeam\Lbaf\Core\Container\Attribute\InjectPost;
use EntelisTeam\Lbaf\Core\Container\Attribute\InjectPostPacked;
use EntelisTeam\Lbaf\Core\Controller\AbstractApiController;
use EntelisTeam\Lbaf\Core\Router\Attribute\Route;
use EntelisTeam\Lbaf\Hydrator\Attribute\ArrayTypeOf;
use Tests\integration\App\Dto\ItemDto;
use Tests\integration\App\Dto\ItemListDto;
use Tests\integration\App\Dto\UnitColor;

class InjectTypeErrorsController extends AbstractApiController
{
    #[Route('POST', '/inject-errors/array-of-dto')]
    public function arrayOfDto(#[InjectPost('list')] #[ArrayTypeOf(ItemDto::class)] ?array $items = null)
    {
        return ['count' => is_null($items) ? null : count($items)];
    }

    #[Route('POST', '/inject-errors/array')]
    public function array(#[InjectPost] ?array $items = null)
    {
        return ['items' => $items];
    }

    #[Route('POST', '/inject-errors/packed-array')]
    public function packedArray(#[InjectPostPacked] ?array $items = null)
    {
        return ['items' => $items];
    }

    #[Route('POST', '/inject-errors/dto')]
    public function dto(#[InjectPost] ?ItemDto $item = null)
    {
        return ['name' => $item?->name];
    }

    #[Route('POST', '/inject-errors/nested')]
    public function nested(#[InjectPost] ItemListDto $list)
    {
        return ['count' => count($list->items)];
    }

    #[Route('POST', '/inject-errors/int')]
    public function int(#[InjectPost] int $count)
    {
        return ['count' => $count];
    }

    #[Route('POST', '/inject-errors/packed-int')]
    public function packedInt(#[InjectPostPacked] int $count)
    {
        return ['count' => $count];
    }

    #[Route('POST', '/inject-errors/unit-enum')]
    public function unitEnum(#[InjectPost] UnitColor $color)
    {
        return ['color' => $color->name];
    }

    #[Route('POST', '/inject-errors/union')]
    public function union(#[InjectPost] int|string $value)
    {
        return ['value' => $value];
    }
}
