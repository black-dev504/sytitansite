<x-layouts.listing :title="'All'" :image="'/assets/images/studsbanner.svg'">
    @foreach ($dogs as $dog)
        <x-dog-card
            :dog="$dog" />
    @endforeach

</x-layouts.listing>
