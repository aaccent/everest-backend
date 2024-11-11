<?php

namespace App\Modules\Tool\Models\DocumentationProject;

use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Tool\Helpers\S3Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DocumentationProject extends Model
{
    protected $table = 'tool.documentation_projects';

    protected $fillable = [
        'title',
        'size',
        'format',
        'file_path',
        'is_visible',
        'new_building_id',
    ];

    /**
     * @return BelongsTo
     */
    public function newBuilding(): BelongsTo
    {
        return $this->belongsTo(Complex::class, 'new_building_id', 'id');
    }

    /**
     * @return string|null
     */
    public function getLinkUrlAttribute(): ?string
    {
        return S3Helper::getUrl($this->link);
    }
}
