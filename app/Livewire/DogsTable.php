<?php

namespace App\Livewire;

use App\Enums\DogStatus;
use App\Enums\SaleStatus;
use App\Models\Dog;
use App\Models\Registry;
use App\Models\Tag;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class DogsTable extends Component
{
    use WithPagination,  WithFileUploads;


    public $search;
    public $sortValue;

    public $dog = [
        'serial_no' => '',
        'name' => '',
        'age' => '',
        'gender' => '',
        'display_image' => '',
        'additional_images' => [],
        'status' => 1,
        'sale_status' => 0,
        'height' => '',
        'head_size' => '',
        'color' => '',
        'class' => '',
        'description' => '',
        'pedigree' => '',
    ];
    public $additionalImageOne;
    public $additionalImageTwo;

    public $dogTags = [];
    public $displayImagePreview;
    public $additionalImageOnePreview;
    public $additionalImageTwoPreview;
    public $dogRegistries = [];

    public function updatedDogDisplayImage()
    {
        if ($this->dog['display_image']) {
            $this->displayImagePreview = $this->dog['display_image']->temporaryUrl();
        }
    }

    public function updatedAdditionalImageOne()
    {
        if ($this->additionalImageOne)
        {
           $this->additionalImageOnePreview = $this->additionalImageOne->temporaryUrl();
        }
    }

    public function updatedAdditionalImageTwo()
    {
        if ($this->additionalImageTwo)
        {
            $this->additionalImageTwoPreview = $this->additionalImageTwo->temporaryUrl();
        }

    }

    public function removeImage($model, $preview)
    {
        data_set($this, $model, null);
        $this->{$preview} = null;
    }

    public function saveDog()
    {
        $this->validate([
            'dog.serial_no' => 'required|unique:dogs,serial_no',
            'dog.name' => 'required|string',
            'dog.age' => 'required|string',
            'dog.gender' => 'required',
            'dog.display_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'dog.height' => 'required|string',
            'dog.status' => 'required|integer|in:0,1,2',
            'dog.sale_status' => 'required|integer|in:0,1',
            'dog.head_size' => 'required|string',
            'dog.color' => 'required|string',
            'dog.class' => 'required|string',
            'dog.description' => 'nullable|string',
            'dog.pedigree' => 'required|string',
            'dogRegistries' => 'required|exists:registries,id',
            'dogTags' => 'required|exists:tags,id',
            'additionalImageOne' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'additionalImageTwo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {


            $display_image = $this->dog['display_image'];
            $this->dog['display_image'] = cloudinary_upload($display_image, $this->dog['serial_no'], folder_name: config('app.cloudinary_display_image_folder'), display: true, );


            if ($this->additionalImageOne){
               $this->dog['additional_images'][] = cloudinary_upload($this->additionalImageOne, $this->dog['serial_no'], pid: '_additional_image_two',  folder_name: config('app.cloudinary_additional_images_folder'));

            }
            if ($this->additionalImageTwo){
                $this->dog['additional_images'][] = cloudinary_upload($this->additionalImageTwo, $this->dog['serial_no'], pid: '_additional_image_two',  folder_name: config('app.cloudinary_additional_images_folder'));
            }
        } catch (\Exception $e) {

            $this->dispatch( 'show-toast',
                type: 'error',
                message: $e->getMessage(),
            );
            return;
        }


            $dog = Dog::create($this->dog);
            $dog->tags()->sync($this->dogTags);
            $dog->registries()->sync($this->dogRegistries);

             $this->dispatch( 'show-toast',
                 type: 'success',
                 message: 'Dog added successfully',
             );

             $this->dispatch('updateStats');
             $this->reset('dog', 'additionalImageOne', 'additionalImageTwo', 'dogTags', 'displayImagePreview', 'additionalImageOnePreview', 'additionalImageTwoPreview');
             $this->js('$flux.modal("add-dog").close()');


    }

    public function render()
    {
        $query = match ($this->sortValue) {
            'Newest' => Dog::latest(),
            'Oldest' => Dog::oldest(),
            'Name' => Dog::orderBy('name'),
            default => Dog::query()
        };

        if ($this->search) {
            $query = Dog::where('name', 'like', '%' . $this->search . '%')->orWhere('class', 'like', '%' . $this->search . '%')
                        ->orWhere('color', 'like', '%'.$this->search . '%');
        }
        return view('livewire.dogs-table', [
            'dogs' => $query->paginate(10),
            'tags' => Tag::all(),
            'registries' => Registry::all()

        ]);
    }
}
