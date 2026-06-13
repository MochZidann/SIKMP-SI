<?php

namespace App\Models\Traits;

use Carbon\Carbon;

trait HasEpochCreatedAt
{
  /**
   * Provide a Carbon instance for the epoch ms `createdAtEpochMs` field.
   * Timezone is forced to Asia/Jakarta (UTC+7) for consistent rendering.
   */
  public function getCreatedAtAttribute()
  {
    $ms = $this->createdAtEpochMs ?? null;

    if (empty($ms)) {
      return null;
    }

    return Carbon::createFromTimestampMs($ms)->timezone('Asia/Jakarta');
  }
}
