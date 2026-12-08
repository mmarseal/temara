<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MedicationController extends Controller
{
    public function index(Request $request): View
    {
        $elder = $request->user()->elder()->first();
        $today = today();
        $medications = $elder?->medications()->orderBy('time')->get()->map(fn ($medication) => [
            'id' => $medication->id,
            'name' => $medication->name,
            'dosage' => $medication->dosage,
            'period' => $medication->period,
            'time' => Carbon::parse($medication->time)->format('H:i'),
            'taken' => $medication->last_taken_date?->toDateString() === $today->toDateString(),
        ]) ?? collect();

        return view('medications', compact('elder', 'medications'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $elder = $request->user()->elder()->first();

        if (! $elder) {
            return redirect()->route('elder')->with('error', 'Buat profil lansia sebelum menambahkan jadwal obat.');
        }

        $elder->medications()->create($validated);

        return redirect()->route('medications.index')->with('success', 'Jadwal obat berhasil ditambahkan.');
    }

    public function edit(Request $request, int $medication): View
    {
        $record = $request->user()->elder()->firstOrFail()->medications()->findOrFail($medication);

        return view('medications-edit', ['medication' => $record]);
    }

    public function update(Request $request, int $medication): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $record = $request->user()->elder()->firstOrFail()->medications()->findOrFail($medication);
        $record->update($validated);

        return redirect()->route('medications.index')->with('success', 'Jadwal obat berhasil diperbarui.');
    }

    public function destroy(Request $request, int $medication): RedirectResponse
    {
        $request->user()->elder()->firstOrFail()->medications()->findOrFail($medication)->delete();

        return redirect()->route('medications.index')->with('success', 'Jadwal obat berhasil dihapus.');
    }

    public function take(Request $request, int $medication): RedirectResponse
    {
        $record = $request->user()->elder()->firstOrFail()->medications()->findOrFail($medication);
        $record->update(['last_taken_date' => today()]);

        return redirect()->route('medications.index')->with('success', 'Jadwal obat ditandai sudah diminum hari ini.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'dosage' => ['required', 'string', 'max:100'],
            'period' => ['required', 'in:Pagi,Siang,Sore,Malam'],
            'time' => ['required', 'date_format:H:i'],
        ]);
    }
}
