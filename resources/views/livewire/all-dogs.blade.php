<x-layouts.listing :title="'All'" :image="'/assets/images/studsbanner.svg'">
    @foreach ($dogs as $dog)
        <x-dog-card
            :name="$dog->name"
            :age="$dog->age"
            :image="$dog->images[0]"
    @endforeach

</x-layouts.listing>
