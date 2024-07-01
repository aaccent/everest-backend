<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use Illuminate\Database\Eloquent\Model;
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
        'presentation_link'
    ];

    public function newBuildingLists(): HasMany
    {
        return $this->hasMany(NewBuildingList::class, 'new_building_id');
    }
}
