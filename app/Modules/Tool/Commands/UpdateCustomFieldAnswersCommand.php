<?php

namespace App\Modules\Tool\Commands;

use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Models\CustomFieldValueTemp;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

class UpdateCustomFieldAnswersCommand extends Command
{
    protected $signature = 'update:custom-field-answers';
    protected $description = 'Command description';

    public function handle(): void
    {

        $customFields = CustomField::query()->cursor()->all();

        foreach ($customFields as $customField) {

            foreach ($customField->customFieldsTypeObjects as $customFieldsTypeObject) {
                if (is_null($customField->value)) {
                    continue;
                }

                $main = [];
                foreach ($customField->value['value'] as $value) {

                    $encodedAnswer = json_encode(['value' => [$value]], JSON_UNESCAPED_UNICODE);

                    $count = CustomFieldValue::query()
                        ->whereRaw('value::jsonb @> ?', [$encodedAnswer])
                        ->count();


                    if ($count > 0) {
                        $main[] = $value;
                    }

                }

                if ($main) {
                    $encodedAnswer = json_encode(['value' => [array_unique($main)]], JSON_UNESCAPED_UNICODE);

                    CustomFieldValueTemp::query()
                        ->updateOrCreate(
                            [
                                'custom_field_id' => $customField->id,
                                'object_type' => $customFieldsTypeObject->type_id,
                                'category_id' => null,
                            ],
                            [
                                'value' => $encodedAnswer,
                            ]);
                }


                foreach ($customField->value['value'] as $value) {
                    $answers = [];
                    foreach (Category::query()->where('type_id', $customFieldsTypeObject->type_id)->get() as $category) {

                        if (is_null($value)) {
                            continue;
                        }

                        $ids = ObjectCategory::query()
                            ->where('category_id', $category->id)
                            ->get()
                            ->pluck('id')
                            ->toArray();

                        $encodedAnswer = json_encode(['value' => [$value]], JSON_UNESCAPED_UNICODE);

                        $count = CustomFieldValue::query()
                            ->whereIn('instance_id', $ids)
                            ->whereRaw('value::jsonb @> ?', [$encodedAnswer])
                            ->count();

                        if ($count > 0) {
                            $answers[] = $value;
                        }

                    }
                    if ($answers) {
                        $encodedAnswer = json_encode(['value' => [array_unique($answers)]], JSON_UNESCAPED_UNICODE);

                        CustomFieldValueTemp::query()
                            ->updateOrCreate(
                                [
                                    'custom_field_id' => $customField->id,
                                    'object_type' => $customFieldsTypeObject->type_id,
                                    'category_id' => $category->id,
                                ],
                                [
                                    'value' => $encodedAnswer,
                                ]);
                    }
                }

            }
        }


    }
}
