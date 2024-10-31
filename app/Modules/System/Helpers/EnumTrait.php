<?php

namespace App\Modules\System\Helpers;

trait EnumTrait
{
    abstract public function getLabel(): string;

    public static function getOptions(): array
    {
        $options = [];

        foreach (static::cases() as $case) {
            $options[$case->value] = $case->getLabel();
        }

        return $options;
    }
}
