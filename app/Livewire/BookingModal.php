<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Log;

class BookingModal extends Component
{
    public $booking = null;

    #[On('open-booking-modal')]
    public function openModal($data = [])
    {
        $this->booking = $data;
    }

    public function render()
    {
        return view('livewire.booking-modal');
    }
}
;