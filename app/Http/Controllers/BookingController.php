<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Caregiver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $elder = $request->user()->elder()->first();
        if (! $elder) {
            return redirect()->route('elder')->with('error', 'Buat profil lansia terlebih dahulu untuk mengajukan booking.');
        }

        $query = Caregiver::query();
        if ($request->filled('q')) {
            $term = $request->string('q')->trim()->toString();
            $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('service_area', 'like', "%{$term}%"));
        }
        if ($request->filled('service')) {
            $query->where('service_type', $request->string('service')->toString());
        }
        $caregivers = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('caregivers', [
            'elder' => $elder,
            'caregivers' => $caregivers,
            'allCaregivers' => Caregiver::orderBy('name')->get(),
        ]);
    }

    public function show(Caregiver $caregiver): View
    {
        return view('caregiver-detail', compact('caregiver'));
    }

    public function history(Request $request): View|RedirectResponse
    {
        $elder = $request->user()->elder()->first();
        if (! $elder) {
            return redirect()->route('elder')->with('error', 'Buat profil lansia terlebih dahulu.');
        }

        $bookings = $elder->bookings()->where('user_id', $request->user()->id)->with('caregiver')->orderByDesc('booking_date')->orderByDesc('id')->get();
        return view('booking-history', compact('bookings'));
    }

    public function create(Caregiver $caregiver, Request $request): View|RedirectResponse
    {
        if (! $request->user()->elder()->exists()) {
            return redirect()->route('elder')->with('error', 'Buat profil lansia terlebih dahulu untuk mengajukan booking.');
        }

        return view('booking-create', compact('caregiver'));
    }

    public function store(Request $request): RedirectResponse
    {
        $elder = $request->user()->elder()->first();
        if (! $elder) {
            return redirect()->route('elder')->with('error', 'Buat profil lansia terlebih dahulu untuk mengajukan booking.');
        }

        $data = $request->validate([
            'caregiver_id' => ['required', 'integer', 'exists:caregivers,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);
        $start = Carbon::parse($data['booking_date'].' '.$data['start_time']);
        if ($start->lte(now())) {
            throw ValidationException::withMessages(['start_time' => 'Jam mulai harus berada di masa depan.']);
        }

        $elder->bookings()->create([
            'user_id' => $request->user()->id,
            'caregiver_id' => $data['caregiver_id'],
            'booking_date' => $data['booking_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'status' => 'submitted',
        ]);

        return redirect()->route('caregivers.show', $data['caregiver_id'])->with('success', 'Permintaan booking berhasil dicatat. Ketersediaan pendamping belum dikonfirmasi.');
    }

    public function cancel(Request $request, int $booking): RedirectResponse
    {
        $record = $this->ownedBooking($request, $booking);
        if ($record->status !== 'submitted') {
            return back()->with('error', 'Hanya booking yang diajukan yang dapat dibatalkan.');
        }
        $record->update(['status' => 'cancelled']);
        return back()->with('success', 'Permintaan booking dibatalkan.');
    }

    public function complete(Request $request, int $booking): RedirectResponse
    {
        $record = $this->ownedBooking($request, $booking);
        if ($record->status !== 'submitted') {
            return back()->with('error', 'Booking ini tidak dapat diselesaikan.');
        }
        $end = Carbon::parse($record->booking_date->toDateString().' '.substr($record->end_time, 0, 8));
        if ($end->gt(now())) {
            return back()->with('error', 'Booking hanya dapat diselesaikan setelah waktu booking berakhir.');
        }
        $record->update(['status' => 'completed']);
        return back()->with('success', 'Booking ditandai selesai.');
    }

    private function ownedBooking(Request $request, int $id): Booking
    {
        return $request->user()->elder()->firstOrFail()->bookings()->where('user_id', $request->user()->id)->findOrFail($id);
    }
}
