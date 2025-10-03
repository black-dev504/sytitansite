    <x-layouts.listing :title="'Studs'" :image="'/assets/images/studsbanner.svg'">
                @foreach ($studs as $stud)
                   <x-dog-card
                       :name="$stud->name"
                       :age="$stud->age"
                       :image="$stud->images[0]"
                @endforeach
    </x-layouts.listing>
