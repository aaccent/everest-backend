<?php

namespace App\Modules\Tool\Helpers;

use App\Modules\Filter\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class FilterHelper
{
    private static function getCount1($values, $fieldType, $instancesIds): array
    {
        $answers = $values;
        $data = [];

        if ($fieldType === CustomFieldTypeEnum::MULTILIST || CustomFieldTypeEnum::INLINE_MULTILIST) {
            if (is_array($answers) && isset($answers['value']) && is_array($answers['value'])) {
                foreach ($answers['value'] as $answer) {

                    $encodedAnswer = json_encode(['value' => [$answer]], JSON_UNESCAPED_UNICODE);
                    $count = CustomFieldValue::query()
                        ->when($instancesIds, function (Builder $query) use ($instancesIds) {
                            $query->whereIn('instance_id', $instancesIds);
                        })
                        ->whereRaw('value::jsonb @> ?', [$encodedAnswer])
                        ->count();

                    $data[] = [
                        'value' => $answer,
                        'count' => $count
                    ];
                }
            }
        }
        if ($fieldType === CustomFieldTypeEnum::RANGE) {
            $data = $values['value'];
        }

        return $data;
    }

    public static function getCount($values, $fieldType, $instancesIds, $type, $category): array
    {
        return Cache::remember(
            key: CacheHelper::getCacheKey($type->value, $category),
            ttl: Carbon::now()->addHours(2),
            callback: fn() => self::getCount1($values, $fieldType, $instancesIds)
        );
    }
}
