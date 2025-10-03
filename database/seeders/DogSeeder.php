<?php

namespace Database\Seeders;

use App\Models\Dog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dog::create([
            'name' => 'Buddy',
            'serial_no' => 'GR123456',
            'gender' => 'Male',
            'status' => 1,
            'age' => 3,
            'images' => [],
            'registries' => [
                'AKC',
                'UKC'
            ],
            'description' => 'A friendly and energetic dog.',
            'pedigree' => 'Champion bloodline',
            'height' => '60 cm',
            'head_size' => 'Large',
            'color' => 'Golden',
            'class' => 'Working',
        ]);
    }
}
