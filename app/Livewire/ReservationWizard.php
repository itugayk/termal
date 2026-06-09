<?php

namespace App\Livewire;

use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\WellnessPackage;
use App\Services\ReservationService;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ReservationWizard extends Component
{
    public int $step = 1;

    // Step 1 — search
    public ?string $checkIn = null;
    public ?string $checkOut = null;
    public int $guests = 2;

    // Step 2 — selection
    public ?int $selectedRoomId = null;
    public ?int $selectedPackageId = null;

    // Step 3 — guest details
    public string $guestName = '';
    public string $guestEmail = '';
    public string $guestPhone = '';
    public string $notes = '';

    // Step 4 — confirmation
    public ?string $reference = null;

    public function mount(?string $checkIn = null, ?string $checkOut = null, ?int $guests = null, ?int $room = null): void
    {
        $this->checkIn = $checkIn ?: Carbon::tomorrow()->toDateString();
        $this->checkOut = $checkOut ?: Carbon::tomorrow()->addDays(2)->toDateString();
        $this->guests = $guests ?: 2;

        if ($room) {
            $this->selectedRoomId = $room;
        }

        if ($checkIn && $checkOut) {
            $this->search();
        }
    }

    protected function service(): ReservationService
    {
        return app(ReservationService::class);
    }

    public function search(): void
    {
        $this->validate([
            'checkIn' => ['required', 'date', 'after_or_equal:today'],
            'checkOut' => ['required', 'date', 'after:checkIn'],
            'guests' => ['required', 'integer', 'min:1', 'max:10'],
        ], attributes: [
            'checkIn' => 'giriş tarihi',
            'checkOut' => 'çıkış tarihi',
            'guests' => 'kişi sayısı',
        ]);

        // Drop a previously selected room if it is no longer available.
        if ($this->selectedRoomId) {
            $room = RoomType::find($this->selectedRoomId);
            if (! $room || ! $this->service()->isRoomAvailable($room, $this->checkIn, $this->checkOut)) {
                $this->selectedRoomId = null;
            }
        }

        $this->step = 2;
    }

    #[Computed]
    public function availableRooms()
    {
        if (! $this->checkIn || ! $this->checkOut) {
            return collect();
        }

        return $this->service()->availableRoomTypes($this->checkIn, $this->checkOut, $this->guests);
    }

    #[Computed]
    public function packages()
    {
        return WellnessPackage::where('is_active', true)->orderBy('sort_order')->get();
    }

    #[Computed]
    public function nights(): int
    {
        if (! $this->checkIn || ! $this->checkOut) {
            return 0;
        }

        return $this->service()->nights($this->checkIn, $this->checkOut);
    }

    #[Computed]
    public function selectedRoom(): ?RoomType
    {
        return $this->selectedRoomId ? RoomType::find($this->selectedRoomId) : null;
    }

    #[Computed]
    public function selectedPackage(): ?WellnessPackage
    {
        return $this->selectedPackageId ? WellnessPackage::find($this->selectedPackageId) : null;
    }

    #[Computed]
    public function quote(): ?array
    {
        $room = $this->selectedRoom();
        if (! $room) {
            return null;
        }

        return $this->service()->quote($room, $this->checkIn, $this->checkOut, $this->selectedPackage());
    }

    public function selectRoom(int $roomId): void
    {
        $this->selectedRoomId = $roomId;
    }

    public function togglePackage(int $packageId): void
    {
        $this->selectedPackageId = $this->selectedPackageId === $packageId ? null : $packageId;
    }

    public function goToGuestDetails(): void
    {
        if (! $this->selectedRoomId) {
            $this->addError('selectedRoomId', 'Lütfen bir oda tipi seçin.');

            return;
        }

        $this->step = 3;
    }

    public function backToSearch(): void
    {
        $this->step = 1;
    }

    public function backToSelection(): void
    {
        $this->step = 2;
    }

    public function confirm(): void
    {
        $this->validate([
            'guestName' => ['required', 'string', 'min:3', 'max:255'],
            'guestEmail' => ['required', 'email', 'max:255'],
            'guestPhone' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'selectedRoomId' => ['required'],
        ], attributes: [
            'guestName' => 'ad soyad',
            'guestEmail' => 'e-posta',
            'guestPhone' => 'telefon',
        ]);

        $room = $this->selectedRoom();

        // Final availability re-check to prevent a double booking race.
        if (! $room || ! $this->service()->isRoomAvailable($room, $this->checkIn, $this->checkOut)) {
            $this->selectedRoomId = null;
            $this->step = 2;
            throw ValidationException::withMessages([
                'selectedRoomId' => 'Üzgünüz, seçtiğiniz oda bu tarihlerde az önce doldu. Lütfen tekrar seçim yapın.',
            ]);
        }

        $package = $this->selectedPackage();
        $quote = $this->service()->quote($room, $this->checkIn, $this->checkOut, $package);

        $reservation = Reservation::create([
            'room_type_id' => $room->id,
            'wellness_package_id' => $package?->id,
            'guest_name' => $this->guestName,
            'guest_email' => $this->guestEmail,
            'guest_phone' => $this->guestPhone ?: null,
            'check_in' => $this->checkIn,
            'check_out' => $this->checkOut,
            'guests' => $this->guests,
            'nights' => $quote['nights'],
            'room_total' => $quote['room_total'],
            'package_total' => $quote['package_total'],
            'total_price' => $quote['total'],
            'status' => 'pending',
            'notes' => $this->notes ?: null,
        ]);

        $this->reference = $reservation->reference;
        $this->step = 4;
    }

    public function reset_(): void
    {
        $this->reset(['selectedRoomId', 'selectedPackageId', 'guestName', 'guestEmail', 'guestPhone', 'notes', 'reference']);
        $this->step = 1;
    }

    public function render()
    {
        return view('livewire.reservation-wizard');
    }
}
