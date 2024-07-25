<?php

namespace App\Modules\Location\Models\objectLocation;

use Illuminate\Database\Eloquent\Model;

/**
 *
 *
 * @property int $id
 * @property string $name
 * @property int $city_id
 * @property int $area_id
 * @property string|null $home_number
 * @property string|null $hull
 * @property string|null $entrance
 * @property string|null $apartment
 * @property float|null $latitude
 * @property float|null $longitude
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation query()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereApartment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereAreaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereEntrance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereHomeNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereHull($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectLocation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ObjectLocation extends Model
{
    protected $table = 'location.object_locations';

    protected $fillable = [
        'name',
        'city_id',
        'area_id',
        'home_number',
        'hull',
        'entrance',
        'apartment',
        'latitude',
        'longitude',
    ];
}
