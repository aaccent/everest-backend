<?php

namespace App\Modules\Tool\Models\CategoryFields;

use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class CategoryField extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
    ];

    protected $keyType = 'string';

    public $incrementing = false;

    protected $casts = [
        'id' => CategoryFieldTypeEnum::class
    ];

    protected $table = 'tool.category_fields';


    public function fields(): HasMany
    {
        return $this->hasMany(CustomField::class, 'category_field_id', 'id');
    }

    public function CustomFieldTypeObjects(): HasMany
    {
        return $this->hasMany(CustomFieldTypeObject::class, 'category_field_id', 'id');
    }

    public function customFieldsTypeObjects(): HasManyThrough
    {
        return $this->hasManyThrough(
            CustomFieldTypeObject::class,
            CustomField::class,
            'category_field_id',
            'custom_field_id',
            'id',
            'id'
        );
    }

    public function customField(): HasMany
    {
        return $this->hasMany(CustomField::class);
    }
}
