<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CaféStock — Stock log</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 4px 0; }
        .meta { margin: 0 0 10px 0; color: #555; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background: #f0f0f0; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <h1>CaféStock — Stock log</h1>

    <p class="meta">
        Filter:
        @if(request()->filled('ingredient_id') || request()->filled('type'))
            @if(request()->filled('ingredient_id'))
                Ingredient: {{ \App\Models\Ingredient::find(request('ingredient_id'))?->name ?? request('ingredient_id') }}
            @endif
            @if(request()->filled('type'))
                Type: {{ request('type') }}
            @endif
        @else
            None (all records)
        @endif
        <br>
        Generated: {{ now()->format('d M Y, H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Ingredient</th>
                <th>Type</th>
                <th class="num">Amount</th>
                <th>Reason</th>
                <th>Recorded</th>
                <th>By</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->ingredient->name ?? '-' }}</td>
                    <td>{{ $record->type }}</td>
                    <td class="num">{{ $record->type === 'In' ? '+' : '-' }}{{ $record->amount + 0 }} {{ $record->ingredient->unit ?? '' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $record->reason)) }}</td>
                    <td>{{ $record->recorded_at->format('d M Y, H:i') }}</td>
                    <td>{{ $record->user->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>