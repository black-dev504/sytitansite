<?php

namespace Tests\Feature;

use App\Livewire\DogsTable;
use App\Models\User;
use App\Models\Dog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DogFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_dog_record()
    {
        // Arrange — create a user and act as them
        $this->actingAs(User::factory()->create());

        // Act — simulate the Livewire component and call saveDog()
        Livewire::test(DogsTable::class)
            ->set('dog.display_image', 'dogs/display-images/sample1.png')
            ->set('dog.additional_images', [
                'dogs/display-images/sample2.png',
                'dogs/display-images/sample3.png',
            ])
            ->set('dog.height', '4')
            ->set('dog.head_size', '4')
            ->set('dog.name', 'test')
            ->set('dog.gender', 'Male') // must match casing stored in DB
            ->set('dog.pedigree', 'd')
            ->set('dog.color', 'black')
            ->set('dog.class', 'primary')
            ->set('dog.age', 5)
            ->set('dog.serial_no', 'dd')
            ->call('saveDog'); // Important — trigger the save method

        // Assert — check if record exists
        $this->assertDatabaseHas('dogs', [
            'name' => 'test',
            'gender' => 'Male',
        ]);
    }
}
