<div class="table-container">
    <table class="table is-striped is-narrow is-hoverable is-fullwidth">
        <thead>
        <tr>
            <th>Gamertag</th>
            <th><abbr title="Games Played">GP</abbr></th>
            <th style="white-space: nowrap"><abbr title="Wins - Losses">W-L</abbr></th>
            <th><abbr title="Kills">K</abbr></th>
            <th><abbr title="Deaths">D</abbr></th>
            <th><abbr title="Assists">A</abbr></th>
            <th><abbr title="Kills / Deaths">KD</abbr></th>
            <th><abbr title="Kills + (Assists / 3) - Deaths">KDA</abbr></th>
            <th><abbr title="Shots Hit / Shots Taken">Accuracy</abbr></th>
            <th><abbr title="Damage Dealt">Dmg. Dealt</abbr></th>
            <th class="max-md:hidden"><abbr title="Damage Taken">Dmg. Taken</abbr></th>
            <th class="max-md:hidden">Medals</th>
            <th class="max-md:hidden"><abbr title="Ordered by Points">Avg Score</abbr></th>
            <th>Avg Rank</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($gamePlayers as $gamePlayer)
            <tr>
                <td>
                    <article class="media">
                        <figure class="media-left max-md:hidden">
                            <p class="image size-8">
                                @include('partials.game.team_emblem_url')
                            </p>
                        </figure>
                        <div class="media-content">
                            <div class="content" style="white-space: nowrap">
                                @include('partials.links.player', ['player' => $gamePlayer->player])
                            </div>
                        </div>
                    </article>
                </td>
                <td>{{ $gamePlayer->gameCount }}</td>
                <td style="white-space: nowrap">{{ $gamePlayer->winCount }}-{{ $gamePlayer->gameCount - $gamePlayer->winCount }}</td>
                <td>{{ $gamePlayer->kills }}</td>
                <td>{{ $gamePlayer->deaths }}</td>
                <td>{{ $gamePlayer->assists }}</td>
                <td class="{{ $gamePlayer->getKdColor() }}">
                    {{ $gamePlayer->kd }}
                </td>
                <td class="{{ $gamePlayer->getKdaColor() }}">
                    {{ $gamePlayer->kda }}
                </td>
                <td class="bg-{{ $gamePlayer->accuracy_color }}-light">
                    {{ number_format($gamePlayer->accuracy, 2) }}%
                </td>
                <td>
                    {{ number_format($gamePlayer->damage_dealt, 0) }}
                </td>
                <td class="max-md:hidden">
                    {{ number_format($gamePlayer->damage_taken, 0) }}
                </td>
                <td class="max-md:hidden">{{ number_format($gamePlayer->medal_count) }}</td>
                <td class="max-md:hidden">{{ $gamePlayer->formatted_score }}</td>
                <td>
                    {{ number_format($gamePlayer->rank, 1) }}
                    @if (!$gamePlayer->was_at_end)
                        <span class="tag is-danger">
                            <abbr title="Did Not Finish (Quit/Crashed)">DNF</abbr>
                        </span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
