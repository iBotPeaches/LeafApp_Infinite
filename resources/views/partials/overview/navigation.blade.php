<?php
/** @var App\Models\Overview $overview */
/** @var string $tab */
?>
<div class="tabs tabs-boxed">
    <ul>
        <li class="<?= $tab === App\Enums\OverviewTab::OVERVIEW ? 'is-active' : null; ?>">
            <a href="<?= route('overview', [$overview, App\Enums\OverviewTab::OVERVIEW]); ?>">
                <span class="inline-flex size-6 items-center justify-center"><i class="fa fa-earth"></i></span>
                <span>Overview</span>
            </a>
        </li>
        <li class="<?= $tab === App\Enums\OverviewTab::MATCHES ? 'is-active' : null; ?>">
            <a href="<?= route('overview', [$overview, App\Enums\OverviewTab::MATCHES]); ?>">
                <span class="inline-flex size-6 items-center justify-center"><i class="fa fa-history"></i></span>
                <span>Matches</span>
            </a>
        </li>
    </ul>
</div>
