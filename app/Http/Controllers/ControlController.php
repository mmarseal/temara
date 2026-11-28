<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ControlController extends Controller
{
    public function index(Request $request): View
    {
        $elder = $request->user()->elder()->first();
        $controls = $elder?->controls();
        $upcoming = $controls
            ? (clone $controls)->whereDate('control_date', '>=', today())->where('is_done', false)->orderBy('control_date')->get()
            : collect();
        $history = $controls
            ? (clone $controls)->where(fn ($query) => $query->where('is_done', true)->orWhereDate('control_date', '<', today()))->orderByDesc('control_date')->get()
            : collect();

        return view('controls', compact('elder', 'upcoming', 'history'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $elder = $request->user()->elder()->first();

        if (! $elder) {
            return redirect()->route('elder')->with('error', 'Buat profil lansia sebelum menambahkan jadwal kontrol.');
        }

        $elder->controls()->create($validated);

        return redirect()->route('controls.index')->with('success', 'Jadwal kontrol berhasil ditambahkan.');
    }

    public function edit(Request $request, int $control): View
    {
        $record = $request->user()->elder()->firstOrFail()->controls()->findOrFail($control);

        return view('controls-edit', ['control' => $record]);
    }

    public function update(Request $request, int $control): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $request->user()->elder()->firstOrFail()->controls()->findOrFail($control)->update($validated);

        return redirect()->route('controls.index')->with('success', 'Jadwal kontrol berhasil diperbarui.');
    }

    public function destroy(Request $request, int $control): RedirectResponse
    {
        $request->user()->elder()->firstOrFail()->controls()->findOrFail($control)->delete();

        return redirect()->route('controls.index')->with('success', 'Jadwal kontrol berhasil dihapus.');
    }

    public function complete(Request $request, int $control): RedirectResponse
    {
        $record = $request->user()->elder()->firstOrFail()->controls()->findOrFail($control);
        if (! $record->is_done) {
            $record->update(['is_done' => true]);
        }

        return redirect()->route('controls.index')->with('success', 'Jadwal kontrol ditandai selesai.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'control_date' => ['required', 'date'],
            'place' => ['required', 'string', 'max:180'],
        ]);
    }
}
