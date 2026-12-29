@extends('layouts.main')

@section('title', 'Lista de hóspedes')
@section('page_title', 'Lista de hóspedes')
@section('body_class', 'client-theme')

@section('content')
<div class="container-fluid">

    {{-- Mensagem de sucesso --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Mensagem de erro --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pesquisa e cadastro --}}
    <div class="row mb-4 align-items-center">

        <div class="col-md-7 col-lg-8">
            <form
                action="{{ route('admin.guests.index') }}"
                method="GET"
                role="search"
            >
                <label class="visually-hidden" for="hospede-search">
                    Pesquisar pelo código do hóspede
                </label>

                <div class="input-group">
                    <input
                        id="hospede-search"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Pesquisar pelo código do hóspede"
                    >

                    <button class="btn btn-primary" type="submit">
                        Pesquisar
                    </button>
                </div>
            </form>
        </div>

        <div class="col-md-5 col-lg-4 text-md-end mt-3 mt-md-0">
            <a
                href="{{ route('admin.guests.create') }}"
                class="btn btn-primary"
            >
                Cadastrar hóspede
            </a>
        </div>

    </div>

    {{-- Relatório por período --}}
    <form
        action="{{ route('admin.guests.report') }}"
        method="GET"
        class="row g-3 align-items-end mb-4"
    >

        <div class="col-sm-5 col-lg-3">
            <label for="report-start-date" class="form-label">
                Data inicial
            </label>

            <input
                id="report-start-date"
                type="date"
                name="start_date"
                value="{{ old('start_date', request('start_date')) }}"
                class="form-control @error('start_date') is-invalid @enderror"
            >

            @error('start_date')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-sm-5 col-lg-3">
            <label for="report-end-date" class="form-label">
                Data final
            </label>

            <input
                id="report-end-date"
                type="date"
                name="end_date"
                value="{{ old('end_date', request('end_date')) }}"
                class="form-control @error('end_date') is-invalid @enderror"
            >

            @error('end_date')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-sm-2">
            <button type="submit" class="btn btn-primary">
                Gerar relatório
            </button>
        </div>

    </form>

    {{-- Tabela de hóspedes --}}
    <div class="card">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th scope="col">Código</th>
                            <th scope="col">Nome completo</th>
                            <th scope="col">Tipo de documento</th>
                            <th scope="col">Número do documento</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Nacionalidade</th>
                            <th scope="col">Email</th>
                            <th scope="col">Data de registo</th>
                            <th scope="col" class="text-end">Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($hospedes as $hospede)

                            <tr>

                                {{-- Código --}}
                                <td>
                                    {{ $hospede->clientCode }}
                                </td>

                                {{-- Nome --}}
                                <td>
                                    {{ $hospede->nome }}
                                </td>

                                {{-- Tipo de documento --}}
                                <td>
                                    {{ $hospede->tipoDocumento }}
                                </td>

                                {{-- Número do documento --}}
                                <td>
                                    {{ $hospede->numeroDocumento }}
                                </td>

                                {{-- Telefone --}}
                                <td>
                                    {{ $hospede->telefone ?: '—' }}
                                </td>

                                {{-- Nacionalidade --}}
                                <td>
                                    {{ $hospede->nacionalidade ?: '—' }}
                                </td>

                                {{-- Email --}}
                                <td>
                                    {{ $hospede->email ?: '—' }}
                                </td>

                                {{-- Data de registo --}}
                                <td>
                                    {{ $hospede->criadoEm
                                        ? $hospede->criadoEm->format('d/m/Y')
                                        : '—' }}
                                </td>

                                {{-- Ações --}}
                                <td class="text-end">

                                    <div class="dropdown">

                                        <button
                                            class="btn btn-primary light sharp"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            aria-label="Ações para {{ $hospede->nome }}"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="18"
                                                height="18"
                                                viewBox="0 0 24 24"
                                                aria-hidden="true"
                                            >
                                                <circle cx="5" cy="12" r="2" fill="currentColor"/>
                                                <circle cx="12" cy="12" r="2" fill="currentColor"/>
                                                <circle cx="19" cy="12" r="2" fill="currentColor"/>
                                            </svg>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            {{-- Visualizar --}}
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="{{ route('admin.guests.show', $hospede) }}"
                                                >
                                                    Ver detalhes
                                                </a>
                                            </li>

                                            {{-- Editar --}}
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="{{ route('admin.guests.edit', $hospede) }}"
                                                >
                                                    Editar hóspede
                                                </a>
                                            </li>

                                            {{-- Eliminar --}}
                                            <li>
                                                <form
                                                    action="{{ route('admin.guests.destroy', $hospede) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Tem a certeza de que deseja eliminar este hóspede?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="dropdown-item text-danger"
                                                    >
                                                        Eliminar hóspede
                                                    </button>
                                                </form>
                                            </li>

                                        </ul>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    Nenhum hóspede encontrado.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Paginação --}}
        @if ($hospedes->hasPages())

            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">

                <p class="mb-2 mb-md-0">
                    A mostrar
                    {{ $hospedes->firstItem() }}
                    a
                    {{ $hospedes->lastItem() }}
                    de
                    {{ $hospedes->total() }}
                    hóspedes
                </p>

                {{ $hospedes->links('pagination::bootstrap-5') }}

            </div>

        @endif

    </div>

</div>
@endsection