<x-layouts.listing :title="'Bitches'" :image="'/assets/images/studsbanner.svg'">
    @foreach ($bitches as $bitch)
        <x-dog-card
           :dog="$bitch" />
    @endforeach

</x-layouts.listing>
