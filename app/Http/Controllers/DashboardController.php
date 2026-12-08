<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $elder = $user->elder()->first();
        $today = today();

        $medications = $elder
            ? $elder->medications()->orderBy('time')->get()->map(fn ($medication) => [
                'id' => $medication->id,
                'name' => $medication->name,
                'dosage' => $medication->dosage,
                'period' => $medication->period,
                'time' => Carbon::parse($medication->time)->format('H:i'),
                'taken' => $medication->last_taken_date?->toDateString() === $today->toDateString(),
            ])
            : collect();

        $totalMedications = $medications->count();
        $takenMedications = $medications->where('taken', true)->count();
        $completionPercentage = $totalMedications > 0
            ? (int) round($takenMedications / $totalMedications * 100)
            : 0;

        $nextControl = $elder
            ? $elder->controls()
                ->whereDate('control_date', '>=', $today)
                ->where('is_done', false)
                ->orderBy('control_date')
                ->first()
            : null;

        $bookingCounts = $user->bookings()->where('elder_id', $elder?->id ?? 0)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('dashboard', [
            'user' => $user,
            'elder' => $elder,
            'medications' => $medications,
            'totalMedications' => $totalMedications,
            'takenMedications' => $takenMedications,
            'completionPercentage' => $completionPercentage,
            'nextControl' => $nextControl,
            'bookingCounts' => [
                'submitted' => (int) ($bookingCounts['submitted'] ?? 0),
                'completed' => (int) ($bookingCounts['completed'] ?? 0),
                'cancelled' => (int) ($bookingCounts['cancelled'] ?? 0),
            ],
        ]);
    }
}
