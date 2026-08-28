<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #1a202c;
        }

        .header {
            border-bottom: 3px solid #1a56db;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 20px;
            color: #1a56db;
            margin: 0;
        }

        .header p {
            margin: 4px 0 0;
            color: #718096;
            font-size: 11px;
        }

        .status {
            display: inline;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            color: #fff;
            background-color: {{ $quote->status->value === 'hired' ? '#16a34a' : '#d97706' }};
        }

        table.section {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        table.section th {
            text-align: left;
            background-color: #f1f5f9;
            padding: 8px 10px;
            font-size: 13px;
            color: #1a202c;
        }

        table.section td {
            padding: 6px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .label {
            color: #718096;
            width: 40%;
        }

        table.pricing {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        table.pricing td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        table.pricing tr.total td {
            border-top: 2px solid #1a56db;
            border-bottom: none;
            font-weight: bold;
            font-size: 14px;
            color: #1a56db;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            color: #a0aec0;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Cotización de Seguro de Viaje</h1>
        <p>Cotización #{{ $quote->id }} &middot; Emitida el {{ $quote->created_at->format('d/m/Y H:i') }}</p>
        <p><span class="status">{{ $quote->status->label() }}</span></p>
    </div>

    <table class="section">
        <tr>
            <th colspan="2">Datos del Asegurado</th>
        </tr>
        <tr>
            <td class="label">Nombre completo</td>
            <td>{{ $quote->insured->fullName() }}</td>
        </tr>
        <tr>
            <td class="label">Identificación</td>
            <td>{{ $quote->insured->identification_number }}</td>
        </tr>
        <tr>
            <td class="label">Correo electrónico</td>
            <td>{{ $quote->insured->email }}</td>
        </tr>
        <tr>
            <td class="label">Fecha de nacimiento</td>
            <td>{{ $quote->insured->birth_date->format('d/m/Y') }}</td>
        </tr>
    </table>

    <table class="section">
        <tr>
            <th colspan="2">Datos del Viaje</th>
        </tr>
        <tr>
            <td class="label">Destino</td>
            <td>{{ $quote->destination_country_name }} ({{ $quote->destination_region }})</td>
        </tr>
        <tr>
            <td class="label">Fecha de salida</td>
            <td>{{ $quote->departure_date->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Fecha de regreso</td>
            <td>{{ $quote->return_date->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Duración</td>
            <td>{{ $quote->days }} día(s)</td>
        </tr>
    </table>

    <table class="section">
        <tr>
            <th colspan="2">Detalle de la Cotización</th>
        </tr>
    </table>
    <table class="pricing">
        <tr>
            <td>Tarifa base ({{ $quote->days }} día(s) &times; ${{ number_format($quote->base_rate_per_day, 2) }})
            </td>
            <td style="text-align: right;">${{ number_format($quote->days * $quote->base_rate_per_day, 2) }}</td>
        </tr>
        <tr>
            <td>Recargo por región ({{ $quote->destination_region }} &mdash;
                {{ number_format($quote->surcharge_percentage * 100, 0) }}%)</td>
            <td style="text-align: right;">
                ${{ number_format($quote->days * $quote->base_rate_per_day * $quote->surcharge_percentage, 2) }}</td>
        </tr>
        <tr class="total">
            <td>Total a pagar</td>
            <td style="text-align: right;">${{ number_format($quote->total_amount, 2) }}</td>
        </tr>
    </table>

    <div class="footer">
        Este documento es una cotización generada automáticamente y no representa una póliza contratada,
        a menos que el estado indicado arriba sea "Contratado".
    </div>

</body>

</html>
