<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const NEW = 'Новая';
    public const SCHEDULED = 'Мероприятие назначено';
    public const COMPLETED = 'Мероприятие завершено';
    public const STATUSES = [self::NEW, self::SCHEDULED, self::COMPLETED];
    public const PAYMENTS = ['Наличными', 'Банковской картой'];

    protected $fillable = ['room_id', 'starts_at', 'payment_method'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
