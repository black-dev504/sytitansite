<?php

namespace App\Livewire;

use App\Models\Dog;
use App\Models\Registry;
use App\Models\Tag;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[layout('components.layouts.admin.app')]
class ManageDog extends Component
{
    use WithFileUploads;
    public Dog $dog;

    public $display_image;
    public $originalValues;
    public $displayImagePreview;
    public $additionalImageOne;
    public $additionalImageTwo;
    public $additionalImageOnePreview;
    public $additionalImageTwoPreview;

    public $editing = false;
    public $edit;
    public $imageEditValues;

    public $dogTags;
    public $dogRegistries;

    public function startEditing()
    {
        $this->editing = true;
        $this->edit = $this->originalValues;
        $this->dogTags = $this->dog->tags->pluck('id')->toArray();
        $this->dogRegistries = $this->dog->registries->pluck('id')->toArray();
    }

    public function cancel()
    {
        $this->editing = false;
        $this->edit = $this->originalValues;
    }

    public function updatedDisplayImage()
    {
        if ($this->dog->display_image) {
            $this->displayImagePreview = $this->display_image->temporaryUrl();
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

    public function editImages()
    {
        $this->editing = true;
        $this->display_image = $this->dog->getRawOriginal('display_image');
        if ($this->dog->additional_images)
        {
            $additionalImages = json_decode($this->dog->getRawOriginal('additional_images'), true);
            $this->additionalImageOne = $additionalImages[0];
            $this->additionalImageTwo = $additionalImages[1] ?: null;
        }

        $originalImageValues = [
            'display_image' => $this->display_image,
            'additional_images' => [
                $this->additionalImageOne,
                $this->additionalImageTwo
                ]
        ];

        $this->imageEditValues = $originalImageValues;
    }

    public function updateInfo()
    {
        $validated = $this->validate([
            'edit.serial_no' => [
                'required',
                Rule::unique('dogs', 'serial_no')->ignore($this->dog->id),
            ],
            'edit.name' => 'required|string',
            'edit.age' => 'required|integer',
            'edit.gender' => 'required',
            'edit.height' => 'required|string',
            'edit.head_size' => 'required|string',
            'edit.color' => 'required|string',
            'edit.class' => 'required|string',
            'edit.pedigree' => 'required|string',
            'dogTags' => 'required|min:1',
            'edit.sale_status' => 'nullable',
            'edit.status' => 'nullable|boolean',
            'dogRegistries' => 'required|min:1',
            'edit.description' => 'nullable|string|max:1000',
        ]);

        $this->dog->update($validated['edit']);
        $this->dog->tags()->sync($this->dogTags);
        $this->dog->registries()->sync($this->dogRegistries);
        $this->dog = $this->dog->fresh();
        $this->originalValues = $this->dog->toArray();
        $this->editing = false;
        $this->dogTags = $this->dog->tags->pluck('id')->toArray();
        $this->dogRegistries = $this->dog->registries->pluck('id')->toArray();

        $this->dispatch(
            'show-toast',
            type: 'success',
            message: 'Dog updated successfully.',
        );
    }

    public function removeImage($model, $preview)
    {
        data_set($this, $model, null);
        $this->{$preview} = null;
    }

    public function updateDogStatus($status)
    {
        $this->dog->update(['status' => $status]);
        $this->dog = $this->dog->fresh();

        $this->dispatch('show-toast', [
            'message' => 'Dog status updated successfully!',
            'type' => 'success',
        ]);
    }

    public function updateImages()
    {
        $validated = $this->validate([
            'display_image'=> $this->display_image instanceof TemporaryUploadedFile
                ?'required|mimes:jpeg,png,jpg,gif,svg|max:2048'
                : 'required|string',
            'additionalImageOne' => $this->additionalImageOne instanceof TemporaryUploadedFile
                ?'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
                : 'nullable|string',
            'additionalImageTwo' => $this->additionalImageTwo instanceof TemporaryUploadedFile
                ?'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
                : 'nullable|string'
        ]);

        try {


            if ($this->display_image instanceof TemporaryUploadedFile) {
                $this->imageEditValues['display_image'] = cloudinary_upload($this->display_image, $this->dog['serial_no'], folder_name: config('app.cloudinary_display_image_folder'), display: true,);
            }

            if ($this->additionalImageOne instanceof TemporaryUploadedFile) {
                $this->imageEditValues['additional_images'][0] = cloudinary_upload($this->additionalImageOne, $this->dog['serial_no'], pid: '_additional_image_one', folder_name: config('app.cloudinary_additional_images_folder'));

            }

            if ($this->additionalImageTwo instanceof TemporaryUploadedFile) {
                $this->imageEditValues['additional_images'][1] = cloudinary_upload($this->additionalImageTwo, $this->dog['serial_no'], pid: '_additional_image_two', folder_name: config('app.cloudinary_additional_images_folder'));

            }

            $this->dog->update($this->imageEditValues);
            $this->dispatch('show-toast', [
                'message' => 'Dog images updated successfully!',
                'type' => 'success',
            ]);
            $this->dog = $this->dog->fresh();
            $this->editing = false;
            $this->displayImagePreview = $this->dog->display_image;
            if ($this->dog->additional_images)
            {
                $this->additionalImageOnePreview = $this->dog->additional_images[0];
                $this->additionalImageTwoPreview = $this->dog->additional_images[1] ?: null;
            }


        } catch (\Exception $e)
        {
            $this->dispatch('show-toast',
                type: 'error',
                message: $e->getMessage()
            );
        }




    }

    public function mount(Dog $dog)
    {
        $this->dog = $dog;
        $this->originalValues = $dog->toArray();
        $this->displayImagePreview = $dog->display_image;
        if ($dog->additional_images)
        {
            $this->additionalImageOnePreview = $dog->additional_images[0];
            $this->additionalImageTwoPreview = $dog->additional_images[1] ?: null;
        }

    }

    public function render()
    {
        return view('livewire.manage-dog',
            [
                'tags' => Tag::all(),
                'registries' => Registry::all()
            ]
        );
    }
}
