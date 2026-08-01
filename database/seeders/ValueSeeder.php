<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Status;
use App\Models\Category;

class ValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function statrun(): void
    {
        Status::insert([
            ['name' => 'active',    'label' => 'Actif',    'color' => 'green'],
            ['name' => 'ongoing',   'label' => 'En Cours',  'color' => 'blue'],
            ['name' => 'resolved',  'label' => 'Résolue',   'color' => 'teal'],
            ['name' => 'archived',  'label' => 'Archivée',  'color' => 'gray'],
            ['name' => 'cancelled', 'label' => 'Annulée',   'color' => 'red'],
            ['name' => 'invalid',   'label' => 'Invalid',   'color' => 'orange'],
        ]);
    }

    public function categoryrun(): void
    {
        Category::insert([
            ['name' => 'technical', 'label' => 'Technique',              'color' => 'pink'],
            ['name' => 'hardware',  'label' => 'Equipement',             'color' => 'slate'],
            ['name' => 'software',  'label' => 'Logiciel',               'color' => 'purple'],
            ['name' => 'network',   'label' => 'Réseau / Connectivité',  'color' => 'cyan'],
            ['name' => 'money',     'label' => 'Monétaire',              'color' => 'yellow'],
            ['name' => 'misc',      'label' => 'Autre',                  'color' => 'pink'],
        ]);
    }

    public function run(): void
    {
        $this->statrun();
        $this->categoryrun();
    }
}