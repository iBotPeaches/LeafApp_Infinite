<?php

declare(strict_types=1);

namespace App\Models\Traits;

trait HasPerformance
{
    public function getExpectedKillsColor(): string
    {
        if (is_null($this->expected_kills)) {
            return '';
        }

        return match (true) {
            $this->kills > $this->expected_kills => 'bg-success-light',
            $this->kills < $this->expected_kills => 'bg-danger-light',
            $this->kills === $this->expected_kills => 'bg-primary-light',
            default => ''
        };
    }

    public function getExpectedDeathsColor(): string
    {
        if (is_null($this->expected_deaths)) {
            return '';
        }

        return match (true) {
            $this->deaths > $this->expected_deaths => 'bg-danger-light',
            $this->deaths < $this->expected_deaths => 'bg-success-light',
            $this->deaths === $this->expected_deaths => 'bg-primary-light',
            default => ''
        };
    }
}
