<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Models\DocumentationProject\DocumentationProject;
use App\Modules\Tool\Models\Tag\ObjectTag;
use App\Modules\Tool\Models\Tag\Tag;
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
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Modules\Catalog\Models\NewBuilding\NewBuildingList> $newBuildingLists
 * @property-read int|null $new_building_lists_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ObjectModel> $objects
 * @property-read int|null $objects_count
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding query()
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereCodCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereDeveloperLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereMainImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereOnHomePage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding wherePresentationLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|NewBuilding whereUpdatedAt($value)
 * @mixin \Eloquent
 */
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
        return $this->hasMany(NewBuildingGallery::class, 'new_building_id');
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
