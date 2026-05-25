<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Packed = 'packed';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
    case Disputed = 'disputed';

    /**
     * Get the allowed transitions from the current status.
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Accepted, self::Delivered, self::Cancelled],
            self::Accepted => [self::Delivered, self::Cancelled],
            self::Packed => [self::InTransit],
            self::InTransit => [self::Delivered],
            self::Delivered => [self::Disputed],
            self::Cancelled, self::Disputed => [],
        };
    }

    public function canTransitionTo(self $newStatus): bool
    {
        return in_array($newStatus, $this->allowedTransitions());
    }
}
