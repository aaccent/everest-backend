<?php

namespace App\Modules\Catalog\Models\Object;

use App\Modules\Account\Models\User;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Tool\Models\Attribute\AttributeValue;
use App\Modules\Tool\Models\Tag\Tag;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObjectModel extends Model
{
    protected $table = 'catalog.objects';

    protected $fillable = [
        'title',
        'name',
        'min_area',
        'type_object',
        'description',
        'price',
        'price_discount',
        'user_id',
        'main_img_path',
        'on_home_page',
        'publication_time'
    ];

    protected $casts = [
        'type_object' => ObjectTypeEnum::class,
        'publication_time' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'object_category');
    }

    public function newBuildingLists(): HasMany
    {
        return $this->hasMany(NewBuildingList::class, 'object_id');
    }

    public function objectCategories(): HasMany
    {
        return $this->hasMany(ObjectCategory::class, 'object_id');
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'tool.object_tag', 'object_id', 'tag_id')
            ->withPivot('type')
            ->withTimestamps();
    }

    public function toDto(): ObjectDto
    {
        return new ObjectDto(
            id: $this->id,
            title: $this->title,
            name: $this->name,
            minArea: $this->min_area,
            typeObject: $this->type_object,
            description: $this->description,
            price: $this->price,
            priceDiscount: $this->price_discount,
            userId: $this->user_id,
            mainImagePath: $this->main_img_path,
            publicationTime: $this->publication_time
        );
    }
}
