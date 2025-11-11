<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    @php use Carbon\Carbon; @endphp
    <style>
        @page {
            size: A4 landscape;
        }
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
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

        .sub-header th {
            font-size: 8px;
        }
        .total-month-row {
            background-color: #e6e6e6;
            font-weight: bold;
        }
        .month-header-row th {
            background-color: #cce5ff; /* A light blue color */
            text-align: center;
            font-size: 11px;
            text-transform: uppercase;
        }
        .grand-total-row {
            background-color: #d0d0d0;
            font-weight: bold;
            font-size: 12px;
        }
        .month-cell-style {
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            text-transform: uppercase;
            padding: 2px;
            line-height: 1.1;
        }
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
    @php
        // Initialize Grand Totals
        $grandTotals = [];
        foreach ($demographicTypeNames as $typeName) {
            $grandTotals[$typeName] = ['effectif' => 0, 'montant' => 0];
        }
        $grandTotals['total'] = ['effectif' => 0, 'montant' => 0];
    @endphp

    <table>
        <thead>
            <tr>
                <th rowspan="2">Mois</th>
                <th rowspan="2">Date</th>
                @foreach($demographicTypeNames as $typeName)
                    <th colspan="2">{{ $typeName }}</th>
                @endforeach
                <th colspan="2">Total</th>
            </tr>
            <tr class="sub-header">
                @foreach($demographicTypeNames as $typeName)
                    <th>Eff</th>
                    <th class="text-right">Montant</th>
                @endforeach
                <th>Eff</th>
                <th class="text-right">Montant</th>
            </tr>
        </thead>
        <tbody>
            @forelse($monthlyData as $month => $seances)
                @php
                    $rowspan = count($seances) + 1; // +1 for the subtotal row
                    $isFirstRowInMonth = true;
                    // Format "October 2025" into "OCTOBER<br>2025"
                    $formattedMonthYear = Carbon::parse('1 ' . $month)->translatedFormat('F').'<br>'.Carbon::parse('1 ' . $month)->translatedFormat('Y');

                    // Initialize Monthly Totals
                    $monthlyTotals = [];
                    foreach ($demographicTypeNames as $typeName) {
                        $monthlyTotals[$typeName] = ['effectif' => 0, 'montant' => 0];
                    }
                    $monthlyTotals['total'] = ['effectif' => 0, 'montant' => 0];
                @endphp

                @foreach($seances as $seance)
                    <tr>
                        @if($isFirstRowInMonth)
                            <td rowspan="{{ $rowspan }}" class="month-cell-style">{!! $formattedMonthYear !!}</td>
                        @endif
                        <td class="text-left">{{ $seance['date']->format('d/m/Y') }}</td>
                        @foreach($demographicTypeNames as $typeName)
                            @php
                                $data = $seance['types'][$typeName] ?? ['effectif' => 0, 'montant' => 0];
                                $monthlyTotals[$typeName]['effectif'] += $data['effectif'];
                                $monthlyTotals[$typeName]['montant'] += $data['montant'];
                            @endphp
                            <td class="text-center">{{ $data['effectif'] }}</td>
                            <td class="text-right">{{ number_format($data['montant'], 0, ',', ' ') }}</td>
                        @endforeach
                        @php
                            $monthlyTotals['total']['effectif'] += $seance['total']['effectif'];
                            $monthlyTotals['total']['montant'] += $seance['total']['montant'];
                        @endphp
                        <td class="text-center">{{ $seance['total']['effectif'] }}</td>
                        <td class="text-right">{{ number_format($seance['total']['montant'], 0, ',', ' ') }}</td>
                    </tr>
                    @php $isFirstRowInMonth = false; @endphp
                @endforeach

                <tr class="total-month-row">
                    {{-- The first cell is skipped due to rowspan --}}
                    <td class="text-left">Montant total</td>
                    @foreach($demographicTypeNames as $typeName)
                        @php
                            $grandTotals[$typeName]['effectif'] += $monthlyTotals[$typeName]['effectif'];
                            $grandTotals[$typeName]['montant'] += $monthlyTotals[$typeName]['montant'];
                        @endphp
                        <td colspan="2" class="text-right">{{ number_format($monthlyTotals[$typeName]['montant'], 0, ',', ' ') }}</td>
                    @endforeach
                    @php
                        $grandTotals['total']['effectif'] += $monthlyTotals['total']['effectif'];
                        $grandTotals['total']['montant'] += $monthlyTotals['total']['montant'];
                    @endphp
                    {{-- <td>{{ $monthlyTotals['total']['effectif'] }}</td> --}}
                    <td colspan="2" class="text-right">{{ number_format($monthlyTotals['total']['montant'], 0, ',', ' ') }}</td>
                </tr>

            @empty
                <tr>
                    <td colspan="{{ 1 + (count($demographicTypeNames) * 2) + 2 }}" class="text-center">Aucune cotisation trouvée pour ce cycle.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="grand-total-row">
                <td colspan="2" class="text-left">TOTAL GÉNÉRAL</td>
                @foreach($demographicTypeNames as $typeName)
                    {{-- <td>{{ $grandTotals[$typeName]['effectif'] }}</td> --}}
                    <td colspan="2" class="text-right">{{ number_format($grandTotals[$typeName]['montant'], 0, ',', ' ') }}</td>
                @endforeach
                {{-- <td>{{ $grandTotals['total']['effectif'] }}</td> --}}
                <td  colspan="2" class="text-right">{{ number_format($grandTotals['total']['montant'], 0, ',', ' ') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <span class="page-number"></span>
    </div>

</body>
</html>
