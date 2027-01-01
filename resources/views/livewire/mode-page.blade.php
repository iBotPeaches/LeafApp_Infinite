<div>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 not-last:mb-6">
        <div>
            <article class="panel is-primary">
                <p class="panel-heading">
                    Best Game/Map Type
                </p>
                <div class="panel-block">
                    <div class="overflow-x-auto not-last:mb-6">
                        @include('partials.player.mode-table', ['mode' => $best, 'title' => 'Won'])
                    </div>
                </div>
            </article>
        </div>
        <div>
            <article class="panel is-danger">
                <p class="panel-heading">
                    Worst Game/Map Type
                </p>
                <div class="panel-block">
                    <div class="overflow-x-auto not-last:mb-6">
                        @include('partials.player.mode-table', ['mode' => $worse, 'title' => 'Lost'])
                    </div>
                </div>
            </article>
        </div>
    </div>
    <div class="notification mt-2">
        Tracking Ranked with requiring a minimum of 5 matches for a map/mode to be included.
    </div>
</div>
