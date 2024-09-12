<?php

namespace App\Modules\Tool\Commands;

use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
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
        $this->generateForObject();
        $this->generateForComplex();

    }

    private function generateForObject()
    {
        $customFields = CustomField::query()->where('instance_type', CustomFieldInstanceEnum::OBJECT)->cursor()->all();

        foreach ($customFields as $customField) {

            foreach ($customField->customFieldsTypeObjects as $customFieldsTypeObject) {
                if (is_null($customField->value)) {
                    continue;
                }

                if ($customField->field_type == CustomFieldTypeEnum::MULTILIST || $customField->field_type == CustomFieldTypeEnum::INLINE_MULTILIST) {
                    $this->generateForMultilist($customField, $customFieldsTypeObject, CustomFieldInstanceEnum::OBJECT);
                }

                if ($customField->field_type == CustomFieldTypeEnum::RANGE) {
                    $this->generateRange($customField, $customFieldsTypeObject, CustomFieldInstanceEnum::OBJECT);
                }


            }
        }
    }

    private function generateForComplex()
    {
        $customFields = CustomField::query()->where('instance_type', CustomFieldInstanceEnum::COMPLEX)->cursor()->all();

        foreach ($customFields as $customField) {

            foreach ($customField->customFieldsTypeObjects as $customFieldsTypeObject) {
                if (is_null($customField->value)) {
                    continue;
                }

                if ($customField->field_type == CustomFieldTypeEnum::MULTILIST || $customField->field_type == CustomFieldTypeEnum::INLINE_MULTILIST) {
                    $this->generateForMultilist($customField, $customFieldsTypeObject, CustomFieldInstanceEnum::COMPLEX);
                }

                if ($customField->field_type == CustomFieldTypeEnum::RANGE) {
                    $this->generateRange($customField, $customFieldsTypeObject, CustomFieldInstanceEnum::COMPLEX);
                }


            }
        }
    }

    private function generateForMultilist($customField, $customFieldsTypeObject, CustomFieldInstanceEnum $instanceEnum)
    {
        $main = [];

        foreach ($customField->value['value'] as $value) {

            $encodedAnswer = json_encode(['value' => [$value]], JSON_UNESCAPED_UNICODE);

            $count = CustomFieldValue::query()
                ->where('custom_field_id', $customField->id)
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
                        'value' => ['value' => array_unique($main)]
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

                CustomFieldValueTemp::query()
                    ->updateOrCreate(
                        [
                            'custom_field_id' => $customField->id,
                            'object_type' => $customFieldsTypeObject->type_id,
                            'category_id' => $category->id,
                            'instance_type' => $instanceEnum
                        ],
                        [
                            'value' => ['value' => array_unique($answers)],
                        ]);
            }
        }
    }

    private function generateRange($customField, $customFieldsTypeObject, CustomFieldInstanceEnum $instanceEnum)
    {
        $min = CustomFieldValue::query()
            ->where('custom_field_id', $customField->id)
            ->selectRaw('MIN((value->>\'value\')::INTEGER) as min_value')
            ->value('min_value');

        $max = CustomFieldValue::query()
            ->where('custom_field_id', $customField->id)
            ->selectRaw('MAX((value->>\'value\')::INTEGER) as max_value')
            ->value('max_value');


        $data = [
            'max' => (int)$max,
            'min' => (int)$min,
        ];

        CustomFieldValueTemp::query()
            ->updateOrCreate(
                [
                    'custom_field_id' => $customField->id,
                    'object_type' => $customFieldsTypeObject->type_id,
                    'instance_type' => $instanceEnum
                ],
                [
                    'value' => ['value' => $data],
                ]);

        $answers = [];

        foreach (Category::query()->where('type_id', $customFieldsTypeObject->type_id)->get() as $category) {

            $ids = ObjectCategory::query()
                ->where('category_id', $category->id)
                ->get()
                ->pluck('id')
                ->toArray();

            $min = CustomFieldValue::query()
                ->whereIn('instance_id', $ids)
                ->where('custom_field_id', $customField->id)
                ->selectRaw('MIN((value->>\'value\')::INTEGER) as min_value')
                ->value('min_value');

            $max = CustomFieldValue::query()
                ->whereIn('instance_id', $ids)
                ->where('custom_field_id', $customField->id)
                ->selectRaw('MAX((value->>\'value\')::INTEGER) as max_value')
                ->value('max_value');

            $answers = [
                'max' => (int)$max,
                'min' => (int)$min,
            ];

            CustomFieldValueTemp::query()
                ->updateOrCreate(
                    [
                        'custom_field_id' => $customField->id,
                        'object_type' => $customFieldsTypeObject->type_id,
                        'category_id' => $category->id,
                        'instance_type' => $instanceEnum
                    ],
                    [
                        'value' => ['value' => $answers],
                    ]);

        }


    }
}
