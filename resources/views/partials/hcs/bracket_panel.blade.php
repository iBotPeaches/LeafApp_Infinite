<?php
/** @var App\Models\Championship $championship */
/** @var string $bracket */
/** @var int $round */
?>
<article class="panel is-primary">
    <p class="panel-heading">
        Rounds
    </p>
    @foreach ($rounds as $roundNumber => $teams)
        <a class="panel-block"
           href="<?= route('championship', [$championship, $bracket, $roundNumber]); ?>"
        >
            Round {{ $roundNumber }}
            <span class="float-right">
                <span class="tag <?= $round == $roundNumber ? 'is-success' : ''; ?>">{{ $teams }} matchups</span>
            </span>
        </a>
    @endforeach
</article>
@if ($championship->type->isPoolPlay())
    @include('partials.hcs.summary.pool_play')
@endif
