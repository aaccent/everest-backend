<?php

namespace App\Modules\System\Helpers;

trait Makeable
{
    public static function make(mixed ...$arguments): static
    {
        /**@phpstan-ignore-next-line */
        return new static(...$arguments);
    }
}
