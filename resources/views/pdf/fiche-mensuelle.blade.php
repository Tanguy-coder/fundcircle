<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8px;
            margin: 15px;
        }
        .header-table, .title-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo {
            max-width: 90px;
            height: auto;
        }
        .structure-info {
            text-align: center;
        }
        .structure-info h1 {
            margin: 0; font-size: 14px;
        }
        .structure-info p {
            margin: 2px 0; font-size: 9px;
        }
        .title-table h2 {
            font-size: 12px;
            text-align: center;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0;
        }
        .main-table, .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .main-table th, .main-table td, .summary-table th, .summary-table td {
            border: 1px solid #333;
            padding: 4px;
            text-align: left;
        }
        .main-table th, .summary-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td { font-weight: bold; background-color: #e6e6e6; }
        .footer {
            position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 8px; color: #999;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td style="width: 20%; text-align: center;">
                @if($structure && $structure->logo)
                    <img src="{{ public_path('storage/' . $structure->logo) }}" alt="Logo" class="logo">
                @endif
            </td>
            <td style="width: 60%;" class="structure-info">
                @if($structure)
                    <h1>{{ $structure->nom }}</h1>
                    <p>{{ $structure->adresse }}</p>
                @endif
            </td>
            <td style="width: 20%;"></td>
        </tr>
    </table>
    <hr/>


    <table class="title-table">
        <tr><td><h2>{{ $title }}</h2></td></tr>
    </table>
    <table class="summary-table" style="width: 60%; margin-left: 20%;">
        <thead>
            <tr>
                <th>Date</th>
                <th>Collecteur</th>
                <th>Effectif</th>
                <th>Montant total</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($summaryTableData as $data)
                <tr>
                    <td class="text-center">{{ $data['date']->format('d/m/Y') }}</td>
                    <td>{{ $data['collecteur'] ? $data['collecteur']->nom . ' ' . $data['collecteur']->prenom : 'N/A' }}</td>
                    <td class="text-center">{{ $data['effectif'] }}</td>
                    <td class="text-right">{{ number_format($data['montant'], 0, ',', ' ') }}</td>
                </tr>
                @php $grandTotal += $data['montant']; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right">Total Général</td>
                <td class="text-right">{{ number_format($grandTotal, 0, ',', ' ') }}</td>
            </tr>
        </tfoot>
    </table>
    <table class="main-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom et prénoms</th>
                <th>Sexe</th>
                <th>Contact</th>
                {{-- <th>Bénéficiaire</th> --}}
                @foreach($seances as $seance)
                    <th>{{ $seance->date->format('d/m/Y') }}</th>
                @endforeach
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mainTableData as $index => $data)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $data['membre']->nom }} {{ $data['membre']->prenom }}</td>
                    <td class="text-center">{{ $data['membre']->sexe }}</td>
                    <td>{{ $data['membre']->telephone1 }}</td>
                    {{-- <td>{{ $data['membre']->beneficiaire }}</td> --}}
                    @foreach($data['contributions'] as $montant)
                        <td class="text-right">{{ $montant > 0 ? number_format($montant, 0, ',', ' ') : '' }}</td>
                    @endforeach
                    <td class="text-right">{{ number_format($data['total'], 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>



    <div class="footer">
        Généré le {{ now()->format('d/m/Y') }} par {{ auth()->user()->username ?? 'N/A' }}
    </div>

</body>
</html>
