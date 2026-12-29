@extends('layouts.main')

@section('title', 'Editar hóspede')
@section('page_title', 'Editar hóspede')
@section('body_class', 'client-theme')

@section('content')
<div class="container-fluid">

    <div class="card">

        <div class="card-header">
            <h4 class="card-title">Editar hóspede</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.guests.update', $hospede) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Código do hóspede --}}
                    <div class="col-md-6 mb-3">
                        <label for="clientcode" class="form-label">
                            Código do hóspede
                        </label>

                        <input
                            type="text"
                            id="clientcode"
                            value="{{ $hospede->clientCode }}"
                            class="form-control"
                            readonly
                        >
                    </div>

                    {{-- Nome completo --}}
                    <div class="col-md-6 mb-3">
                        <label for="nome" class="form-label">
                            Nome completo
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="{{ old('nome', $hospede->nome) }}"
                            class="form-control @error('nome') is-invalid @enderror"
                            required
                        >

                        @error('nome')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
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
                                @selected(old('tipodocumento', $hospede->tipoDocumento) === 'BI')>
                                Bilhete de Identidade
                            </option>

                            <option value="Passaporte"
                                @selected(old('tipodocumento', $hospede->tipoDocumento) === 'Passaporte')>
                                Passaporte
                            </option>

                            <option value="CartaConducao"
                                @selected(old('tipodocumento', $hospede->tipoDocumento) === 'CartaConducao')>
                                Carta de Condução
                            </option>
                        </select>

                        @error('tipodocumento')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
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
                            value="{{ old('numerodocumento', $hospede->numeroDocumento) }}"
                            class="form-control @error('numerodocumento') is-invalid @enderror"
                            required
                        >

                        @error('numerodocumento')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Telefone --}}
                    <div class="col-md-6 mb-3">
                        <label for="telefone" class="form-label">
                            Telefone
                        </label>

                        <input
                            type="text"
                            id="telefone"
                            name="telefone"
                            value="{{ old('telefone', $hospede->telefone) }}"
                            class="form-control @error('telefone') is-invalid @enderror"
                        >

                        @error('telefone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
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
                            value="{{ old('nacionalidade', $hospede->nacionalidade) }}"
                            class="form-control @error('nacionalidade') is-invalid @enderror"
                        >

                        @error('nacionalidade')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $hospede->email) }}"
                            class="form-control @error('email') is-invalid @enderror"
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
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
                            value="{{ $hospede->criadoEm
                                ? $hospede->criadoEm->format('d/m/Y H:i')
                                : 'Não disponível' }}"
                            class="form-control"
                            readonly
                        >
                    </div>

                </div>

                {{-- Botões --}}
                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        Atualizar
                    </button>

                    <a
                        href="{{ route('admin.guests.index') }}"
                        class="btn btn-secondary"
                    >
                        Cancelar
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection