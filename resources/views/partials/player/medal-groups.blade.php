<div class="divider max-md:hidden">Medals</div>
@foreach ($serviceRecord->hydrated_medals->chunk(5) as $medalGroup)
    <div class="mb-4 grid grid-cols-5 gap-6 max-md:hidden">
        @include('partials.player.medals')
    </div>
@endforeach
