<?php
/** @var App\Models\Playlist $playlist */
/** @var string $type */
?>
<div class="tabs tabs-boxed">
    <ul>
        <li class="<?= $type === App\Enums\PlaylistTab::OVERVIEW ? 'is-active' : null; ?>">
            <a href="<?= route('playlist', [$playlist, App\Enums\PlaylistTab::OVERVIEW]); ?>">
                <span class="inline-flex size-6 items-center justify-center"><i class="fa fa-briefcase"></i></span>
                <span>Overview</span>
            </a>
        </li>
        <li class="<?= $type === App\Enums\PlaylistTab::STATS ? 'is-active' : null; ?>">
            <a href="<?= route('playlist', [$playlist, App\Enums\PlaylistTab::STATS]); ?>">
                <span class="inline-flex size-6 items-center justify-center"><i class="fa fa-chart-simple"></i></span>
                <span>Stats</span>
            </a>
        </li>
        <li class="<?= $type === App\Enums\PlaylistTab::HISTORIC ? 'is-active' : null; ?>">
            <a href="<?= route('playlist', [$playlist, App\Enums\PlaylistTab::HISTORIC]); ?>">
                <span class="inline-flex size-6 items-center justify-center"><i class="fa fa-clock-rotate-left"></i></span>
                <span>Historic</span>
            </a>
        </li>
    </ul>
</div>
