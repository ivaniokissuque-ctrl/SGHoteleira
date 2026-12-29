@extends('layouts.main')

@section('title', 'Novo hóspede')
@section('page_title', 'Novo hóspede')
@section('body_class', 'client-theme')

@section('content')
<div class="container-fluid">
    <div class="card">

        <div class="card-header">
            <h4 class="card-title">Adicionar hóspede</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.guests.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- Nome --}}
                    <div class="col-md-6 mb-3">
                        <label for="nome" class="form-label">Nome completo</label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="{{ old('nome') }}"
                            class="form-control @error('nome') is-invalid @enderror"
                            required
                        >

                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tipo de documento --}}
                    <div class="col-md-6 mb-3">
                        <label for="tipodocumento" class="form-label">
                            Tipo de documento
                        </label>

                        <select
                            id="tipodocumento"
                            name="tipodocumento"
                            class="form-control @error('tipodocumento') is-invalid @enderror"
                            required
                        >
                            <option value="">Selecione</option>

                            <option value="BI"
                                @selected(old('tipodocumento') === 'BI')>
                                Bilhete de Identidade
                            </option>

                            <option value="Passaporte"
                                @selected(old('tipodocumento') === 'Passaporte')>
                                Passaporte
                            </option>

                            <option value="CartaConducao"
                                @selected(old('tipodocumento') === 'CartaConducao')>
                                Carta de Condução
                            </option>
                        </select>

                        @error('tipodocumento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Número do documento --}}
                    <div class="col-md-6 mb-3">
                        <label for="numerodocumento" class="form-label">
                            Número do documento
                        </label>

                        <input
                            type="text"
                            id="numerodocumento"
                            name="numerodocumento"
                            value="{{ old('numerodocumento') }}"
                            class="form-control @error('numerodocumento') is-invalid @enderror"
                            required
                        >

                        @error('numerodocumento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Telefone --}}
                    <div class="col-md-6 mb-3">
                        <label for="telefone" class="form-label">Telefone</label>

                        <input
                            type="text"
                            id="telefone"
                            name="telefone"
                            value="{{ old('telefone') }}"
                            class="form-control @error('telefone') is-invalid @enderror"
                        >

                        @error('telefone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nacionalidade --}}
                    <div class="col-md-6 mb-3">
                        <label for="nacionalidade" class="form-label">
                            Nacionalidade
                        </label>

                        <input
                            type="text"
                            id="nacionalidade"
                            name="nacionalidade"
                            value="{{ old('nacionalidade') }}"
                            class="form-control @error('nacionalidade') is-invalid @enderror"
                        >

                        @error('nacionalidade')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Data de registo --}}
                    <div class="col-md-6 mb-3">
                        <label for="criadoem" class="form-label">
                            Data de registo
                        </label>

                        <input
                            type="text"
                            id="criadoem"
                            value="{{ now()->format('d/m/Y') }}"
                            class="form-control"
                            readonly
                        >
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        Guardar
                    </button>

                    <a href="{{ route('admin.guests.index') }}"
                       class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection