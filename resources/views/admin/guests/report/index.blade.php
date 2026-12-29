<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de hóspedes</title>

    <style>
        @page {
            margin: 28px;
            size: A4 landscape;
        }

        body {
            color: #2D3134;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h1 {
            margin-bottom: 4px;
            font-size: 18px;
        }

        p {
            margin: 0 0 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #D9DDE1;
            padding: 6px;
            text-align: left;
            overflow-wrap: break-word;
        }

        th {
            background: #F3F4F6;
        }

        .total {
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>SGH – Sistema de Gestão Hoteleira</h1>

    <p>Relatório de hóspedes registados</p>

    <p>
        Data de geração:
        {{ now()->format('d/m/Y H:i') }}
    </p>

    {{-- Período do relatório --}}
    @if ($startDate || $endDate)
        <p>
            Período:

            {{ $startDate
                ? \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y')
                : 'Sem data inicial' }}

            a

            {{ $endDate
                ? \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y')
                : 'Sem data final' }}
        </p>
    @endif

    {{-- Tabela de hóspedes --}}
    <table>

        <thead>
            <tr>
                <th>Código</th>
                <th>Nome completo</th>
                <th>Tipo de documento</th>
                <th>Número do documento</th>
                <th>Telefone</th>
                <th>Nacionalidade</th>
                <th>Email</th>
                <th>Data de registo</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($hospedes as $hospede)

                <tr>
                    <td>{{ $hospede->clientCode }}</td>

                    <td>{{ $hospede->nome }}</td>

                    <td>{{ $hospede->tipoDocumento }}</td>

                    <td>{{ $hospede->numeroDocumento }}</td>

                    <td>{{ $hospede->telefone ?: '—' }}</td>

                    <td>{{ $hospede->nacionalidade ?: '—' }}</td>

                    <td>{{ $hospede->email ?: '—' }}</td>

                    <td>
                        {{ $hospede->criadoEm
                            ? $hospede->criadoEm->format('d/m/Y')
                            : '—' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="8">
                        Nenhum hóspede encontrado para o período selecionado.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- Total de hóspedes --}}
    <p class="total">
        Total de hóspedes: {{ $hospedes->count() }}
    </p>

</body>
</html>