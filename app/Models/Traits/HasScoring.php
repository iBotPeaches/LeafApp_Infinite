<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Enums\Outcome;

use function number_format;

/**
 * @property-read string $formatted_score
 */
trait HasScoring
{
    public function getFormattedScoreAttribute(): string
    {
        return number_format((int) $this->score);
    }

    public function getVictoryColor(): string
    {
        if ($this->outcome->is(Outcome::WIN())) {
            return 'bg-success/15';
        }

        if ($this->outcome->is(Outcome::LOSS())) {
            return 'bg-warning/15';
        }

        if ($this->outcome->is(Outcome::LEFT())) {
            return 'bg-danger/15';
        }

        return '';
    }
}
