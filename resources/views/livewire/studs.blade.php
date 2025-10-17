    <x-layouts.listing :title="'Studs'" :image="'/assets/images/studsbanner.svg'">
                @foreach ($studs as $stud)
                   <x-dog-card
                       :dog="$stud" />
                @endforeach
    </x-layouts.listing>
