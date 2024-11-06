<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewBuildingGallery extends Model
{
    use HasFactory;

    protected $table = 'catalog.new_buildings_gallery';

    protected $fillable = [
        'image_path',
        'new_building_id'
    ];
}
