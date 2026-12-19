<div class="container-fluid p-0 show-modal-content detail-modal-content">
    <div class="detail-section">
        <div class="detail-hero">
            <div class="detail-avatar"><i class="fas fa-file-invoice-dollar"></i></div>
            <div>
                <h4 class="mb-1 fw-bold">COTIZACI&Oacute;N #{{ $cotizacion->numero_cotizacion }}</h4>
                <span class="text-muted small">Creada por: {{ $cotizacion->user->name ?? 'Sistema' }}</span>
            </div>
            <div class="ms-auto text-end">
                <div class="badge bg-light text-dark border"><i class="far fa-clock me-1"></i>{{ optional($cotizacion->fecha_hora)->format('d/m/Y H:i A') ?? 'N/A' }}</div>
                @if($cotizacion->vencimiento)
                    <div class="mt-1"><span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="fas fa-calendar-times me-1"></i>Vence: {{ optional($cotizacion->vencimiento)->format('d/m/Y') }}</span></div>
                @endif
            </div>
        </div>
        <div class="detail-section-title"><i class="fas fa-info-circle"></i>Informaci&oacute;n del cliente / proveedor</div>
        <div class="row g-3">
            <div class="col-md-4"><span class="detail-label">Tercero</span><div class="detail-value">
                @if($cotizacion->cliente)
                    <span class="text-primary"><i class="fas fa-user me-1"></i>{{ $cotizacion->cliente->persona->razon_social }}</span><br><small class="text-muted">Cliente ({{ $cotizacion->cliente->persona->numero_documento }})</small>
                @elseif($cotizacion->proveedor)
                    <span class="text-warning"><i class="fas fa-truck me-1"></i>{{ $cotizacion->proveedor->persona->razon_social }}</span><br><small class="text-muted">Proveedor ({{ $cotizacion->proveedor->persona->numero_documento }})</small>
                @else
                    P&uacute;blico general
                @endif
            </div></div>
            <div class="col-md-4"><span class="detail-label">Sucursal</span><div class="detail-value">{{ $cotizacion->almacen->nombre ?? 'N/A' }}</div></div>
            <div class="col-md-4"><span class="detail-label">Estado actual</span><div class="detail-value">
                @php
                    $estadoText = match($cotizacion->estado) {
                        'pendiente' => 'Pendiente',
                        'venta_realizada' => 'Venta realizada',
                        'compra_realizada' => 'Compra realizada',
                        'anulado' => 'Anulado',
                        default => ucfirst($cotizacion->estado)
                    };
                @endphp
                {{ $estadoText }}
            </div></div>
        </div>
    </div>

    @if($cotizacion->nota_personal || $cotizacion->nota_cliente)
        <div class="detail-section">
            <div class="detail-section-title"><i class="fas fa-sticky-note"></i>Notas</div>
            @if($cotizacion->nota_personal)<div class="small mb-2"><strong>Interna:</strong> {{ $cotizacion->nota_personal }}</div>@endif
            @if($cotizacion->nota_cliente)<div class="small"><strong>Cliente:</strong> {{ $cotizacion->nota_cliente }}</div>@endif
        </div>
    @endif

    <div class="detail-section">
        <div class="detail-section-title"><i class="fas fa-list"></i>Detalles de productos</div>
        <div class="detail-table">
            <table class="table table-sm table-hover">
                <thead><tr><th>#</th><th>Producto</th><th class="text-end">Cantidad</th><th class="text-end">Precio unitario</th><th class="text-end">Descuento</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                @foreach($cotizacion->detalles as $index => $detalle)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $detalle->producto->nombre ?? 'N/A' }}</strong><br><small class="text-muted">{{ $detalle->producto->codigo ?? '-' }}</small></td>
                        <td class="text-end">{{ number_format($detalle->cantidad, 2) }}</td>
                        <td class="text-end">Bs. {{ number_format($detalle->precio_unitario, 2) }}</td>
                        <td class="text-end">-{{ number_format($detalle->descuento, 2) }}</td>
                        <td class="text-end fw-bold">Bs. {{ number_format(($detalle->cantidad * $detalle->precio_unitario) - $detalle->descuento, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot><tr><td colspan="5" class="text-end fw-bold">TOTAL COTIZADO:</td><td class="text-end fw-bold text-success">Bs. {{ number_format($cotizacion->total, 2) }}</td></tr></tfoot>
            </table>
        </div>
    </div>

    <div class="text-end small text-muted">Cotizaci&oacute;n generada el {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</div>
</div>
