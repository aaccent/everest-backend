<?php

namespace App\Modules\Filter\Models\CustomField;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Filter\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use App\Modules\Filter\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Dto\CustomField\CustomFieldDto;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomField extends Model
{
    protected $fillable = [
        'id',
        'name',
        'category_field_id',
        'field_type',
        'object_type',
        'instance_type',
        'is_main',
        'prefix',
        'slug',
        'is_hidden',
        'is_rent',
    ];

    protected $table = 'filter.custom_fields';

    protected $casts = [
        'category_field_id' => CategoryFieldTypeEnum::class,
        'field_type' => CustomFieldTypeEnum::class,
        'object_type' => ObjectTypeEnum::class,
        'instance_type' => CustomFieldInstanceEnum::class,
        'is_main' => 'boolean',
    ];

    public function toDto(): CustomFieldDto
    {
        return new CustomFieldDto(
            id: $this->id,
            name: $this->name,
            categoryFieldId: $this->category_field_id,
            value: $this->value,
            fieldType: $this->field_type,
            objectType: $this->object_type,
            instanceType: $this->instance_type,
            prefix: $this->prefix,
        );
    }

    public function customFieldValues(): HasMany
    {
        return $this->hasMany(CustomFieldValue::class);
    }

    public function customFieldsTypeObjects(): HasMany
    {
        return $this->hasMany(CustomFieldTypeObject::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(CustomFieldAnswer::class, 'custom_field_id', 'id');
    }
}
