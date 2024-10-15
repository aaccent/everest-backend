<?php

namespace App\Modules\Tool\database\seeders;

use App\Modules\Tool\Models\DocumentationProject\DocumentationProject;
use Illuminate\Database\Seeder;

class DocumentationProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DocumentationProject::create([
            'title' => 'Документ 1',
            'size' => '1 MB',
            'format' => 'PDF',
            'file_path' => '/documents/doc1 ZK1.pdf',
            'new_building_id' => 1,
            'is_visible' => true,
        ]);

        DocumentationProject::create([
            'title' => 'Документ 2',
            'size' => '2 MB',
            'format' => 'PDF',
            'file_path' => '/documents/doc2 ZK1.pdf',
            'new_building_id' => 1,
            'is_visible' => true,
        ]);
    }
}
