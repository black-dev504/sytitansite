<x-layouts.listing :title="'Bitches'" :image="'/assets/images/studsbanner.svg'">
    @foreach ($bitches as $bitch)
        <x-dog-card
            :name="$bitch->name"
            :age="$bitch->age"
            :image="$bitch->images[0]"
    @endforeach

</x-layouts.listing>
