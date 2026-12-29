<?php

namespace App\Http\Controllers;

use App\Enums\RoomTypeStatus;
use App\Models\RoomType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->query('status');
        $capacity = $request->query('capacity');
        $filters = [
            'search' => $search,
            'status' => $status,
            'capacity' => $capacity,
        ];

        $roomTypes = RoomType::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when(
                in_array((string) $status, [
                    (string) RoomTypeStatus::ACTIVE->value,
                    (string) RoomTypeStatus::INACTIVE->value,
                ], true),
                function (Builder $query) use ($status): void {
                    $query->where('status', (int) $status);
                }
            )
            ->when(is_numeric($capacity) && (int) $capacity > 0, function (Builder $query) use ($capacity): void {
                $query->where('capacity', (int) $capacity);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $capacities = RoomType::query()
            ->distinct()
            ->orderBy('capacity')
            ->pluck('capacity');

        return view('admin.roomtype.list.index', compact('roomTypes', 'capacities', 'filters'));
    }

    public function show(RoomType $roomType): View
    {
        return view('admin.roomtype.details.index', compact('roomType'));
    }

    public function report(Request $request): Response
    {
        $roomTypes = RoomType::query()
            ->latest()
            ->get();

        return Pdf::loadView('admin.roomtype.report.index', compact('roomTypes'))
            ->setPaper('a4', 'landscape')
            ->download('relatorio-tipos-quartos.pdf');
    }

    public function toggleStatus(RoomType $roomType): RedirectResponse
    {
        $roomType->update([
            'status' => $roomType->status === RoomTypeStatus::ACTIVE
                ? RoomTypeStatus::INACTIVE
                : RoomTypeStatus::ACTIVE,
        ]);

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Estado do tipo de quarto atualizado.');
    }

    /**
     * Show the form for creating a room type.
     */
    public function create(): View
    {
        return view('admin.roomtype.create.index');
    }

    /**
     * Store a newly created room type.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_types', 'name'),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'capacity' => [
                'required',
                'integer',
                'min:1',
            ],

            'price_per_night' => [
                'required',
                'numeric',
                'min:0.01',
                'decimal:0,2',
            ],

            'features' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('room-types', 'public');
        }

        RoomType::create($validated);

        return redirect()
            ->route('admin.room-types.index')
            ->with(
                'success',
                'Tipo de quarto cadastrado com sucesso.'
            );
    }

    public function edit(RoomType $roomType): View
    {
        return view('admin.roomtype.edit.index', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_types', 'name')->ignore($roomType),
            ],
            'description' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'min:0.01', 'decimal:0,2'],
            'features' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('room-types', 'public');
        }

        $roomType->update($validated);

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Tipo de quarto atualizado com sucesso.');
    }

    public function destroy(RoomType $roomType): RedirectResponse
    {
        $roomType->delete();

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Tipo de quarto eliminado com sucesso.');
    }
}
