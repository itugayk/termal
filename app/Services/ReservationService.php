<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\WellnessPackage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ReservationService
{
    /**
     * Room types that have at least one room free for the whole range.
     *
     * @return Collection<int, RoomType>
     */
    public function availableRoomTypes(string $checkIn, string $checkOut, int $guests = 1, ?int $ignoreReservationId = null): Collection
    {
        return RoomType::query()
            ->where('is_active', true)
            ->where('capacity', '>=', $guests)
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (RoomType $room) => $this->remainingRooms($room, $checkIn, $checkOut, $ignoreReservationId) > 0)
            ->values();
    }

    /**
     * How many physical rooms of this type are still bookable for the range.
     */
    public function remainingRooms(RoomType $room, string $checkIn, string $checkOut, ?int $ignoreReservationId = null): int
    {
        $overlapping = Reservation::query()
            ->where('room_type_id', $room->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->when($ignoreReservationId, fn ($q) => $q->where('id', '!=', $ignoreReservationId))
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->count();

        return max(0, $room->quantity - $overlapping);
    }

    public function isRoomAvailable(RoomType $room, string $checkIn, string $checkOut, ?int $ignoreReservationId = null): bool
    {
        return $this->remainingRooms($room, $checkIn, $checkOut, $ignoreReservationId) > 0;
    }

    public function nights(string $checkIn, string $checkOut): int
    {
        $in = Carbon::parse($checkIn)->startOfDay();
        $out = Carbon::parse($checkOut)->startOfDay();

        return max(1, $in->diffInDays($out));
    }

    /**
     * @return array{nights:int, room_total:int, package_total:int, total:int}
     */
    public function quote(RoomType $room, string $checkIn, string $checkOut, ?WellnessPackage $package = null): array
    {
        $nights = $this->nights($checkIn, $checkOut);
        $roomTotal = $room->base_price * $nights;
        $packageTotal = $package?->price ?? 0;

        return [
            'nights' => $nights,
            'room_total' => $roomTotal,
            'package_total' => $packageTotal,
            'total' => $roomTotal + $packageTotal,
        ];
    }
}
