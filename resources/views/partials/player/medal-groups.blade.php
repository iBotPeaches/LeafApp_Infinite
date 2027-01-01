<div class="divider max-md:hidden">Medals</div>
@foreach ($serviceRecord->hydrated_medals->chunk(5) as $medalGroup)
    <div class="columns mb-4 max-md:hidden">
        @include('partials.player.medals')
    </div>
@endforeach
