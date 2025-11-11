<!DOCTYPE html>
<html>
<head>
    <title>Relevé de Cotisation - {{ $cycle->libelle }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        /* --- General Styles (from fiche-mensuelle.blade.php) --- */
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            margin: 15px;
            padding-top: 30px; /* Added space for fixed header */
        }
        .header-table, .title-table {
            width: 100%;
            margin-bottom: 3px;
            border: none;
        }
        .header-table td {
            vertical-align: middle;
            border: none;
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
            margin-top: 15px;
            margin-bottom: 20px;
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
        th, td {
            border: 1px solid #999;
            padding: 5px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }

        .total-row { background-color: #e6e6e6; font-weight: bold; font-size: 12px; }
        .footer {
            position: fixed;
            bottom: -30px;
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
        /* --- End General Styles --- */

        /* --- Specific Styles for Relevé --- */
        .member-info-table {
            width: 100%;
            margin-bottom: 15px;
            border: none;
        }
        .member-info-table td {
            border: none;
            padding: 2px 5px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            text-decoration: underline;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

    @foreach($adhesions as $membre)
        @php
            // The 'adhesions' relationship for this member was eager-loaded in the controller.
            $adhesion = $membre->adhesions->first();
            if (!$adhesion) {
                continue; // Safeguard
            }

            // 1. Prepare and combine transactions
            $transactions = collect();

            foreach ($adhesion->collectes as $collecte) {
                $transactions->push([
                    'date' => \Carbon\Carbon::parse($collecte->seance->date),
                    'type' => 'cotisation',
                    'description' => 'Cotisation (Collecteur: ' . $collecte->collecteur->nom . ' ' . $collecte->collecteur->prenom . ')',
                    'montant_cotise' => $collecte->montant,
                    'montant_retire' => 0,
                ]);
            }

            foreach ($adhesion->restitutions as $restitution) {
                $transactions->push([
                    'date' => \Carbon\Carbon::parse($restitution->date),
                    'type' => 'restitution',
                    'description' => 'Restitution (' . ($restitution->motif ?: 'N/A') . ')',
                    'montant_cotise' => 0,
                    'montant_retire' => $restitution->montant,
                ]);
            }

            // 2. Sort transactions chronologically
            $transactions = $transactions->sortBy('date');

            // 3. Calculate totals
            $totalCotise = $transactions->where('type', 'cotisation')->sum('montant_cotise');
            $totalRestitue = $transactions->where('type', 'restitution')->sum('montant_retire');
            $soldeNet = $totalCotise - $totalRestitue;
            $runningBalance = 0; // Initialize running balance
        @endphp

        <div class="top-right-header">
            Généré le {{ $currentDate }} pour le cycle {{ $cycle->libelle }} du membre  {{ $adhesion->membre->matricule }}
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
            <h2>RELEVÉ DE COTISATION </h2>
            <p>Cycle: {{ $cycle->libelle }} (Du {{ \Carbon\Carbon::parse($cycle->date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($cycle->date_fin)->format('d/m/Y') }})</p>
        </div>

        <table class="member-info-table">
            <tr>
                <td style="width: 50%;"><strong>Membre:</strong> {{ $membre->nom }} {{ $membre->prenom }}</td>
                <td style="width: 50%;"><strong>Matricule:</strong> {{ $membre->matricule }}</td>
            </tr>
            <tr>
                <td><strong>Téléphone(s):</strong> {{ $membre->telephone1 }} @if($membre->telephone2) / {{ $membre->telephone2 }} @endif</td>
                <td><strong>Ministère:</strong> {{ $adhesion->type->libelle }}</td>
            </tr>
        </table>

        <!-- 4. New "Historique des Transactions" Table -->
        <div class="section-title">Historique des Transactions</div>
        <table>
            <thead>
                <tr>
                    <th style="width:40%;">Date</th>
                    <th style="width:20%;" class="text-right">Montant Cotisé</th>
                    <th style="width:20%;" class="text-right">Montant Retiré</th>
                    <th style="width:20%;" class="text-right">Reste</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    @php
                        // Calculate running balance for each row
                        $runningBalance += $transaction['montant_cotise'] - $transaction['montant_retire'];
                    @endphp
                    <tr>
                        <td class="text-center">{{ $transaction['date']->format('d/m/Y') }}</td>
                        <td class="text-right">
                            {{ $transaction['montant_cotise'] > 0 ? number_format($transaction['montant_cotise'], 0, ',', ' ') : '-' }}
                        </td>
                        <td class="text-right">
                            {{ $transaction['montant_retire'] > 0 ? number_format($transaction['montant_retire'], 0, ',', ' ') : '-' }}
                        </td>
                        <td class="text-right">{{ number_format($runningBalance, 0, ',', ' ') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Aucune transaction enregistrée pour ce membre sur ce cycle.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <!-- 5. Total Row -->
                <tr class="total-row">
                    <th colspan="1" class="text-left">TOTAL</th>
                    <td class="text-right">{{ number_format($totalCotise, 0, ',', ' ') }}</td>
                    <td class="text-right">{{ number_format($totalRestitue, 0, ',', ' ') }}</td>
                    <td class="text-right">{{ number_format($soldeNet, 0, ',', ' ') }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- 6. "Résumé Financier" Section (remains unchanged) -->
        <div class="section-title">Résumé Financier</div>
        <table style="width: 50%; margin-left: auto;">
            <tbody>
                <tr>
                    <td style="width: 70%;" class="text-left"><strong>Total Cotisé</strong></td>
                    <td class="text-right">{{ number_format($totalCotise, 0, ',', ' ') }}</td>
                </tr>
                <tr>
                    <td class="text-left"><strong>Total Restitué</strong></td>
                    <td class="text-right">{{ number_format($totalRestitue, 0, ',', ' ') }}</td>
                </tr>
                <tr class="total-row">
                    <td class="text-left"><strong>SOLDE NET</strong></td>
                    <td class="text-right">{{ number_format($soldeNet, 0, ',', ' ') }}</td>
                </tr>
            </tbody>
        </table>

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif

    @endforeach

    {{-- <div class="footer">
        <span class="page-number"></span>
    </div> --}}

</body>
</html>
