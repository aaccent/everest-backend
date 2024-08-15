<?php

namespace App\Modules\Tool\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Enum\CategoryFieldTypeEnum;
use App\Modules\Tool\Enum\CustomFieldTypeEnum;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use Illuminate\Database\Seeder;

class FilterSeeder extends Seeder
{
    public function run(): void
    {
        $this->setUpCategoryField();
        $this->setUp();
        $this->setUpTypeOBject();

    }

    private function setUpCategoryField()
    {
        $fields = [
            CategoryFieldTypeEnum::ALL,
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
        $customFields = CustomField::query()->get();

        foreach ($customFields as $customField) {
            CustomFieldTypeObject::query()
                ->create([
                    'custom_field_id' => $customField->id,
                    'type_id' => ObjectTypeEnum::SECONDARY
                ]);
        }
    }

    public function setUp()
    {
        CustomField::create([
            'name' => 'Цена',
            'category_field_id' => CategoryFieldTypeEnum::ALL,
            'value' => ['value' => ['min' => 50000, 'max' => 10000000]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Год постройки',
            'category_field_id' => CategoryFieldTypeEnum::ALL,
            'value' => ['value' => ['min' => 1900, 'max' => 2024]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Общая площадь',
            'category_field_id' => CategoryFieldTypeEnum::ALL,
            'value' => ['value' => ['min' => 10, 'max' => 1000]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Этажность',
            'category_field_id' => CategoryFieldTypeEnum::ALL,
            'value' => ['value' => ['min' => 1, 'max' => 50]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Тип отопления',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Газовое", "Электрическое", "Твердотопливное", "Печное", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Тип водоснабжения',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Колодец", "Скважина", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Электричество',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["Центральное", "Автономное"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Канализация',
            'category_field_id' => CategoryFieldTypeEnum::ALL,
            'value' => ['value' => ["Центральная", "Септик"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Газ',
            'category_field_id' => CategoryFieldTypeEnum::ALL,
            'value' => ['value' => ["Магистральный", "Баллонный"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        // Квартира (Flat)
        CustomField::create([
            'name' => 'Тип недвижимости',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Квартира", "Комната"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);

        CustomField::create([
            'name' => 'Стоимость',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 0.4, 'max' => 174.4]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Комнатность',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Студия", "1", "2", "3", "4+"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Общая площадь',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Этаж',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Срок сдачи',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["ЖК сдан", "1 кв 2024 г", "2 кв 2024 г", "3 кв 2024 г", "4 кв 2024 г"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);

        CustomField::create([
            'name' => 'Класс объекта',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Экономкласс", "Комфорткласс", "Комфорт-плюс", "Бизнес-класс", "Премиум-класс"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Площадь участка, сот',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Период аренды',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Посуточно", "На долгий срок"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Со скидкой/Без/Новинка/Trade-In',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Со скидкой", "Без", "Новинка", "Trade-In"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);

        CustomField::create([
            'name' => 'Тип планировки',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["1 ком", "2 ком", "3 ком", "4 ком", "5 ком+"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Тип отделки',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Черновая", "Предчистовая", "Чистовая", "Под ключ"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Площадь кухни',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Площадь холла',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Площадь ванной комнаты',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ['min' => 11, 'max' => 127]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Балкон',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Есть балкон", "Без балкона"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Вид из окон',
            'category_field_id' => CategoryFieldTypeEnum::FLAT,
            'value' => ['value' => ["Вид во двор", "Вид на реку", "Вид на школу", "Вид на город", "Вид на парк"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);
        // Участок (Plot)
        CustomField::create([
            'name' => 'Межевание',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Выбрать"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Ограждение',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Отсутствует", "Дерево", "Сетка рабица", "Профнастил", "Кирпич"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Дорога',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Асфальт", "Грунт", "Щебень", "Асфальтовая срезка"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);


        CustomField::create([
            'name' => 'Категория земли',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Земли населенных пунктов", "Земли промышленности", "Земли сельскохозяйственного назначения"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Назначение',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Для индивидуального жилищного строительства (ИЖС)", "Для ведения личного подсобного хозяйства (ЛПХ)", "Для садоводства и огородничества", "Другое"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Тип канализации',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Центральная", "Септик"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Тип электричества',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Центральное", "Автономное"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Тип отопления',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Газовое", "Электрическое", "Твердотопливное", "Печное", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Тип водоснабжения',
            'category_field_id' => CategoryFieldTypeEnum::PLOT,
            'value' => ['value' => ["Колодец", "Скважина", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        // Дом (House)
        CustomField::create([
            'name' => 'Год постройки',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ['min' => 1900, 'max' => 2024]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Площадь дома',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ['min' => 1900, 'max' => 2024]],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Материал стен',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["Кирпич", "Блок", "Дерево", "Газоблок", "Пеноблок"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Тип крыши',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["Металлочерепица", "Керамическая черепица", "Профнастил"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);

        CustomField::create([
            'name' => 'Количество этажей',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['min' => 1, 'max' => 3],
            'field_type' => CustomFieldTypeEnum::RANGE,
        ]);

        CustomField::create([
            'name' => 'Газ',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["Есть", "Нет"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Электричество',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["Центральное", "Автономное"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);


        CustomField::create([
            'name' => 'Водоснабжение',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["Колодец", "Скважина", "Центральное"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Канализация',
            'category_field_id' => CategoryFieldTypeEnum::HOUSE,
            'value' => ['value' => ["Централизованная", "Септик"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        // Коммуникации (Communication)
        CustomField::create([
            'name' => 'Тип подключения к интернету',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["Оптоволокно", "ADSL", "4G/5G"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);

        CustomField::create([
            'name' => 'Телевидение',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["Кабельное", "Спутниковое"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);

        CustomField::create([
            'name' => 'Телефон',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["Есть", "Нет"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Сотовая связь',
            'category_field_id' => CategoryFieldTypeEnum::COMMUNICATION,
            'value' => ['value' => ["4G", "5G"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        // Двор (Yard)
        CustomField::create([
            'name' => 'Озеленение',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'value' => ['value' => ["Ландшафтный дизайн", "Газон", "Деревья"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);

        CustomField::create([
            'name' => 'Освещение',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'value' => ['value' => ["Есть", "Нет"]],
            'field_type' => CustomFieldTypeEnum::LIST,
        ]);

        CustomField::create([
            'name' => 'Тип покрытия',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'value' => ['value' => ["Асфальт", "Брусчатка", "Гравий"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);

        CustomField::create([
            'name' => 'Парковка',
            'category_field_id' => CategoryFieldTypeEnum::YARD,
            'value' => ['value' => ["Открытая", "Крытая"]],
            'field_type' => CustomFieldTypeEnum::MULTILIST,
        ]);


    }


}
