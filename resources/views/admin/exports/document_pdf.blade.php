@php
    $document = $compra ?? ($venta ?? $cotizacion);
    $isCompra = isset($compra);
    $isVenta = isset($venta);
    $isCotizacion = isset($cotizacion);
    $documentTitle = $isCompra ? 'NOTA DE COMPRA' : ($isVenta ? 'NOTA DE VENTA' : 'COTIZACIÓN');
    $documentNumber = $isCompra
        ? $compra->numero_comprobante
        : ($isVenta
            ? $venta->numero_comprobante
            : $cotizacion->numero_cotizacion);
    $party = $isCompra
        ? $compra->proveedor->persona ?? null
        : ($isVenta
            ? $venta->cliente->persona ?? null
            : ($cotizacion->cliente->persona ?? null ?:
            $cotizacion->proveedor->persona ?? null));
    $details = $document->detalles ?? collect();
    $date = $document->fecha_hora ? \Carbon\Carbon::parse($document->fecha_hora) : now();
    $logoRelativePath = 'assets/img/maradoors-logo.png';
    $logoCandidates = array_filter([
        public_path($logoRelativePath),
        isset($_SERVER['DOCUMENT_ROOT']) ? rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $logoRelativePath : null,
        isset($_SERVER['DOCUMENT_ROOT']) ? rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . $logoRelativePath : null,
        base_path('../public_html/' . $logoRelativePath),
        base_path('public_html/' . $logoRelativePath),
    ]);
    $logoPath = collect($logoCandidates)->first(fn ($path) => is_file($path));
    $logoSrc = $logoPath ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
    $subtotal = $details->sum(function ($detail) use ($isCompra, $isCotizacion) {
        $price = $isCompra
            ? $detail->precio_compra
            : ($isCotizacion
                ? $detail->precio_unitario
                : $detail->precio_venta);
        return $detail->cantidad * $price - ($detail->descuento ?? 0);
    });
@endphp
<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $documentTitle }} #{{ $documentNumber }}</title>
    <style>
        @page {
            size: letter portrait;
            margin: 1cm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Mismo diseño original; solo se agrandaron las letras (antes 9px, ahora 12px) */
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #222;
            line-height: 1.3;
        }

        .container {
            border: 1px solid #ccc;
            padding: 12px;
            border-radius: 4px;
        }

        .header {
            display: table;
            width: 100%;
            border-bottom: 2px solid #333;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .header-left {
            display: table-cell;
            width: 55%;
            vertical-align: top;
        }

        .header-right {
            display: table-cell;
            width: 45%;
            text-align: right;
            vertical-align: top;
        }

        .logo {
            width: 190px;
            height: auto;
        }

        .company-info {
            font-size: 10.5px;
            color: #555;
            margin-top: 3px;
        }

        .doc-title {
            font-size: 16px;
            font-weight: bold;
            color: #1a1a1a;
        }

        .doc-number {
            font-size: 18px;
            font-weight: bold;
            color: #1a1a1a;
        }

        .doc-date {
            font-size: 10.5px;
            color: #666;
        }

        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }

        .info-grid .row {
            display: table-row;
        }

        .info-grid .cell {
            display: table-cell;
            padding: 3px 8px 3px 0;
            vertical-align: top;
        }

        .info-grid .cell:last-child {
            padding-right: 0;
        }

        .label {
            font-size: 9.5px;
            font-weight: bold;
            color: #666;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 1px;
        }

        .value {
            font-size: 13px;
            color: #000;
        }

        .value-small {
            font-size: 11px;
            color: #555;
        }

        .datos {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }

        .datos-col {
            display: table-cell;
            width: 33.33%;
            vertical-align: top;
            padding-right: 10px;
        }

        .datos-col:last-child {
            padding-right: 0;
        }

        .dato {
            font-size: 12.5px;
            color: #000;
            padding: 2px 0;
        }

        .dato b {
            color: #555;
        }

        .notes {
            margin-bottom: 6px;
            padding: 4px 6px;
            background: #f8f9fa;
            border-radius: 3px;
            font-size: 11px;
            color: #555;
            font-style: italic;
        }

        .notes-label {
            font-size: 9.5px;
            font-weight: bold;
            color: #666;
            text-transform: uppercase;
            font-style: normal;
        }

        .table-wrap {
            margin-top: 6px;
        }

        .table-details {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .table-details thead {
            display: table-header-group;
        }

        .table-details tr {
            page-break-inside: avoid;
        }

        .table-details th {
            background: #f5f5f5;
            border-bottom: 2px solid #ccc;
            padding: 4px 5px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .table-details td {
            border-bottom: 1px solid #eee;
            padding: 4px 5px;
        }

        .table-details tbody tr:last-child td {
            border-bottom: none;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totales {
            margin-top: 5px;
            padding-top: 5px;
            border-top: 2px solid #ddd;
            text-align: right;
            font-size: 12px;
            page-break-inside: avoid;
        }

        .total-final {
            font-size: 17px;
            font-weight: bold;
            color: #1a1a1a;
            margin-top: 2px;
        }

        .firma-row {
            display: table;
            width: 86%;
            margin-top: 18px;
            page-break-inside: avoid;
        }

        .firma-cell {
            display: table-cell;
            width: 45%;
            text-align: center;
            vertical-align: bottom;
        }

        .firma-cell.middle {
            width: 10%;
        }

        .firma-line {
            border-top: 1.5px solid #000;
            padding-top: 4px;
            margin: 0 28px;
            font-size: 9px;
            color: #555;
        }

        .footer {
            font-size: 9px;
            color: #999;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 6px;
            margin-top: 10px;
        }

        .footer strong {
            color: #666;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
            @if($logoSrc)
                <img class="logo" src="{{ $logoSrc }}" alt="">
            @endif
                <div class="company-info">Ballivian entre 13 y 14 - Telf: 71190122</div>
            </div>
            <div class="header-right">
                <div class="doc-title">{{ $documentTitle }}</div>
                <div class="doc-number">Nro: {{ $documentNumber }}</div>
                <div class="doc-date">{{ $date->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        @php
            $numDoc = trim((string) ($party->numero_documento ?? ''));
            $docTexto = ($numDoc !== '' && $numDoc !== '0')
                ? trim(($party->tipo_documento ?? '') . ': ' . $numDoc, ': ')
                : 'Sin documento';
        @endphp
        <div class="datos">
            <div class="datos-col">
                <div class="dato"><b>{{ $isCompra ? 'Proveedor' : ($isVenta ? 'Cliente' : 'Dirigido a') }}:</b>
                    {{ $party->razon_social ?? 'N/A' }}</div>
                <div class="dato"><b>Documento:</b> {{ $docTexto }}</div>
            </div>
            <div class="datos-col">
                <div class="dato"><b>Tel&#233;fono:</b> {{ $party->telefono ?? 'N/A' }}</div>
                <div class="dato"><b>Sucursal:</b> {{ $document->almacen->nombre ?? 'N/A' }}</div>
            </div>
            <div class="datos-col">
                <div class="dato"><b>Registrado por:</b> {{ $document->user->name ?? 'Sistema' }}</div>
                @if ($isCotizacion)
                    <div class="dato"><b>Vencimiento:</b>
                        {{ $cotizacion->vencimiento ? \Carbon\Carbon::parse($cotizacion->vencimiento)->format('d/m/Y') : 'N/A' }}
                    </div>
                @endif
            </div>
        </div>


@if (($document->nota_personal ?? null) || ($document->nota_cliente ?? null))
            <div class="notes"><span class="notes-label">Notas:</span>
                {{ $document->nota_personal ?? $document->nota_cliente }}</div>
        @endif

        <div class="table-wrap">
            <table class="table-details">
                <thead>
                    <tr>
                        <th style="width:5%;" class="text-center">#</th>
                        <th style="width:37%;">Producto</th>
                        <th style="width:10%;" class="text-right">Cant.</th>
                        <th style="width:16%;" class="text-right">{{ $isCompra ? 'P. Compra' : 'P. Unit.' }}</th>
                        @if ($isCompra)
                        <th style="width:16%;" class="text-right">P. Venta</th>@else<th style="width:16%;"
                                class="text-right">Descuento</th>
                        @endif
                        <th style="width:16%;" class="text-right">
                            Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($details as $index => $detail)
                        @php
                            $price = $isCompra ? $detail->precio_compra : ($isCotizacion ? $detail->precio_unitario : $detail->precio_venta);
                            $lineTotal = $detail->cantidad * $price - ($detail->descuento ?? 0);
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $detail->producto->nombre ?? 'N/A' }} <span
                                    style="color:#999;font-size:9px;">({{ $detail->producto->codigo ?? '-' }})</span>
                            </td>
                            <td class="text-right">{{ number_format($detail->cantidad, 2) }}</td>
                            <td class="text-right">Bs. {{ number_format($price, 2) }}</td>
                            @if ($isCompra)
                            <td class="text-right">Bs. {{ number_format($detail->precio_venta ?? 0, 2) }}</td>@else
                                <td class="text-right">Bs. {{ number_format($detail->descuento ?? 0, 2) }}</td>
                            @endif
                            <td class="text-right">Bs. {{ number_format($lineTotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="totales">
            <div>Subtotal productos: Bs. {{ number_format($subtotal, 2) }}</div>
            @if ($isCompra && ($compra->costo_transporte ?? 0) > 0)
                <div style="color:#888;">Transporte: Bs. {{ number_format($compra->costo_transporte, 2) }}</div>
            @endif
            @if ($isVenta)
                <div style="color:#888;">Pagado: Bs. {{ number_format($venta->monto_pagado ?? 0, 2) }}</div>
                <div style="color:#888;">Saldo: Bs. {{ number_format($venta->saldo ?? 0, 2) }}</div>
            @endif
            <div class="total-final">TOTAL: Bs. {{ number_format($document->total, 2) }}</div>
        </div>

        @if (!$isCotizacion)
            <div class="firma-row">
                <div class="firma-cell">
                    <div class="firma-line">ENTREGUE CONFORME</div>
                </div>
                <div class="firma-cell middle"></div>
                <div class="firma-cell">
                    <div class="firma-line">RECIBÍ CONFORME</div>
                </div>
            </div>
        @endif
        <div class="footer"><strong>{{ $documentTitle }}</strong> · Generado por
            {{ $document->user->name ?? 'Sistema' }} ·
            {{ now()->format('d/m/Y H:i:s') }}<br>{{ $isCotizacion ? 'Esta cotización no constituye una factura legal ni reserva de stock.' : 'Documento generado por MARA-DOORS.' }}
        </div>
    </div>
</body>

</html>
