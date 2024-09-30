<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\Tag\TagRepositoryContract;
use App\Modules\Tool\Dto\TagDto;
use App\Modules\Tool\Models\Tag\ObjectTag;
use App\Modules\Tool\Models\Tag\Tag;
use Exception;

class TagRepository implements TagRepositoryContract
{
    /**
     * @param int $instanceId
     * @param string $instanceType
     * @return TagDto[]
     */
    public function getByInstanceIdAndType(int $instanceId, string $instanceType): array
    {
        $objectTagTable = (new ObjectTag())->getTable();
        $tagTable = (new Tag())->getTable();

        return Tag::query()
            ->join("$tagTable", "$tagTable.id", '=', "$objectTagTable.tag_id")
            ->where("$objectTagTable.instance_id", $instanceId)
            ->where("$objectTagTable.instance_type", $instanceType)
            ->select([
                "$tagTable.*"
            ])
            ->get()
            ->map(function (Tag $tag) {
                return new TagDto(
                    id: $tag->id,
                    name: $tag->name
                );
            })
            ->toArray();
    }
}
