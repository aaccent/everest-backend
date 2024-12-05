<?php

namespace App\Modules\Tool\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Filter\Models\CategoryFields\CategoryField;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use App\Modules\Filter\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use App\Modules\Filter\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldSlugEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FilterSeeder extends Seeder
{
    public function run(): void
    {
        $this->setUpCategoryField();
        $this->setUp();
        $this->setUpTypeOBject();
        $this->setUpCharacteristics();
        $this->changeMainFilterByType();
    }

    private function setUpCategoryField()
    {
        $fields = [
            CategoryFieldTypeEnum::MAIN,
            CategoryFieldTypeEnum::FLAT,
            CategoryFieldTypeEnum::PLOT,
            CategoryFieldTypeEnum::HOUSE,
            CategoryFieldTypeEnum::COMMUNICATION,
            CategoryFieldTypeEnum::YARD,
        ];

        foreach ($fields as $field) {
            CategoryField::create([
                'id' => $field,
                'name' => $field->getLabel(),
            ]);
        }
    }

    public function setUpTypeOBject()
    {
        foreach (ObjectTypeEnum::cases() as $objectType) {
            $items = $this->getFieldsToRemoveByType($objectType);;

            foreach ($items as $key => $item) {

                if (!empty($item) && ($item[0]) == 'all') {
                    continue;
                }

                $categoryFields = CategoryField::query()
                    ->where('id', $key)
                    ->with(['fields' => function ($query) use ($item) {
                        $query->when(!empty($item), function ($query) use ($item) {
                            $query->whereNotIn('id', $item);
                        });
                    }])
                    ->first();

                foreach ($categoryFields->fields as $customField) {
                    CustomFieldTypeObject::query()
                        ->firstOrCreate([
                            'custom_field_id' => $customField->id,
                            'type_id' => $objectType->value
                        ]);
                }

            }
        }
    }


    private function getFieldsToRemoveByType(ObjectTypeEnum $type): array
    {
        return match ($type) {
            ObjectTypeEnum::NEW_BUILDING => [
                CategoryFieldTypeEnum::MAIN->value => [18, 13, 12, 14, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 15, 62, 19, 17, 64],
                CategoryFieldTypeEnum::COMMUNICATION->value => ['all'],
                CategoryFieldTypeEnum::FLAT->value => [],
                CategoryFieldTypeEnum::PLOT->value => ['all'],
                CategoryFieldTypeEnum::HOUSE->value => [48],
                CategoryFieldTypeEnum::YARD->value => [],
            ],
            ObjectTypeEnum::SECONDARY => [
                CategoryFieldTypeEnum::MAIN->value => [8, 13, 14, 12, 10, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 79, 19, 17, 64, 18],
                CategoryFieldTypeEnum::FLAT->value => [],
                CategoryFieldTypeEnum::HOUSE->value => [35, 48],
                CategoryFieldTypeEnum::YARD->value => [],
                CategoryFieldTypeEnum::PLOT->value => ['all'],
                CategoryFieldTypeEnum::COMMUNICATION->value => [],
            ],
            ObjectTypeEnum::HOUSE => [
                CategoryFieldTypeEnum::MAIN->value => [6, 18, 14, 10, 5, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 79, 19, 17, 64, 1],
                CategoryFieldTypeEnum::FLAT->value => ['all'],
                CategoryFieldTypeEnum::HOUSE->value => [35, 38],
                CategoryFieldTypeEnum::YARD->value => [45],
                CategoryFieldTypeEnum::PLOT->value => [],
                CategoryFieldTypeEnum::COMMUNICATION->value => ['all'],
            ],

            ObjectTypeEnum::PLOT => [
                CategoryFieldTypeEnum::MAIN->value => [1, 4, 6, 7, 8, 9, 13, 18, 14, 10, 5, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 19, 20, 17, 35, 36, 47],
                CategoryFieldTypeEnum::FLAT->value => ['all'],
                CategoryFieldTypeEnum::HOUSE->value => ['all'],
                CategoryFieldTypeEnum::YARD->value => ['all'],
                CategoryFieldTypeEnum::PLOT->value => [],
                CategoryFieldTypeEnum::COMMUNICATION->value => ['all'],
            ],

//            ObjectTypeEnum::COMMERCIAL => [
//                CategoryFieldTypeEnum::MAIN->value => [18, 13, 12,68,69,70,71,72,73,74,75,76,77],
//                CategoryFieldTypeEnum::FLAT->value => [],
//                CategoryFieldTypeEnum::PLOT->value => [],
//                CategoryFieldTypeEnum::HOUSE->value => [48],
//                CategoryFieldTypeEnum::COMMUNICATION->value => [],
//                CategoryFieldTypeEnum::YARD->value => [],
//            ],
//
//            ObjectTypeEnum::RENT => [
//                CategoryFieldTypeEnum::MAIN->value => [18,27,68,69,70,71,72,73,74,75,76,77],
//                CategoryFieldTypeEnum::FLAT->value => [],
//                CategoryFieldTypeEnum::PLOT->value => [],
//                CategoryFieldTypeEnum::HOUSE->value => [48],
//                CategoryFieldTypeEnum::COMMUNICATION->value => [],
//                CategoryFieldTypeEnum::YARD->value => [],
//            ],
            ObjectTypeEnum::GARAGE => [
                CategoryFieldTypeEnum::MAIN->value => [1, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 56, 57, 79, 62, 74, 71, 73, 79, 64],
                CategoryFieldTypeEnum::COMMUNICATION->value => ['all'],
                CategoryFieldTypeEnum::FLAT->value => ['all'],
                CategoryFieldTypeEnum::PLOT->value => ['all'],
                CategoryFieldTypeEnum::HOUSE->value => ['all'],
                CategoryFieldTypeEnum::YARD->value => ['all'],
            ],
            default => [],
        };
    }

    public function setUpCharacteristics()
    {
        $objects = ObjectModel::query()->get();

        $customFields = CustomField::query()
            ->where('instance_type', CustomFieldInstanceEnum::OBJECT)
            ->whereIn('field_type', [CustomFieldTypeEnum::MULTILIST, CustomFieldTypeEnum::INLINE_MULTILIST])
            ->get();

        foreach ($customFields as $customField) {
            foreach ($objects as $object) {

                $isExists = CustomFieldTypeObject::query()
                    ->where('type_id', $object->type_object)
                    ->where('custom_field_id', $customField->id)
                    ->exists();

                if (!$isExists) {
                    continue;
                }

                $values = CustomFieldAnswer::query()
                    ->where('custom_field_id', $customField->id)
                    ->get()
                    ->pluck('id')
                    ->toArray();

                if (empty($values)) {
                    continue;
                }

                CustomFieldValue::query()
                    ->create([
                        'custom_field_id' => $customField->id,
                        'custom_field_answer_id' => $values[array_rand($values)],
                        'instance_id' => $object->id,
                    ]);
            }
        }

        $customFields = CustomField::query()
            ->where('instance_type', CustomFieldInstanceEnum::OBJECT)
            ->where('field_type', CustomFieldTypeEnum::RANGE)
            ->get();

        foreach ($customFields as $customField) {
            foreach ($objects as $object) {

                $value = rand(0, 120);

                if ($customField->slug === 'price') {
                    $value = (int)$object->price;
                }

                if ($customField->slug === 'floor_flat') {
                    $value = rand(0, 10);
                }

                $isExists = CustomFieldTypeObject::query()
                    ->where('type_id', $object->type_object)
                    ->where('custom_field_id', $customField->id)
                    ->exists();

                if (!$isExists) {
                    continue;
                }

                CustomFieldValue::query()
                    ->create([
                        'custom_field_id' => $customField->id,
                        'value' => $value,
                        'instance_id' => $object->id,
                    ]);
            }
        }

        $complexs = Complex::query()->get();

        $customFields = CustomField::query()->where('instance_type', CustomFieldInstanceEnum::COMPLEX)->whereIn('field_type', [CustomFieldTypeEnum::MULTILIST, CustomFieldTypeEnum::INLINE_MULTILIST])->get();


        foreach ($customFields as $customField) {
            foreach ($complexs as $complex) {

                $values = CustomFieldAnswer::query()
                    ->where('custom_field_id', $customField->id)
                    ->get()
                    ->pluck('id')
                    ->toArray();

                CustomFieldValue::query()
                    ->create([
                        'custom_field_id' => $customField->id,
                        'custom_field_answer_id' => $values[array_rand($values)],
                        'instance_id' => $complex->id,
                    ]);
            }
        }
    }

    public function setUp()
    {
        $now = Carbon::now();


        $customField = CustomField::create([
            'name' => 'Тип недвижимости',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);


        CustomFieldAnswer::query()
            ->insert([
                [
                    'custom_field_id' => $customField->id,
                    'answer' => 'Квартира',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'custom_field_id' => $customField->id,
                    'answer' => 'Комната',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            ]);

        CustomField::create([
            'name' => 'Стоимость',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => ['value' => ['min' => 0, 'max' => 17400000]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'prefix' => '₽',
            'slug' => 'price',
        ]);

        CustomField::create([
            'name' => 'Стоимость',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => ['value' => ['min' => 0, 'max' => 17400000]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX,
            'is_main' => true,
            'prefix' => '₽'
        ]);

        $customField = CustomField::create([
            'name' => 'Комнатность',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::INLINE_MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'slug' => 'rooms'
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Студия', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 10],
                ['custom_field_id' => $customField->id, 'answer' => '1', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => '2', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => '3', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => '4+', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
            ]);

        CustomField::create([
            'name' => 'Секция',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'section',
            'is_hidden' => true
        ]);

        CustomField::create([
            'name' => 'Номер квартиры',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'flat_number',
            'is_hidden' => true
        ]);

        CustomField::create([
            'name' => 'Общая площадь',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'prefix' => 'м²',
            'slug' => 'square',
        ]);

        CustomField::create([
            'name' => 'Этажей в квартире',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => ['value' => ['min' => 6, 'max' => 24]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'floor_flat',
            'prefix' => 'Этаж',
        ]);

        CustomField::create([
            'name' => 'Этаж',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'slug' => 'floor',
            'prefix' => 'этаж',
            'is_hidden' => false
        ]);

        CustomField::create([
            'name' => 'Этажей в квартире',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => ['value' => ['min' => 6, 'max' => 24]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX,
            'prefix' => 'Этаж',
        ]);

        $customField = CustomField::create([
            'name' => 'Срок сдачи',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'is_hidden' => true,
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'ЖК сдан', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '1 кв 2024 г', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '2 кв 2024 г', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '3 кв 2024 г', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '4 кв 2024 г', 'created_at' => $now, 'updated_at' => $now]
            ]);

        $customField = CustomField::create([
            'name' => 'Дата сдачи',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => ['value' => ["ЖК сдан", "1 кв 2024 г", "2 кв 2024 г", "3 кв 2024 г", "4 кв 2024 г"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'ЖК сдан', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '1 кв 2024 г', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '2 кв 2024 г', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '3 кв 2024 г', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '4 кв 2024 г', 'created_at' => $now, 'updated_at' => $now]
            ]);

        $customField = CustomField::create([
            'name' => 'Класс объекта',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Экономкласс', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Комфорткласс', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Комфорт-плюс', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Бизнес-класс', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Премиум-класс', 'created_at' => $now, 'updated_at' => $now]
            ]);

        $customField = CustomField::create([
            'name' => 'Класс объекта',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Экономкласс', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Комфорткласс', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Комфорт-плюс', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Бизнес-класс', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Премиум-класс', 'created_at' => $now, 'updated_at' => $now]
            ]);


//        CustomField::create([
//            'name' => 'Площадь участка',
//            'category_field_id' => CategoryFieldTypeEnum::PLOT,
////            'value' => ['value' => ['min' => 11, 'max' => 127]],
//            'field_type' => CustomFieldTypeEnum::RANGE,
//            'instance_type' => CustomFieldInstanceEnum::OBJECT,
//            'prefix' => 'сот',
//            'is_main' => false,
//            'slug' => 'square_plot',
//            'is_hidden' => true,
//        ]);


        CustomField::create([
            'name' => 'До города',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'prefix' => 'км',
            'is_rent' => true,
            'slug' => 'city_distance',
            'is_hidden' => false,
        ]);

        $customField = CustomField::create([
            'name' => 'Период аренды',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_rent' => true,
            'slug' => 'rent',
            'is_hidden' => true,
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Посуточно', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'До 6 месяцев', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Долгосрочная основа', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],

            ]);

        CustomField::create([
            'name' => 'Со скидкой',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => null,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Без брони',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => null,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Новинка',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => null,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Trade-in',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
//            'value' => null,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_hidden' => true,
        ]);

        $customField = CustomField::create([
            'name' => 'Тип планировки',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'layout'
        ]);

        CustomFieldAnswer::query()
            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => '1 ком', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => '2 ком', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => '3 ком', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => '4 ком', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => '5 ком+', 'created_at' => $now, 'updated_at' => $now]
                ['custom_field_id' => $customField->id, 'answer' => 'Смежно-изолированная', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Изолированная', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Смежная', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],

            ]);

        $customField = CustomField::create([
            'name' => 'Тип отделки',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'furnish'
        ]);

//        CustomFieldAnswer::query()
//            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => 'Черновая', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Предчистовая', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Чистовая', 'created_at' => $now, 'updated_at' => $now],
//            ]);
        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Косметический ремонт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Евроремонт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Без ремонта', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Дизайнерский', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Ремонт от застройщика', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 5],
                ['custom_field_id' => $customField->id, 'answer' => 'Без отделки', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 9],
                ['custom_field_id' => $customField->id, 'answer' => 'Чистовая', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 7],
                ['custom_field_id' => $customField->id, 'answer' => 'Черновая', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 6],
                ['custom_field_id' => $customField->id, 'answer' => 'Под ключ', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 8],
            ]);

        CustomField::create([
            'name' => 'Площадь кухни',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
//            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'prefix' => 'м²',
            'slug' => 'square_kitchen',
        ]);

        CustomField::create([
            'name' => 'Площадь холла',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
//            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'prefix' => 'м²',
        ]);

        CustomField::create([
            'name' => 'Площадь ванной комнаты',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
//            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'prefix' => 'м²',
        ]);

        $customField = CustomField::create([
            'name' => 'Балкон',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'loggia',
        ]);

        CustomFieldAnswer::query()
            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => 'Есть балкон', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Без балкона', 'created_at' => $now, 'updated_at' => $now],

                ['custom_field_id' => $customField->id, 'answer' => 'Без балкона', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => null],
                ['custom_field_id' => $customField->id, 'answer' => 'Балкон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([1])],
                ['custom_field_id' => $customField->id, 'answer' => 'Балкон, Лоджия', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([1, 3])],
                ['custom_field_id' => $customField->id, 'answer' => 'Нет', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([0])],
                ['custom_field_id' => $customField->id, 'answer' => 'Лоджия', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([3])],
                ['custom_field_id' => $customField->id, 'answer' => 'Балкон, Французский балкон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([1, 2])],
                ['custom_field_id' => $customField->id, 'answer' => 'Застекленный балкон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([6])],
                ['custom_field_id' => $customField->id, 'answer' => 'Застекленная лоджия', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([5])],
                ['custom_field_id' => $customField->id, 'answer' => 'Застекленная лоджия, Застекленная лоджия', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([5, 5])],
                ['custom_field_id' => $customField->id, 'answer' => 'Застекленная лоджия, Застекленный балкон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([5, 6])],
                ['custom_field_id' => $customField->id, 'answer' => 'Терраса', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([4])],
                ['custom_field_id' => $customField->id, 'answer' => 'Лоджия, Лоджия', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([3, 3])],
                ['custom_field_id' => $customField->id, 'answer' => 'Застекленная лоджия, Застекленная лоджия, Застекленный балкон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([5, 5, 6])],
                ['custom_field_id' => $customField->id, 'answer' => 'Лоджия, Застекленная лоджия', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode(['3', '5'])],
                ['custom_field_id' => $customField->id, 'answer' => 'Балкон, Балкон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([1, 1])],
                ['custom_field_id' => $customField->id, 'answer' => 'Французский балкон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([2])],
                ['custom_field_id' => $customField->id, 'answer' => 'Лоджия, Балкон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([3, 1])],
            ]);


        CustomField::create([
            'name' => 'Площадь балкона',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'prefix' => 'м²',
            'slug' => 'loggia_area',
            'is_hidden' => true,
        ]);


        $customField = CustomField::create([
            'name' => 'Вид из окон',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'window_view'
        ]);

        CustomFieldAnswer::query()
            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => 'Вид во двор', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Вид на реку', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Вид на школу', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Вид на город', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Вид на парк', 'created_at' => $now, 'updated_at' => $now]
                ['custom_field_id' => $customField->id, 'answer' => 'Во двор и на улицу', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Во двор', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'На улицу', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],

            ]);

        $customField = CustomField::create([
            'name' => 'Межевание',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'геодезический', 'created_at' => $now, 'updated_at' => $now],
            ]);

        $customField = CustomField::create([
            'name' => 'Ограждение',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Отсутствует', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Дерево', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Сетка рабица', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Профнастил', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Кирпич', 'created_at' => $now, 'updated_at' => $now]
            ]);

        $customField = CustomField::create([
            'name' => 'Дорога',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'road',
            'is_hidden' => false,
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Асфальт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Асфальтная крошка', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Грунт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
            ]);

        $customField = CustomField::create([
            'name' => 'Категория земли',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Земли населенных пунктов', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Земли промышленности', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Земли сельскохозяйственного назначения', 'created_at' => $now, 'updated_at' => $now]
            ]);


        $customField = CustomField::create([
            'name' => 'Назначение',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Для индивидуального жилищного строительства (ИЖС)', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Для садоводства', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Для ведения личного подсобного хозяйства', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Для коммерческого использования', 'created_at' => $now, 'updated_at' => $now]
            ]);

        $customField = CustomField::create([
            'name' => 'Тип канализации',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'sewerage_plot'
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Локальное (септик)', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Городская', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Поселковая', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
            ]);

        $customField = CustomField::create([
            'name' => 'Тип электричества',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Центральное', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Автономное', 'created_at' => $now, 'updated_at' => $now]
            ]);

        $customField = CustomField::create([
            'name' => 'Тип отопления',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'heating_plot',
            'is_hidden' => false,
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Центральное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Индивидуальное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 11],
                ['custom_field_id' => $customField->id, 'answer' => 'Нет', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 0],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел уголь', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 5],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел электро', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 6],
                ['custom_field_id' => $customField->id, 'answer' => 'Печное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Электрообогрев', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 10],
                ['custom_field_id' => $customField->id, 'answer' => 'Автономное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 12],
                ['custom_field_id' => $customField->id, 'answer' => 'Камин', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Печь+камин', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 9],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел солярка', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел газ', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 7],
                ['custom_field_id' => $customField->id, 'answer' => 'Паровое', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 8],

            ]);

        $customField = CustomField::create([
            'name' => 'Тип отопления',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'heating'
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Центральное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Индивидуальное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 11],
                ['custom_field_id' => $customField->id, 'answer' => 'Нет', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 0],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел уголь', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 5],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел электро', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 6],
                ['custom_field_id' => $customField->id, 'answer' => 'Печное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Электрообогрев', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 10],
                ['custom_field_id' => $customField->id, 'answer' => 'Автономное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 12],
                ['custom_field_id' => $customField->id, 'answer' => 'Камин', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Печь+камин', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 9],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел солярка', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел газ', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 7],
                ['custom_field_id' => $customField->id, 'answer' => 'Паровое', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 8],
            ]);

        $customField = CustomField::create([
            'name' => 'Тип водоснабжения',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'water_plot',
            'is_hidden' => false,
        ]);
//
        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Индивидуальное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Летний водопровод', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Городское', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Поселковое', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
            ]);

        $customField = CustomField::create([
            'name' => 'Застройщик',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'is_hidden' => true,
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'ПИК', 'created_at' => $now, 'updated_at' => $now]
            ]);


//        ????????
        $customField = CustomField::create([
            'name' => 'Тип постройки',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'building_type'
        ]);

//        CustomFieldAnswer::query()
//            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => 'Квадрат', 'created_at' => $now, 'updated_at' => $now]
//            ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Кирпичный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Панельный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Брус', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 22],
                ['custom_field_id' => $customField->id, 'answer' => 'Пенобетон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 25],
                ['custom_field_id' => $customField->id, 'answer' => 'Блоки', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 24],
                ['custom_field_id' => $customField->id, 'answer' => 'Блочный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 7],
                ['custom_field_id' => $customField->id, 'answer' => 'Монолитный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Каркасный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 16],
                ['custom_field_id' => $customField->id, 'answer' => 'Газобетон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 28],
                ['custom_field_id' => $customField->id, 'answer' => 'Деревянный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 17],
                ['custom_field_id' => $customField->id, 'answer' => 'Кирпично-монолитный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 19],
                ['custom_field_id' => $customField->id, 'answer' => 'Шлакобетон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 26],
                ['custom_field_id' => $customField->id, 'answer' => 'Металл', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 23],
                ['custom_field_id' => $customField->id, 'answer' => 'Бревенчатый', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 30],
                ['custom_field_id' => $customField->id, 'answer' => 'Старый фонд', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 10],
                ['custom_field_id' => $customField->id, 'answer' => 'Сталинский', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 12],
                ['custom_field_id' => $customField->id, 'answer' => 'Щитовой', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 6],

            ]);

        CustomField::create([
            'name' => 'Год постройки',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
//            'value' => ['value' => ['min' => 1900, 'max' => 2024]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'prefix' =>  'Год',
            'slug' => 'built_year'
        ]);

        $customField = CustomField::create([
            'name' => 'Лифт',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'elevator',
        ]);

        CustomFieldAnswer::query()
            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => 'Новый', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Старый', 'created_at' => $now, 'updated_at' => $now]

                ['custom_field_id' => $customField->id, 'answer' => 'Нет лифта', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 0],
                ['custom_field_id' => $customField->id, 'answer' => '1 лифт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => '2 лифта', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Только грузовой', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 100],
                ['custom_field_id' => $customField->id, 'answer' => '1 + грузовой', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 101],
                ['custom_field_id' => $customField->id, 'answer' => '3 и более', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
            ]);

        CustomField::create([
            'name' => 'Этажность',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
//            'value' => ['value' => ['min' => 11, 'max' => 12]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'prefix' => 'Этажность',
            'slug' => 'floors',
        ]);

        CustomField::create([
            'name' => 'Газ',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'gaz',
            'is_hidden' => true,
        ]);


        $customField = CustomField::create([
            'name' => 'Тип канализации',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'sewerage'
        ]);

        CustomFieldAnswer::query()
            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => 'Центральная', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Септик', 'created_at' => $now, 'updated_at' => $now]
                ['custom_field_id' => $customField->id, 'answer' => 'Локальное (септик)', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Городская', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Поселковая', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
            ]);

        $customField = CustomField::create([
            'name' => 'Тип электричества',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Центральное', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Автономное', 'created_at' => $now, 'updated_at' => $now]
            ]);

        $customField = CustomField::create([
            'name' => 'Тип водоснабжения',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'water'
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Индивидуальное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Летний водопровод', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Городское', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Поселковое', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
            ]);

        $customField = CustomField::create([
            'name' => 'Парковка',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'parking'
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Наземная', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Открытая', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Во дворе', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Нет', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 7],

            ]);

        $customField = CustomField::create([
            'name' => 'Благоустройство',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Открытая', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => 'Крытая', 'created_at' => $now, 'updated_at' => $now]
            ]);

        $customField = CustomField::create([
            'name' => 'Дорога',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'road_yard'
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Асфальт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Асфальтная крошка', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Грунт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
            ]);


        $customField = CustomField::create([
            'name' => 'Тип отделки',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'furnish_house',
            'is_hidden' => true,
        ]);

//        CustomFieldAnswer::query()
//            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => 'Черновая', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Предчистовая', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'Чистовая', 'created_at' => $now, 'updated_at' => $now],
//            ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Косметический ремонт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Евроремонт', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Без ремонта', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Дизайнерский', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Ремонт от застройщика', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 5],
                ['custom_field_id' => $customField->id, 'answer' => 'Без отделки', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 9],
                ['custom_field_id' => $customField->id, 'answer' => 'Чистовая', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 7],
                ['custom_field_id' => $customField->id, 'answer' => 'Черновая', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 6],
                ['custom_field_id' => $customField->id, 'answer' => 'Под ключ', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 8],
            ]);

        CustomField::create([
            'name' => 'Жилая площадь',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'prefix' => 'м²',
            'slug' => 'area_living',
            'is_hidden' => true,
        ]);

        CustomField::create([
            'name' => 'Площадь прихожей',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'prefix' => 'м²',
            'slug' => 'area_hallway',
            'is_hidden' => true,
        ]);

        CustomField::create([
            'name' => 'Высота потолка',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'prefix' => 'м',
            'slug' => 'roof_height',
            'is_hidden' => true,
        ]);

        $customField = CustomField::create([
            'name' => 'Санузел',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'prefix' => 'м',
            'slug' => 'bathroom',
            'is_hidden' => true,
        ]);

        CustomFieldAnswer::query()
            ->insert([
//                ['custom_field_id' => $customField->id, 'answer' => '1 раздельный', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => '2 раздельный', 'created_at' => $now, 'updated_at' => $now],
//                ['custom_field_id' => $customField->id, 'answer' => 'совместный', 'created_at' => $now, 'updated_at' => $now],
                ['custom_field_id' => $customField->id, 'answer' => '1 раздельный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([2])],
                ['custom_field_id' => $customField->id, 'answer' => '1 совмещенный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([1])],
                ['custom_field_id' => $customField->id, 'answer' => '2 раздельных', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([2, 2])],
                ['custom_field_id' => $customField->id, 'answer' => '3 раздельных', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([2, 2, 2])],
                ['custom_field_id' => $customField->id, 'answer' => 'Нет', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([0])],
                ['custom_field_id' => $customField->id, 'answer' => 'Во дворе', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([3])],
                ['custom_field_id' => $customField->id, 'answer' => '1 совмещенный 1 раздельный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([2, 1])],
                ['custom_field_id' => $customField->id, 'answer' => '1 раздельный 1 совмещенный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([1, 2])],
                ['custom_field_id' => $customField->id, 'answer' => '2 совмещенных', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => json_encode([1, 1])],
            ]);


        CustomField::create([
            'name' => 'Кадастровый номер',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'cadastral_num',
            'is_hidden' => true,
        ]);

        CustomField::create([
            'name' => 'Кадастровый номер участка',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'cadastral_num_land',
            'is_hidden' => true,
        ]);

        CustomField::create([
            'name' => 'Корпус',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX,
            'is_main' => false,
            'slug' => 'corpus'
        ]);


        CustomField::create([
            'name' => 'Мусоропровод',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'garbage_chute',
            'is_hidden' => true,
        ]);


        CustomField::create([
            'name' => 'Площадь комнаты',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'prefix' => 'м²',
            'slug' => 'area_room',
            'is_hidden' => true,
        ]);

        CustomField::create([
            'name' => 'Наличие электричества',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'has_electricity',
            'is_hidden' => true
        ]);

        CustomField::create([
            'name' => 'Электричество',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'electricity',
            'is_hidden' => true
        ]);

        CustomField::create([
            'name' => 'Мощность электричества',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'prefix' => 'кВт',
            'slug' => 'electricity_kw',
            'is_hidden' => true
        ]);

        CustomField::create([
            'name' => 'Площадь земельного участка',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'prefix' => 'м²',
            'slug' => 'area_land',
            'is_hidden' => false
        ]);


        CustomField::create([
            'name' => 'Бассейн',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'pool',
            'is_hidden' => true
        ]);


        CustomField::create([
            'name' => 'Сауна',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'sauna',
            'is_hidden' => true
        ]);

        CustomField::create([
            'name' => 'Серийный номер дома',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'prefix' => 'м²',
            'slug' => 'house_serial',
            'is_hidden' => true,
        ]);

        CustomField::create([
            'name' => 'Этажность',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'prefix' => 'Этажность',
            'slug' => 'floors_garage',
            'is_hidden' => false
        ]);

        CustomField::create([
            'name' => 'Этажей в гараже',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'floor_flat_garage',
            'prefix' => 'Этаж',
            'is_hidden' => false
        ]);

        CustomField::create([
            'name' => 'Этаж',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'slug' => 'floor_garage',
            'prefix' => 'этаж',
            'is_hidden' => false
        ]);

        CustomField::create([
            'name' => 'Общая площадь',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'prefix' => 'м²',
            'is_main' => true,
            'slug' => 'square_garage',
            'is_hidden' => false
        ]);

        $customField = CustomField::create([
            'name' => 'Тип отопления',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'heating_garage',
            'is_hidden' => false
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Центральное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Индивидуальное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 11],
                ['custom_field_id' => $customField->id, 'answer' => 'Нет', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 0],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел уголь', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 5],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел электро', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 6],
                ['custom_field_id' => $customField->id, 'answer' => 'Печное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Электрообогрев', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 10],
                ['custom_field_id' => $customField->id, 'answer' => 'Автономное', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 12],
                ['custom_field_id' => $customField->id, 'answer' => 'Камин', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
                ['custom_field_id' => $customField->id, 'answer' => 'Печь+камин', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 9],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел солярка', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Котел газ', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 7],
                ['custom_field_id' => $customField->id, 'answer' => 'Паровое', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 8],
            ]);

        CustomField::create([
            'name' => 'Номер',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'flat_number_garage',
            'is_hidden' => false
        ]);

        CustomField::create([
            'name' => 'Наличие электричества',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => false,
            'slug' => 'has_electricity_garage',
            'is_hidden' => false
        ]);

        $customField = CustomField::create([
            'name' => 'Материал стен',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'wall_material',
            'is_hidden' => false
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Блочный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 6],
                ['custom_field_id' => $customField->id, 'answer' => 'Бетон', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 7],
                ['custom_field_id' => $customField->id, 'answer' => 'Кирпичный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 13],
                ['custom_field_id' => $customField->id, 'answer' => 'Монолитный', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 17],

            ]);

        CustomField::create([
            'name' => 'Мусоропровод',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'garbage_chute_garage',
            'is_hidden' => false
        ]);

        $customField =  CustomField::create([
            'name' => 'Вход',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'entrance_type',
            'is_hidden' => true
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'С улицы (общий)', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 1],
                ['custom_field_id' => $customField->id, 'answer' => 'Со двора (общий)', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 2],
                ['custom_field_id' => $customField->id, 'answer' => 'Отдельный вход с улицы', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 4],
                ['custom_field_id' => $customField->id, 'answer' => 'Отдельный вход со двора', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 3],
            ]);

        $customField =  CustomField::create([
            'name' => 'Вид здания',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'slug' => 'realty_class',
            'is_hidden' => true
        ]);

        CustomFieldAnswer::query()
            ->insert([
                ['custom_field_id' => $customField->id, 'answer' => 'Бизнес-центр', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 20],
                ['custom_field_id' => $customField->id, 'answer' => 'Другой', 'created_at' => $now, 'updated_at' => $now, 'external_answer_id' => 40],
            ]);
    }

    private function changeMainFilterByType(): void
    {
        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::GARAGE->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::SQUARE_GARAGE]);
            })->update([
                'is_main' => true
            ]);

        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::NEW_BUILDING->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::ROOMS, CustomFieldSlugEnum::SQUARE, CustomFieldSlugEnum::FLOOR]);
            })->update([
                'is_main' => true
            ]);

        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::ROOMS, CustomFieldSlugEnum::SQUARE, CustomFieldSlugEnum::FLOOR]);
            })->update([
                'is_main' => true
            ]);

        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::HOUSE->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::ROOMS, CustomFieldSlugEnum::SQUARE, CustomFieldSlugEnum::FLOOR]);
            })->update([
                'is_main' => true
            ]);

        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::PLOT->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::AREA_LAND, CustomFieldSlugEnum::CITY_DISTANCE]);
            })->update([
                'is_main' => true
            ]);
    }
}
