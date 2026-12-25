<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    protected $table = 'notifications';

    protected $fillable = ['user_id', 'type', 'message', 'link', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Raccourci pour créer une notification. */
    public static function send(int $userId, string $type, string $message, ?string $link = null): self
    {
        return self::create(['user_id' => $userId, 'type' => $type, 'message' => $message, 'link' => $link]);
    }

    public function icon(): string
    {
        return ['request' => 'bi-arrow-left-right', 'accepted' => 'bi-check-circle', 'declined' => 'bi-x-circle', 'message' => 'bi-chat-dots'][$this->type] ?? 'bi-bell';
    }
}
