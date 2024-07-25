<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 *
 *
 * @property int $id
 * @property int $new_building_id
 * @property int $object_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Modules\Catalog\Models\NewBuilding\NewBuilding $newBuilding
 * @property-read ObjectModel $object
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuildingList newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuildingList newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuildingList query()
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuildingList whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuildingList whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuildingList whereNewBuildingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuildingList whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuildingList whereUpdatedAt($value)
 * @mixin \Eloquent
 */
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
