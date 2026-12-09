<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $order->po_number }}</title>
    <style>
        @page { size: A4 portrait; margin: 16mm 14mm; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .head { width: 100%; border-bottom: 2px solid #222; padding-bottom: 8px; margin-bottom: 14px; }
        .head td { vertical-align: top; border: none; padding: 0; }
        .cafe { font-size: 18px; font-weight: bold; margin: 0 0 2px 0; }
        .cafe-sub { color: #666; font-size: 9px; }
        .doc-title { font-size: 14px; font-weight: bold; text-align: right; margin: 0 0 4px 0; }
        .doc-meta { text-align: right; color: #444; line-height: 1.5; }

        .draft {
            display: inline-block;
            border: 2px solid #c00;
            color: #c00;
            font-weight: bold;
            letter-spacing: 2px;
            padding: 2px 8px;
            margin-bottom: 6px;
        }

        h2 {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #555;
            margin: 14px 0 4px 0;
        }

        table { width: 100%; border-collapse: collapse; }
        .items thead { display: table-header-group; }
        .items tr { page-break-inside: avoid; }
        .items th, .items td {
            border: 1px solid #bbb;
            padding: 5px 6px;
            text-align: left;
            vertical-align: top;
        }
        .items th { background: #f0f0f0; }
        .num { text-align: right; }
        .muted { color: #777; }

        .notes { border: 1px solid #bbb; padding: 6px 8px; min-height: 14px; }

        .sign { width: 100%; margin-top: 26px; }
        .sign td { border: none; padding: 0 10px 0 0; vertical-align: bottom; }
        .line { border-bottom: 1px solid #444; height: 26px; }
        .sign-label { color: #555; padding-top: 3px; }
        .box { border: 1px solid #444; height: 60px; }
    </style>
</head>
<body>

    <table class="head">
        <tr>
            <td>
                <div class="cafe">CaféStock</div>
                <div class="cafe-sub">Café &amp; kitchen supplies &middot; 12 Jalan Kopi, Kuala Lumpur &middot; hello@cafestock.test</div>
            </td>
            <td>
                @if ($order->statusIs('Draft'))
                    <div class="doc-title"><span class="draft">DRAFT</span></div>
                @else
                    <div class="doc-title">PURCHASE ORDER</div>
                @endif

                <div class="doc-meta">
                    <strong>{{ $order->po_number }}</strong><br>
                    Date: {{ $order->created_at->format('d M Y') }}<br>
                    Status: {{ $order->status }}
                </div>
            </td>
        </tr>
    </table>

    <h2>Supplier</h2>
    <div>
        <strong>{{ $order->supplier->name ?? '-' }}</strong><br>
        @if ($order->supplier?->contact_person)
            Attn: {{ $order->supplier->contact_person }}<br>
        @endif
        @if ($order->supplier?->phone)
            Tel: {{ $order->supplier->phone }}<br>
        @endif
        @if ($order->supplier?->email)
            {{ $order->supplier->email }}
        @endif
    </div>

    <h2>Items to supply</h2>
    <table class="items">
        <thead>
            <tr>
                <th style="width: 6%">#</th>
                <th>Ingredient</th>
                <th style="width: 12%">Unit</th>
                <th class="num" style="width: 16%">Qty ordered</th>
                <th class="num" style="width: 16%">Qty received</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($order->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->ingredient->name ?? '-' }}</td>
                <td>{{ $item->ingredient->unit ?? '-' }}</td>
                <td class="num">{{ (float) $item->quantity_ordered }}</td>
                <td class="num">
                    {{ $item->quantity_received !== null ? (float) $item->quantity_received : '' }}
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="muted">No items on this order.</td></tr>
        @endforelse
        </tbody>
    </table>

    <h2>Notes</h2>
    <div class="notes">{{ $order->notes ?: '—' }}</div>

    <table class="sign">
        <tr>
            <td style="width: 48%">
                <div class="line">
                    {{ $order->creator->name ?? '—' }}
                </div>
                <div class="sign-label">
                    Prepared by
                    @if ($order->created_at)
                        &middot; {{ $order->created_at->format('d M Y, g:ia') }}
                    @endif
                </div>
            </td>
            <td style="width: 48%">
                <div class="line">
                    {{ $order->approver->name ?? '—' }}
                </div>
                <div class="sign-label">
                    Approved by
                    @if ($order->approved_at)
                        &middot; {{ $order->approved_at->format('d M Y, g:ia') }}
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <h2>Goods received in good order</h2>
    <table class="sign">
        <tr>
            <td style="width: 62%">
                <div class="box"></div>
                <div class="sign-label">Signature &amp; name of person receiving</div>
            </td>
            <td style="width: 30%">
                <div class="box"></div>
                <div class="sign-label">Date &amp; company stamp</div>
            </td>
        </tr>
    </table>

</body>
</html>