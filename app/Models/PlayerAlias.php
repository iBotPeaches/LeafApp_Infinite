<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A gamertag a player used to have. Only consulted when no live player owns the gamertag.
 *
 * @property int $id
 * @property int $player_id
 * @property string $gamertag
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Player $player
 */
class PlayerAlias extends Model
{
    public $guarded = [
        'id',
    ];

    /**
     * @return BelongsTo<Player, $this>
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
