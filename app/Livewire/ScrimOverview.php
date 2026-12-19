<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Scrim;
use App\Support\Scrim\ScrimSummary;
use Illuminate\View\View;
use Livewire\Component;

class ScrimOverview extends Component
{
    public Scrim $scrim;

    public function render(): View
    {
        return view('livewire.scrim-overview', [
            'summary' => new ScrimSummary($this->scrim),
        ]);
    }
}
