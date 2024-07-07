<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewBuilding extends Model
{
    protected $table = 'catalog.new_buildings';

    protected $fillable = [
        'name',
        'description',
        'code',
        'cod_category',
        'main_img',
        'developer_logo',
        'presentation_link',
        'type_id'
    ];

    public function newBuildingLists(): HasMany
    {
        return $this->hasMany(NewBuildingList::class, 'new_building_id');
    }

    public function objects(): BelongsToMany
    {
        return $this->belongsToMany(ObjectModel::class, 'catalog.new_building_list', 'new_building_id', 'object_id');
    }
}
