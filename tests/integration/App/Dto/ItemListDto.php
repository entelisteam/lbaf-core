<?php

namespace Tests\integration\App\Dto;

use EntelisTeam\Lbaf\Hydrator\Attribute\ArrayTypeOf;

class ItemListDto
{
    /**
     * @var ItemDto[]
     */
    #[ArrayTypeOf(ItemDto::class)]
    public ?array $items = null;
}
