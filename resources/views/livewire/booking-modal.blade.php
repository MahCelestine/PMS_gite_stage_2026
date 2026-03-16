<div x-data="{ show: false }" 
     @open-booking-modal.window="show = true; $wire.openModal($event.detail)" 
     x-show="show">

    <div x-show="show" @click="show = false" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%;"></div>

    <div x-show="show" style="position: fixed; top: 0; right: 0; width: 300px; height: 100%; background: white;">
        
        <div>
            @if (isset($booking) && $booking)
                <h2>{{ $booking['summary'] }}</h2>
                <p>Début : {{ $booking['start_date'] }}</p>
                <p>Fin : {{ $booking['end_date'] }}</p>
            @else
                <p>Chargement...</p>
            @endif

            <button @click="show = false">Fermer</button>
        </div>
    </div>
</div>