<x-layout>
    <style>
        /* Conteneur principal de la grille */
        .calendar-grid {
            display: grid;
            grid-template-columns: 200px repeat({{ $daysInMonth }}, 35px);
            grid-auto-rows: 60px;
            background-color: white;
        }

        /* Colonne fixe des noms de gîtes */
        .sticky-column {
            position: sticky;
            left: 0;
            background: white;
            z-index: 20;
            border-right: 2px solid #e5e7eb;
            padding-left: 1rem;
            display: flex;
            align-items: center;
            font-weight: 600;
            font-size: 0.875rem;
            color: #374151;
        }

        /* Style des cellules de jours */
        .day-header {
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 500;
            color: #6b7280;
            background-color: #f9fafb;
        }

        /* Quadrillage de fond */
        .grid-cell {
            border-bottom: 1px solid #f3f4f6;
            border-right: 1px solid #f3f4f6;
        }

        /* Alternance de couleur pour les lignes (Zebra) */
        .row-even { background-color: #ffffff; }
        .row-odd { background-color: #fafafa; }

        /* Style des réservations */
        .booking-card {
            margin: 8px 2px;
            height: 40px;
            border-radius: 6px;
            background-color: #ef4444; /* Rouge principal */
            color: white;
            padding: 4px 8px;
            font-size: 0.7rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            z-index: 10;
            cursor: pointer; /* Curseur main */
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
            overflow: hidden;
            white-space: nowrap;
        }

        /* Effet au survol */
        .booking-card:hover {
            filter: brightness(0.9);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.15);
            z-index: 15;
        }
    </style>

    {{-- Navigation --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('dashboard', ['month' => $now->copy()->subMonth()->month, 'year' => $now->copy()->subMonth()->year]) }}" 
           class="px-4 py-2 bg-white border border-gray-300 rounded shadow-sm text-sm hover:bg-gray-50 transition">
            Précédent
        </a>
        <h2 class="text-xl font-bold text-gray-800 uppercase">{{ $now->translatedFormat('F Y') }}</h2>
        <a href="{{ route('dashboard', ['month' => $now->copy()->addMonth()->month, 'year' => $now->copy()->addMonth()->year]) }}" 
           class="px-4 py-2 bg-white border border-gray-300 rounded shadow-sm text-sm hover:bg-gray-50 transition">
            Suivant
        </a>
    </div>

    {{-- Table de réservation --}}
    <div class="overflow-x-auto border border-gray-200 rounded-lg shadow">
        <div class="calendar-grid">
            
            {{-- En-tête : Titre Gîtes --}}
            <div class="day-header sticky-column font-bold text-gray-700">Gîtes</div>

            {{-- En-tête : Numéros des Jours --}}
            @for($day = 1; $day <= $daysInMonth; $day++)
                <div class="day-header">{{ $day }}</div>
            @endfor

            @foreach($properties as $index => $property)
                @php $rowClass = $index % 2 == 0 ? 'row-even' : 'row-odd'; @endphp

                {{-- Nom du gîte --}}
                <div class="sticky-column {{ $rowClass }}" style="grid-column: 1; grid-row: {{ $index + 2 }};">
                    {{ $property->name }}
                </div>

                {{-- Quadrillage --}}
                @for($day = 1; $day <= $daysInMonth; $day++)
                    <div class="grid-cell {{ $rowClass }}" style="grid-column: {{ $day + 1 }}; grid-row: {{ $index + 2 }};"></div>
                @endfor

                {{-- Réservations --}}
                @foreach($property->bookings as $booking)
                    @php
                        $start = \Carbon\Carbon::parse($booking->start_date)->startOfDay();
                        $end = \Carbon\Carbon::parse($booking->end_date)->startOfDay();
                        $monthStart = $now->copy()->startOfMonth()->startOfDay();
                        $monthEnd = $now->copy()->endOfMonth()->startOfDay();

                        $visualStart = $start->lt($monthStart) ? $monthStart : $start;
                        $visualEnd = $end->gt($monthEnd) ? $monthEnd : $end;

                        $startCol = $visualStart->day + 1;
                        $span = $visualStart->diffInDays($visualEnd) + 1;

                        if (($startCol + $span) > ($daysInMonth + 2)) {
                            $span = ($daysInMonth + 2) - $startCol;
                        }
                    @endphp

                    <div @click.stop="$dispatch('open-booking-modal', { 
                            summary: '{{ addslashes($booking->summary) }}', 
                            start_date: '{{ $booking->start_date }}', 
                            end_date: '{{ $booking->end_date }}' 
                        })" 
                        class="booking-card"
                        style="grid-column: {{ $startCol }} / span {{ $span }}; grid-row: {{ $index + 2 }};">
                        <span class="truncate">{{ $booking->summary }}</span>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

    <livewire:booking-modal />
</x-layout>