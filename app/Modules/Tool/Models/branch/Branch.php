<?php

namespace App\Modules\Tool\Models\branch;

use App\Modules\Tool\Dto\FeedBack\BranchDto;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $table = 'tool.branchs';

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
    ];

    public function toDto(): BranchDto
    {
        return new BranchDto(
          name: $this->name,
          latitude: $this->latitude,
          longitude: $this->longitude
        );
    }
}
