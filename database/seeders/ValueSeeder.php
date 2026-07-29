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
    public function statrun():void{
        Status::insert([
            ['name'=>'active'],
            ['name'=>'ongoing'],
            ['name'=>'resolved'],
            ['name'=>'archived'],
            ['name'=>'cancelled'],
            ['name'=>'invalid']
        ]);
    }
    public function categoryrun(): void{
        Category::insert([
            ['name'=>'technical'],
            ['name'=>'hardware'],
            ['name'=>'software'],
            ['name'=>'network'],
            ['name'=>'money'],
            ['name'=>'misc'],
        ]);
    }

    public function run(): void
    {
        $this->statrun();
        $this->categoryrun();
    }
}
