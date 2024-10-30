<?php

namespace App\Modules\Tool\Models\DocumentationProject;

use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\System\Helpers\S3Helper;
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
        'link',
        'is_visible',
        'new_building_id',
    ];

    /**
     * @return BelongsTo
     */
    public function newBuilding(): BelongsTo
    {
        return $this->belongsTo(NewBuilding::class);
    }

    /**
     * @return string|null
     */
    public function getLinkUrlAttribute(): ?string
    {
        return S3Helper::getImage($this->link);
    }
}
