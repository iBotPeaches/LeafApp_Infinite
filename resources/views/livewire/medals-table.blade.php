<?php
/** @var App\Models\Medal[] $medals */
?>
<div>
    <div class="overflow-x-auto not-last:mb-6">
        <table class="table table-striped table-narrow">
            <thead>
            <tr>
                <th>Medal</th>
                <th>Type</th>
                <th>Difficulty</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($medals as $medal)
                <tr>
                    <td>
                        <article class="flex gap-4">
                            <figure class="shrink-0">
                                <p class="size-12">
                                    <img src="{{ $medal->image }}" alt="{{ $medal->name }}" />
                                </p>
                            </figure>
                            <div class="flex-auto">
                                <div>
                                    <p>
                                        <a href="{{ route('medalLeaderboard', [$medal]) }}">
                                            <strong style="white-space: nowrap">
                                                {{ $medal->name }}
                                            </strong>
                                        </a>
                                        <br>
                                        {{ $medal->description }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    </td>
                    <td>{{ $medal->type->description }}</td>
                    <td>
                        <span class="tag is-{{ $medal->color }}">
                            {{ $medal->difficulty->description }}
                        </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $medals->links(data: ['scrollTo' => false]) }}
</div>
