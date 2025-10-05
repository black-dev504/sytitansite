<x-layouts.listing :title="'Puppies'" :image="'/assets/images/puppiesbanner.svg'">
    @foreach ($puppies as $puppy)
        <x-dog-card :dog="$puppy"/>
    @endforeach

</x-layouts.listing>
