<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewBuildingList extends Model
{
    protected $table = 'catalog.new_building_list';

    protected $fillable = [
        'new_building_id',
        'object_id'
    ];

    public function newBuilding(): BelongsTo
    {
        return $this->belongsTo(NewBuilding::class, 'new_building_id');
    }

    public function object(): BelongsTo
    {
        return $this->belongsTo(ObjectModel::class, 'object_id');
    }
}
