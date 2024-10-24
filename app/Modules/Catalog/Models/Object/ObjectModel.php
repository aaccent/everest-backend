<?php

namespace App\Modules\Catalog\Models\Object;

use App\Modules\Account\Models\User;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomField\CustomFieldAnswer;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Models\Tag\ObjectTag;
use App\Modules\Tool\Models\Tag\Tag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 *
 *
 * @property int $id
 * @property string $title
 * @property string|null $name добавлено поле для вывода в typeObjects ЖК временно
 * @property string|null $min_area добавлено поле для вывода в typeObjects ЖК временно
 * @property ObjectTypeEnum $type_object
 * @property string $description
 * @property string $price
 * @property string $seo_url
 * @property string|null $price_discount
 * @property int|null $user_id
 * @property string|null $main_img_path
 * @property bool $on_home_page
 * @property string $deal_type аренда/продажа
 * @property bool $short_term_rent признак сдачи посуточно
 * @property string|null $publication_time
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, AttributeValue> $attributeValues
 * @property-read int|null $attribute_values_count
 * @property-read \Kalnoy\Nestedset\Collection<int, Category> $categories
 * @property-read int|null $categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, NewBuildingList> $newBuildingLists
 * @property-read int|null $new_building_lists_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Modules\Catalog\Models\Object\ObjectCategory> $objectCategories
 * @property-read int|null $object_categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Tag> $tags
 * @property-read int|null $tags_count
 * @property-read User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel query()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereDealType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereMainImgPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereMinArea($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereOnHomePage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel wherePriceDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel wherePublicationTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereShortTermRent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereTypeObject($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectModel whereUserId($value)
 * @mixin \Eloquent
 */
class ObjectModel extends Model
{
    protected $table = 'catalog.objects';

    protected $fillable = [
        'id',
        'external_id',
        'h1',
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
        'deal_type',
        'short_term_rent',
        'publication_time',
        'seo_url',
        'house_number',
        'type_of_layout_id',
        'address',
        'latitude',
        'longitude'
    ];

    protected $casts = [
        'type_object' => ObjectTypeEnum::class,
        'deal_type' => ObjectDealTypeEnum::class,
        'publication_time' => 'datetime'
    ];

    protected static $additionalData;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'object_category', 'object_id', 'category_id');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(ObjectGallery::class, 'object_id');
    }

    public function newBuildingLists(): HasMany
    {
        return $this->hasMany(NewBuildingList::class, 'object_id');
    }

    public function newBuildings(): BelongsToMany
    {
        return $this->belongsToMany(NewBuilding::class, 'catalog.new_building_list', 'object_id', 'new_building_id');
    }

    public function getComplexName(): ?string
    {
        return $this->newBuildings->first()?->name;
    }

    public function objectCategories(): HasMany
    {
        return $this->hasMany(ObjectCategory::class, 'object_id', 'id');
    }

    public function customFieldsValues(): HasMany
    {
        return $this->hasMany(CustomFieldValue::class, 'instance_id', 'id');
    }

    public function tags(): HasMany
    {
        return $this->hasMany(ObjectTag::class, 'instance_id', 'id')
            ->where('instance_type', $this->getMorphClass());
    }

    public function typeObject(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'type_object');
    }

    public static function setAdditionalData($data): void
    {
        static::$additionalData = $data;
    }

    public static function getAdditionalData(): array|null
    {
        return static::$additionalData;
    }

    protected static function boot()
    {
        parent::boot();

        parent::created(function (ObjectModel $model) {
            //сделать проверку что есть is nul model то ничего не деалем
            $model->seo_url = Str::slug($model->title);

            $customFields = CustomField::query()
                ->whereIn('slug',
                    [
                        'price', 'square_kitchen', 'floor', 'floors', 'floors_flat',
                        'rooms', 'square', 'area_room', 'area_living', 'area_hallway',
                        'roof_height', 'wc', 'heating', 'window_view', 'cadastral_num',
                        'layout', 'europlanning', 'overhaul', 'gas', 'corpus', 'city_distance',
                        'house_type', 'elevator', 'chute', 'built_year', 'has_electricity', 'electricity',
                        'water', 'area_land', 'sewerage', 'pool', 'cadastral_num_land', 'sauna'
                    ])
                ->get()
                ->keyBy('slug');

            $values = !is_null($model->getAdditionalData()) ? $model->getAdditionalData() : [];
            $values['price'] = (int)$model->price;



            foreach ($customFields as $slug => $customField) {
                if (array_key_exists($slug, $values)) {
                    $customFieldAnswerId = CustomFieldAnswer::
                    where('custom_field_id', $customField->id)->
                    pluck('id')->first();

                    CustomFieldValue::query()->updateOrCreate([
                        'custom_field_answer_id' => $customFieldAnswerId,
                        'custom_field_id' => $customField->id,
                        'value' => $customFieldAnswerId ? null : $values[$slug],
                        'instance_id' => $model->id,
                    ]);
                }
            }

//            $customField = CustomField::query()->where('slug', 'price')->first();

//            if (!is_null($customField)) {
//                CustomFieldValue::query()
//                    ->updateOrCreate([
//                        'custom_field_id' => $customField->id,
//                        'value' => (int)$model->price,
//                        'instance_id' => $model->id,
//                    ]);
//            }

        });

        parent::updated(function (ObjectModel $model) {
            $model->seo_url = Str::slug($model->title);

            $customField = CustomField::query()->where('slug', 'price')->first();

            if (!is_null($customField)) {
                CustomFieldValue::query()
                    ->updateOrCreate([
                        'custom_field_id' => $customField->id,
                        'value' => (int)$model->price,
                        'instance_id' => $model->id ?? 1234,
                        //'instance_type' => CustomFieldInstanceEnum::OBJECT
                    ]);
            }
        });
    }

    public function toDto(): ObjectDto
    {
        return new ObjectDto(
            id: $this->id,
            name: $this->title,
            complexName: $this->getComplexName(),
            seoUrl: $this->seo_url,
            minArea: $this->min_area,
            typeObject: $this->type_object,
            description: $this->description,
            price: $this->price,
            priceDiscount: $this->price_discount,
            h1: $this->h1,
            userId: $this->user_id,
            mainImagePath: $this->main_img_path,
            publicationTime: $this->publication_time,
            latitude: $this->latitude,
            longitude: $this->longitude,
        );
    }
}
