<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';

        return view('admin.guests.list.index', [
            'hospedes' => Guest::query()
                ->when($search !== '', function (Builder $query) use ($search): void {
                    $query->where('clientCode', 'like', "%{$search}%");
                })
                ->latest('criadoEm')
                ->paginate(10)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function show(Guest $guest): View
    {
        return view('admin.guests.details.index', [
            'hospede' => $guest,
        ]);
    }

    public function report(Request $request): Response
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            throw ValidationException::withMessages([
                'end_date' => 'A data final deve ser igual ou posterior a data inicial.',
            ]);
        }

        $hospedes = Guest::query()
            ->when($startDate !== null, function (Builder $query) use ($startDate): void {
                $query->whereDate('criadoEm', '>=', $startDate);
            })
            ->when($endDate !== null, function (Builder $query) use ($endDate): void {
                $query->whereDate('criadoEm', '<=', $endDate);
            })
            ->latest('criadoEm')
            ->get();

        return Pdf::loadView(
            'admin.guests.report.index',
            [
                'hospedes' => $hospedes,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ]
        )
            ->setPaper('a4', 'landscape')
            ->download('relatorio-hospedes.pdf');
    }

    public function create(): View
    {
        return view('admin.guests.create.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'tipodocumento' => ['required', 'string', Rule::in(['BI', 'Passaporte', 'CartaConducao'])],
            'numerodocumento' => ['required', 'string', 'max:255', 'unique:hospedes,numeroDocumento'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'nacionalidade' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:hospedes,email'],
        ]);

        Guest::create([
            'clientCode' => $this->generateClientCode(),
            'nome' => $validated['nome'],
            'tipoDocumento' => $validated['tipodocumento'],
            'numeroDocumento' => $validated['numerodocumento'],
            'telefone' => $validated['telefone'] ?? null,
            'nacionalidade' => $validated['nacionalidade'] ?? null,
            'email' => $validated['email'] ?? null,
            'criadoEm' => now(),
        ]);

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Hóspede criado com sucesso.');
    }

    public function edit(Guest $guest): View
    {
        return view('admin.guests.edit.index', [
            'hospede' => $guest,
        ]);
    }

    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'tipodocumento' => ['required', 'string', Rule::in(['BI', 'Passaporte', 'CartaConducao'])],
            'numerodocumento' => [
                'required',
                'string',
                'max:255',
                Rule::unique('hospedes', 'numeroDocumento')->ignore($guest),
            ],
            'telefone' => ['nullable', 'string', 'max:30'],
            'nacionalidade' => ['nullable', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('hospedes', 'email')->ignore($guest),
            ],
        ]);

        $guest->update([
            'nome' => $validated['nome'],
            'tipoDocumento' => $validated['tipodocumento'],
            'numeroDocumento' => $validated['numerodocumento'],
            'telefone' => $validated['telefone'] ?? null,
            'nacionalidade' => $validated['nacionalidade'] ?? null,
            'email' => $validated['email'] ?? null,
        ]);

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Hóspede atualizado com sucesso.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $guest->delete();

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Hóspede eliminado com sucesso.');
    }

    private function generateClientCode(): string
    {
        $lastCode = Guest::query()
            ->where('clientCode', 'like', 'HOSP%')
            ->orderByDesc('clientCode')
            ->value('clientCode');

        $number = $lastCode !== null
            ? (int) substr($lastCode, 4) + 1
            : 1;

        return 'HOSP'.str_pad((string) $number, 6, '0', STR_PAD_LEFT);
    }
}
