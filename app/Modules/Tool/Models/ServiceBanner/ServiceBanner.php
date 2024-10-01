<?php

namespace App\Modules\Tool\Models\ServiceBanner;

use App\Modules\Tool\Models\Tag\Tag;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ServiceBanner extends Model
{
    protected $table = 'tool.service_banners';

    protected $fillable = [
        'title',
        'text',
        'image',
        'link',
        'is_active',
    ];

    /**
     * @return BelongsToMany
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'tool.object_tag', 'instance_id', 'tag_id')
            ->wherePivot('instance_type', self::class);
    }
}
