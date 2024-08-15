<?php

namespace App\Modules\Tool\Models\CategoryFields;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Enum\CategoryFieldTypeEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        return $this->hasMany(CustomField::class, 'category_field_id','id');
    }
}
