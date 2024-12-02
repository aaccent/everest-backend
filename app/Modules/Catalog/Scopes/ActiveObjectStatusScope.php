<?php

namespace App\Modules\Catalog\Scopes;

use App\Modules\Catalog\Enums\ObjectStatusEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ActiveObjectStatusScope implements Scope
{
    /**
     * @param Builder $builder
     * @param Model $model
     * @return void
     */
    public function apply(Builder $builder, Model $model)
    {
        if (!request()->is('*/edit', '*/update')) {
            $builder->where('status', ObjectStatusEnum::SHOW);
        }
    }
}
