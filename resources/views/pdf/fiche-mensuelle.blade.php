<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            margin: 15px;
            padding-top: 30px; /* Added space for fixed header */
        }
        .header-table, .title-table {
            width: 100%;
            margin-bottom: 3px;
            border: none; /* Remove border from the table itself */
        }
        .header-table td {
            vertical-align: middle;
            border: none; /* Remove borders from cells within the header table */
        }
        .logo {
            max-width: 70px;
            height: auto;
        }
        .structure-info {
            text-align: center;
        }
        .structure-info h1 {
            margin: 0; font-size: 12px;
        }
        .structure-info p {
            margin: 2px 0; font-size: 9px;
        }
        .title-section {
            text-align: center;
            margin-top: 15px; /* Added space */
            margin-bottom: 20px; /* Added space */
        }
        .title-section h2 {
            font-size: 16px;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0;
        }
        .main-table { /* main-table still takes full width */
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .summary-table { /* summary-table takes 70% width and aligns right */
            width: 60%;
            border-collapse: collapse;
            margin-bottom: 20px;
            margin-left: auto; /* Align to the right */
        }
        /* General cell styling */
        th, td {
            border: 1px solid #999; /* Use the more general border */
            padding: 5px; /* Use the more general padding */
        }
        /* Header specific styling */
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center; /* Default for headers */
        }
        /* Override for right-aligned headers */
        th.text-right {
            text-align: right;
        }
        /* Text alignment classes for td */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; } /* Add text-left for explicit left alignment */

        .total-row { background-color: #e6e6e6; font-weight: bold; font-size: 12px; }
        .footer {
            position: fixed;
            bottom: -30px; /* Adjust as needed */
            left: 0px;
            right: 0px;
            height: 50px;
            text-align: center;
            color: #999;
        }

        .page-number:before {
            content: "Page " counter(page);
        }
        .top-right-header {
            position: fixed;
            top: 20px;
            right: 20px;
            font-size: 8px;
            color: #333;
        }
    </style>
</head>
<body>

    <div class="top-right-header">
        Généré le {{ now()->format('d/m/Y à H:i:s') }} par {{ auth()->user()->username ?? 'N/A' }}
    </div>

    <hr/>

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
            <td style="width: 20%; text-align: right; vertical-align: top;">
                @if($structure)
                    @if($structure->telephone1 || $structure->telephone2)
                        <p style="margin: 2px 0; font-size: 9px;">Tel: {{ $structure->telephone1 }} @if($structure->telephone2) / {{ $structure->telephone2 }} @endif</p>
                    @endif
                    @if($structure->email || $structure->siteweb)
                        <p style="margin: 2px 0; font-size: 9px;">@if($structure->email) Email: {{ $structure->email }} @endif @if($structure->email && $structure->siteweb) - @endif @if($structure->siteweb) Site: {{ $structure->siteweb }} @endif</p>
                    @endif
                @endif
            </td>
        </tr>
    </table>

    <hr/>
    <div class="title-section">
        <h2>{{ $title }}</h2>
    </div>
    <table class="summary-table">
        <thead>
            <tr>
                <th class="text-center">Date</th>
                <th class="text-center">Collecteur</th>
                <th class="text-center">Contact</th>
                <th class="text-center">Effectif</th>
                <th class="text-center">Montant total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summaryTableData as $data)
                <tr>
                    <th class="text-center">{{ $data['date']->format('d/m/Y') }}</th>
                    <td class="text-right">{{ $data['collecteur'] ? $data['collecteur']->nom . ' ' . $data['collecteur']->prenom : 'N/A' }}</td>
                    <td class="text-right">{{ $data['collecteur'] ? $data['collecteur']->telephone1 : 'N/A' }}</td>
                    <td class="text-center">{{ $data['effectif'] }}</td>
                    <td class="text-right">{{ number_format($data['montant'], 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <th class="text-left" colspan="4">TOTAL GÉNÉRAL</th>
                <td class="text-right">{{ number_format(collect($summaryTableData)->sum('montant'), 0, ',', ' ') }}</td>
            </tr>
        </tfoot>
    </table>

    <h3 class="text-center" style="margin-top: 20px; margin-bottom: 10px;">Détail des contributions par membre</h3>
    <table class="main-table">
        <thead>
            <tr>
                <th class="text-center">N°</th>
                <th class="text-center"> N° Mle</th>
                <th class="text-center">Nom et prénoms</th>
                <th class="text-center">Sexe</th>
                <th class="text-center">Contact</th>
                {{-- <th>Bénéficiaire</th> --}}
                @foreach($seances as $seance)
                    <th class="text-center">{{ $seance->date->format('d/m/Y') }}</th>
                @endforeach
                <th class="text-center">Montant total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mainTableData as $index => $data)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $data['membre']->matricule }}</td>
                    <td>{{ $data['membre']->nom }} {{ $data['membre']->prenom }}</td>
                    <td class="text-center">{{ $data['membre']->sexe }}</td>
                    <td class="text-right">{{ $data['membre']->telephone1 }}</td>
                    {{-- <td>{{ $data['membre']->beneficiaire }}</td> --}}
                    @foreach($data['contributions'] as $montant)
                        <td class="text-right">{{ $montant > 0 ? number_format($montant, 0, ',', ' ') : '' }}</td>
                    @endforeach
                    <td class="text-right">{{ number_format($data['total'], 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <th colspan="5" class="text-left">TOTAL GÉNÉRAL</th>
                @foreach($seances as $index => $seance)
                    <td class="text-right">{{ number_format(collect($mainTableData)->sum(function($data) use ($index) { return (array_values($data['contributions']))[$index] ?? 0; }), 0, ',', ' ') }}</td>
                @endforeach
                <td class="text-right">{{ number_format(collect($mainTableData)->sum('total'), 0, ',', ' ') }}</td>
            </tr>
        </tfoot>
    </table>



    <div class="footer">
        <span class="page-number"></span>
    </div>

</body>
</html>
