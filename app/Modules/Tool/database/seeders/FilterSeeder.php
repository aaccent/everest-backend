<?php

namespace App\Modules\Tool\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use Illuminate\Database\Seeder;

class FilterSeeder extends Seeder
{
    public function run(): void
    {
        $this->setUpCategoryField();
        $this->setUp();
        $this->setUpTypeOBject();
        $this->setUpCharacteristics();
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
            $items = $this->getFieldsToRemoveByType($objectType);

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
                CategoryFieldTypeEnum::MAIN->value => [18, 13, 12, 14],
                CategoryFieldTypeEnum::COMMUNICATION->value => ['all'],
                CategoryFieldTypeEnum::FLAT->value => [],
                CategoryFieldTypeEnum::PLOT->value => [],
                CategoryFieldTypeEnum::HOUSE->value => [],
                CategoryFieldTypeEnum::YARD->value => [],
            ],
            ObjectTypeEnum::SECONDARY => [
                CategoryFieldTypeEnum::MAIN->value => [8, 13, 14, 12, 10],
                CategoryFieldTypeEnum::FLAT->value => [],
                CategoryFieldTypeEnum::HOUSE->value => [35],
                CategoryFieldTypeEnum::YARD->value => [],
                CategoryFieldTypeEnum::PLOT->value => [],
                CategoryFieldTypeEnum::COMMUNICATION->value => [],
            ],
            ObjectTypeEnum::HOUSE => [
                CategoryFieldTypeEnum::MAIN->value => [4, 6, 18, 14, 10, 5],
                CategoryFieldTypeEnum::FLAT->value => ['all'],
                CategoryFieldTypeEnum::HOUSE->value => [35, 38],
                CategoryFieldTypeEnum::YARD->value => [45],
                CategoryFieldTypeEnum::PLOT->value => [],
                CategoryFieldTypeEnum::COMMUNICATION->value => [],
            ],

            ObjectTypeEnum::PLOT => [
                CategoryFieldTypeEnum::MAIN->value => [4, 6, 18, 14, 10, 5],
                CategoryFieldTypeEnum::FLAT->value => ['all'],
                CategoryFieldTypeEnum::HOUSE->value => ['all'],
                CategoryFieldTypeEnum::YARD->value => ['all'],
                CategoryFieldTypeEnum::PLOT->value => [],
                CategoryFieldTypeEnum::COMMUNICATION->value => [],
            ],

            ObjectTypeEnum::COMMERCIAL => [
                CategoryFieldTypeEnum::MAIN->value => [18, 13, 12],
                CategoryFieldTypeEnum::FLAT->value => [],
                CategoryFieldTypeEnum::PLOT->value => [],
                CategoryFieldTypeEnum::HOUSE->value => [],
                CategoryFieldTypeEnum::COMMUNICATION->value => [],
                CategoryFieldTypeEnum::YARD->value => [],
            ],

            ObjectTypeEnum::RENT => [
                CategoryFieldTypeEnum::MAIN->value => [18],
                CategoryFieldTypeEnum::FLAT->value => [],
                CategoryFieldTypeEnum::PLOT->value => [],
                CategoryFieldTypeEnum::HOUSE->value => [],
                CategoryFieldTypeEnum::COMMUNICATION->value => [],
                CategoryFieldTypeEnum::YARD->value => [],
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
                $values = $customField->value;

                $value = $values['value'];

                $count = count($value);

                $rand = rand(0, $count);

                $number = $rand == 0 ? 0 : $rand - 1;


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
                        'value' => ['value' => [$value[$number]]],
                        'instance_id' => $object->id,
                        'instance_type' => CustomFieldInstanceEnum::OBJECT
                    ]);
            }
        }

        $customFields = CustomField::query()
            ->where('instance_type', CustomFieldInstanceEnum::OBJECT)
            ->where('field_type', CustomFieldTypeEnum::RANGE)
            ->get();

        foreach ($customFields as $customField) {
            foreach ($objects as $object) {
                $values = $customField->value['value'];

                $value = rand($values['min'], $values['max']);

                if ($customField->slug === 'price') {
                    $value = (int)$object->price;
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
                        'value' => ['value' => $value],
                        'instance_id' => $object->id,
                        'instance_type' => CustomFieldInstanceEnum::OBJECT
                    ]);
            }
        }

        $complexs = NewBuilding::query()->get();

        $customFields = CustomField::query()->where('instance_type', CustomFieldInstanceEnum::COMPLEX)->whereIn('field_type', [CustomFieldTypeEnum::MULTILIST, CustomFieldTypeEnum::INLINE_MULTILIST])->get();


        foreach ($customFields as $customField) {
            foreach ($complexs as $complex) {
                $values = $customField->value;

                $value = $values['value'];

                $count = count($value);

                $rand = rand(0, $count);

                $number = $rand == 0 ? 0 : $rand - 1;

                CustomFieldValue::query()
                    ->create([
                        'custom_field_id' => $customField->id,
                        'value' => ['value' => [$value[$number]]],
                        'instance_id' => $complex->id,
                        'instance_type' => CustomFieldInstanceEnum::COMPLEX
                    ]);
            }
        }
    }

    public function setUp()
    {
        CustomField::create([
            'name' => 'Тип недвижимости',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ["Квартира", "Комната"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Стоимость',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ['min' => 0, 'max' => 17400000]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'prefix' => '₽',
            'slug' => 'price',
        ]);

        CustomField::create([
            'name' => 'Стоимость',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ['min' => 0, 'max' => 17400000]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX,
            'is_main' => true,
            'prefix' => '₽'
        ]);

        CustomField::create([
            'name' => 'Комнатность',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ["Студия", "1", "2", "3", "4+"]],
            'field_type' => CustomFieldTypeEnum::INLINE_MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'slug' => 'room'
        ]);

        CustomField::create([
            'name' => 'Общая площадь',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'prefix' => 'м²',
            'slug' => 'square',
        ]);

        CustomField::create([
            'name' => 'Этаж',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ['min' => 6, 'max' => 24]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT,
            'is_main' => true,
            'slug' => 'floor'
        ]);

        CustomField::create([
            'name' => 'Этаж',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ['min' => 6, 'max' => 24]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX,
            'is_main' => true
        ]);

        CustomField::create([
            'name' => 'Срок сдачи',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ["ЖК сдан", "1 кв 2024 г", "2 кв 2024 г", "3 кв 2024 г", "4 кв 2024 г"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Дата сдачи',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ["ЖК сдан", "1 кв 2024 г", "2 кв 2024 г", "3 кв 2024 г", "4 кв 2024 г"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX
        ]);

        CustomField::create([
            'name' => 'Класс объекта',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ["Экономкласс", "Комфорткласс", "Комфорт-плюс", "Бизнес-класс", "Премиум-класс"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);


        CustomField::create([
            'name' => 'Класс объекта',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ["Экономкласс", "Комфорткласс", "Комфорт-плюс", "Бизнес-класс", "Премиум-класс"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::COMPLEX
        ]);

        CustomField::create([
            'name' => 'Площадь участка, сот',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'До города',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Период аренды', // что-то придумать
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => ['value' => ["Посуточно", "На долгий срок"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Со скидкой',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => null,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Без брони',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => null,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Новинка',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => null,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Trade-in',
            'category_field_id' => CategoryFieldTypeEnum::MAIN,
            'value' => null,
            'field_type' => CustomFieldTypeEnum::TOGGLE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип планировки',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["1 ком", "2 ком", "3 ком", "4 ком", "5 ком+"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип отделки',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Черновая", "Предчистовая", "Чистовая", "Под ключ"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Площадь кухни',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Площадь холла',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Площадь ванной комнаты',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Балкон',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Есть балкон", "Без балкона"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Вид из окон',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Вид во двор", "Вид на реку", "Вид на школу", "Вид на город", "Вид на парк"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Межевание',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Выбрать"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Ограждение',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Отсутствует", "Дерево", "Сетка рабица", "Профнастил", "Кирпич"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);


        CustomField::create([
            'name' => 'Дорога',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Асфальт", "Грунт", "Щебень", "Асфальтовая срезка"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Категория земли',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Земли населенных пунктов", "Земли промышленности", "Земли сельскохозяйственного назначения"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Назначение',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Для индивидуального жилищного строительства (ИЖС)", "Для ведения личного подсобного хозяйства (ЛПХ)", "Для садоводства и огородничества", "Другое"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип канализации',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Центральная", "Септик"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип электричества',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Центральное", "Автономное"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип отопления',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Газовое", "Электрическое", "Твердотопливное", "Печное", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип водоснабжения',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Колодец", "Скважина", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Застройщик',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["ПИК"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

//        ????????
        CustomField::create([
            'name' => 'Тип постройки',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["Квадрат"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Год постройки',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ['min' => 1900, 'max' => 2024]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Лифт',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["новый", "Старый"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Этажность',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ['min' => 11, 'max' => 12]],
            'field_type' => CustomFieldTypeEnum::RANGE,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип газификации',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["Газ", "Газ"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип канализации',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["Центральная", "Септик"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип электричества',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["Центральное", "Автономное"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип отопления',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["Газовое", "Электрическое", "Твердотопливное", "Печное", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Тип водоснабжения',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["Колодец", "Скважина", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Парковка',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'value' => ['value' => ["Открытая", "Крытая"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Благоустройство',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'value' => ['value' => ["Открытая", "Крытая"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

        CustomField::create([
            'name' => 'Дорога',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'value' => ['value' => ["Асфальт", "Грунт", "Щебень", "Асфальтовая срезка"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
            'instance_type' => CustomFieldInstanceEnum::OBJECT
        ]);

    }


}
