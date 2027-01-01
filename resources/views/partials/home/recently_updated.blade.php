<?php
/** @var App\Models\Player[] $lastUpdated */
?>
<section class="rounded bg-surface shadow-card">
    <header class="flex shadow-header">
        <p class="flex grow items-center px-4 py-3 font-bold text-strong">
            Recently Updated
        </p>
    </header>
    <div class="p-6">
        <table class="table">
            <thead>
            <tr>
                <th>Gamertag</th>
                <th>Tag</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($lastUpdated as $player)
                <tr>
                    <td>
                        <article class="flex items-start gap-4">
                            <figure class="shrink-0">
                                @if ($player->is_cheater)
                                    <span class="tag is-danger">Banned</span>
                                @elseif ($player->is_donator)
                                    <span class="tag is-success">Donator</span>
                                @elseif ($player->is_botfarmer)
                                    <span class="tag is-info">Farmer</span>
                                @else
                                    <p class="size-8">
                                        <img src="{{ $player->emblem_url }}" alt="{{ $player->gamertag }} Emblem"/>
                                    </p>
                                @endif
                            </figure>
                            <div class="flex-auto">
                                <div>
                                    @include('partials.links.player', ['player' => $player])
                                </div>
                            </div>
                        </article>
                    </td>
                    <td>{{ $player->service_tag }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
