<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ElderController extends Controller
{
    public function show(Request $request): View
    {
        return view('elder', ['elder' => $request->user()->elder()->first()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        try {
            $request->user()->elder()->create($validated);
        } catch (QueryException $exception) {
            if (! $this->isUniqueProfileViolation($exception)) {
                throw $exception;
            }

            return back()->withErrors([
                'profile' => 'Profil lansia sudah dibuat untuk akun ini.',
            ]);
        }

        return redirect()->route('elder')->with('success', 'Profil lansia berhasil dibuat.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $elder = $request->user()->elder()->firstOrFail();
        $elder->update($validated);

        return redirect()->route('elder')->with('success', 'Profil lansia berhasil diperbarui.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'age' => ['required', 'integer', 'between:0,255'],
            'health_condition' => ['nullable', 'string'],
        ]);
    }

    private function isUniqueProfileViolation(QueryException $exception): bool
    {
        return in_array((string) $exception->getCode(), ['23000', '23505'], true);
    }
}
