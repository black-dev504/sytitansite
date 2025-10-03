<x-layouts.listing :title="'Puppies'" :image="'/assets/images/puppiesbanner.svg'">
    @foreach ($puppies as $puppies)
        <x-dog-card
            :name="$puppies->name"
            :age="$puppies->age"
            :image="$puppies->images[0]"
    @endforeach

</x-layouts.listing>
