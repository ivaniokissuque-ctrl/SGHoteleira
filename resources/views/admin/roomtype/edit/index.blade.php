@extends('layouts.main')

@section('title', 'Editar tipo de quarto')
@section('page_title', 'Editar tipo de quarto')

@section('content')

<div class="container-fluid">

    {{-- Mensagem de erro --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            <h4 class="card-title">
                Editar {{ $roomType->name }}
            </h4>
        </div>

        <div class="card-body">

            <form
                action="{{ route('admin.room-types.update', $roomType) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Nome do tipo de quarto --}}
                    <div class="col-md-8 mb-3">

                        <label for="name" class="form-label">
                            Nome do tipo de quarto
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            maxlength="255"
                            value="{{ old('name', $roomType->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Estado utilizando Enum --}}
                    <div class="col-md-4 mb-3">

                        <label for="status" class="form-label">
                            Estado
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="form-control @error('status') is-invalid @enderror"
                            required
                        >

                            @foreach(\App\Enums\RoomTypeStatus::cases() as $status)

                                <option
                                    value="{{ $status->value }}"
                                    @selected(
                                        (string) old(
                                            'status',
                                            $roomType->status->value
                                        ) === (string) $status->value
                                    )
                                >
                                    {{ $status->label() }}
                                </option>

                            @endforeach

                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Capacidade máxima --}}
                    <div class="col-md-4 mb-3">

                        <label for="capacity" class="form-label">
                            Capacidade máxima
                        </label>

                        <input
                            type="number"
                            id="capacity"
                            name="capacity"
                            min="1"
                            value="{{ old('capacity', $roomType->capacity) }}"
                            class="form-control @error('capacity') is-invalid @enderror"
                            required
                        >

                        @error('capacity')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Preço por noite --}}
                    <div class="col-md-4 mb-3">

                        <label for="price_per_night" class="form-label">
                            Preço por noite (Kz)
                        </label>

                        <input
                            type="number"
                            id="price_per_night"
                            name="price_per_night"
                            min="0.01"
                            step="0.01"
                            value="{{ old('price_per_night', $roomType->price_per_night) }}"
                            class="form-control @error('price_per_night') is-invalid @enderror"
                            required
                        >

                        @error('price_per_night')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Substituir imagem --}}
                    <div class="col-md-4 mb-3">

                        <label for="image" class="form-label">
                            Substituir imagem (opcional)
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('image') is-invalid @enderror"
                        >

                        <small class="form-text text-muted">
                            JPG, PNG ou WEBP. Máximo de 2 MB.
                        </small>

                        @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Descrição --}}
                    <div class="col-12 mb-3">

                        <label for="description" class="form-label">
                            Descrição (opcional)
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            class="form-control @error('description') is-invalid @enderror"
                        >{{ old('description', $roomType->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Características --}}
                    <div class="col-12 mb-3">

                        <label for="features" class="form-label">
                            Características (opcional)
                        </label>

                        <textarea
                            id="features"
                            name="features"
                            rows="3"
                            class="form-control @error('features') is-invalid @enderror"
                        >{{ old('features', $roomType->features) }}</textarea>

                        @error('features')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Data de registo --}}
                    <div class="col-md-6 mb-3">

                        <label for="created_at" class="form-label">
                            Data de registo
                        </label>

                        <input
                            type="text"
                            id="created_at"
                            value="{{ $roomType->created_at?->format('d/m/Y') ?? 'Não disponível' }}"
                            class="form-control"
                            readonly
                        >

                    </div>

                </div>

                {{-- Imagem atual --}}
                @if ($roomType->image)

                    <div class="mb-3">

                        <label class="form-label">
                            Imagem atual
                        </label>

                        <div>
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($roomType->image) }}"
                                alt="Imagem atual de {{ $roomType->name }}"
                                class="img-fluid rounded"
                                style="max-height: 220px;"
                            >
                        </div>

                    </div>

                @endif

                {{-- Botões --}}
                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Guardar alterações
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection