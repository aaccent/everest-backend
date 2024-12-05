<?php

namespace App\Modules\Catalog\Models\TypeOfLayout;

use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeOfLayout extends Model
{
    protected $table = 'catalog.type_of_layouts';

    protected $fillable = [
        'new_building_id',
        'name',
        'layout_path'
    ];

    public function objects(): HasMany
    {
        return $this->hasMany(ObjectModel::class, 'type_of_layout_id', 'id');
    }

    public function complex(): BelongsTo
    {
        return $this->belongsTo(Complex::class, 'new_building_id');
    }
}
