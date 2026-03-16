<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Booking;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function dashboard(Request $request)
    {
        // 1. Récupération du mois et de l'année depuis l'URL, ou par défaut le mois courant
        $month = $request->query('month', now()->month);
        $year = $request->query('year', now()->year);

        // Création de l'objet Carbon pour le mois ciblé
        $now = Carbon::create($year, $month, 1);
        $daysInMonth = $now->daysInMonth;

        // 2. Récupération des propriétés avec les réservations pour ce mois précis
        $properties = Property::with([
            'bookings' => function ($query) use ($now) {
                $startOfMonth = $now->copy()->startOfMonth();
                $endOfMonth = $now->copy()->endOfMonth();

                // On veut les réservations qui se terminent APRÈS le début du mois
                // ET qui commencent AVANT la fin du mois
                $query->where('end_date', '>=', $startOfMonth)
                    ->where('start_date', '<=', $endOfMonth);
            }
        ])->get();

        return view('pages.dashboard', compact('properties', 'daysInMonth', 'now'));
    }

    public function getBookingForMonth($month, $year)
    {
        // Ta logique actuelle reste inchangée
        $startOfMonth = Carbon::create($year, $month, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        return Booking::where('start_date', '<=', $endOfMonth)
            ->where('end_date', '>=', $startOfMonth)
            ->get()
            ->map(function ($booking) use ($startOfMonth, $endOfMonth) {
                $effectiveStart = Carbon::parse($booking->start_date)->max($startOfMonth);
                $effectiveEnd = Carbon::parse($booking->end_date)->min($endOfMonth);

                return [
                    'id' => $booking->id,
                    'property_id' => $booking->property_id,
                    'start_day' => $effectiveStart->day,
                    'duration' => $effectiveStart->diffInDays($effectiveEnd) + 1,
                ];
            });
    }
}