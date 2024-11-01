<?php

namespace App\Modules\Catalog\Models\Object;

use Illuminate\Database\Eloquent\Model;

class ObjectGallery extends Model
{
    protected $table = 'catalog.objects_gallery';

    protected $fillable = [
        'image_path',
        'object_id'
    ];
    public function object()
    {
        return $this->belongsTo(ObjectModel::class);
    }

}
