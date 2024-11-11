<?php

namespace App\Modules\Catalog\Models\Complex;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Filter\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Models\DocumentationProject\DocumentationProject;
use App\Modules\Tool\Models\Tag\ObjectTag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 *
 *
 * @property int $id
 * @property string $name
 * @property int|null $category_id
 * @property string $code Текстовый код (обязательно)
 * @property string $cod_category Текстовый код категории (обязательно)
 * @property string $main_img главная картинка
 * @property string $description
 * @property string|null $developer_logo Лого застройщика
 * @property string|null $presentation_link Ссылка на презентацию ЖК (файл pdf)
 * @property bool $on_home_page
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Modules\Catalog\Models\Complex\NewBuildingList> $newBuildingLists
 * @property-read int|null $new_building_lists_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ObjectModel> $objects
 * @property-read int|null $objects_count
 * @method static \Illuminate\Database\Eloquent\Builder|Complex newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Complex newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Complex query()
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereCodCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereDeveloperLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereMainImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereOnHomePage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex wherePresentationLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Complex whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Complex extends Model
{
    protected $table = 'catalog.complexes';

    protected $fillable = [
        'name',
        'description',
        'code',
        'cod_category',
        'main_img',
        'developer_logo',
        'presentation_link',
        'type_id',
        'on_home_page',
        'h1',
        'address',
        'title',
        'text',

        'latitude',
        'longitude',
        'min_price'
    ];

    protected static function booted(): void
    {
        static::creating(function ($newBuilding) {
            $newBuilding->category_id = 3;
            $newBuilding->cod_category = 'complex';

            if ($newBuilding) {
                foreach ($newBuilding->tags as $tag) {
                    $newBuilding->tags()->updateExistingPivot($tag->id, ['type' => 'complexes']);
                }
            }
        });

        static::deleting(function ($newBuilding) {
            $newBuilding->tags()->detach();
        });
    }

    public function newBuildingLists(): HasMany
    {
        return $this->hasMany(NewBuildingList::class, 'new_building_id');
    }

    public function objects(): BelongsToMany
    {
        return $this->belongsToMany(ObjectModel::class, 'catalog.new_building_list', 'new_building_id', 'object_id');
    }


    public function tags(): HasMany
    {
        return $this->hasMany(ObjectTag::class, 'instance_id', 'id')
            ->where('instance_type', $this->getMorphClass());
    }

    public function customFieldsValues(): HasMany
    {
        return $this->hasMany(CustomFieldValue::class, 'instance_id', 'id')->complex();
    }

    public function documentationProjects()
    {
        return $this->hasMany(DocumentationProject::class);
    }

    public function buildingProgress(): HasMany
    {
        return $this->hasMany(NewBuildingBuildingProgress::class, 'new_building_id');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(ComplexGallery::class, 'new_building_id');
    }

    public function toDto(): NewBuildingDto
    {
        return new NewBuildingDto(
            id: $this->id,
            name: $this->name,
            code: $this->code,
            main_img: $this->main_img,
            description: $this->description,
            developer_logo: $this->developer_logo,
            presentation_link: $this->presentation_link,
            objects: $this->objects->map(function (ObjectModel $object) {
                return $object->toDto();
            })->toArray(),
            tags: []

        );
    }
    public function toDetailDto(): NewBuildingDetailDto
    {
        return new NewBuildingDetailDto(
            id: $this->id,
            name: $this->name,
            h1: $this->h1,
            address: $this->address,
            title: $this->title,
            text: $this->text,
            code: $this->code,
            main_img: $this->main_img,
            description: $this->description,
            developerLogo: $this->developer_logo,
            presentationLink: $this->presentation_link,
            gallery: $this->gallery,
        );
    }
}
