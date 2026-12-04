<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: sans-serif; font-size: 9pt; color: #1f2937; }
    .head { border-bottom: 2px solid #1F3864; padding-bottom: 6px; margin-bottom: 10px; }
    .head h1 { margin: 0; font-size: 16pt; color: #1F3864; }
    .head p { margin: 3px 0 0; font-size: 8.5pt; color: #6b7280; }
    table { width: 100%; border-collapse: collapse; }
    thead th {
        background: #1F3864; color: #ffffff; font-size: 8.5pt; font-weight: bold;
        padding: 6px 5px; text-align: left;
    }
    thead th.num { text-align: right; }
    td { padding: 4px 5px; border-bottom: 0.5px solid #d9d9d9; vertical-align: middle; }
    tr.alt td { background: #F2F6FC; }
    td.num { text-align: right; white-space: nowrap; }
    td.photo { width: 46px; text-align: center; }
    td.photo img { width: 40px; height: 40px; }
    .nophoto { font-size: 6.5pt; color: #a6a6a6; font-style: italic; }
    tr.total td { background: #DDE5F2; font-weight: bold; border-top: 1.5px solid #1F3864; }
</style>
</head>
<body>
    <div class="head">
        <h1>{{ $title }}</h1>
        <p>{{ $subtitle }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 16mm;">Foto</th>
                @foreach($columns as $col)
                    <th class="{{ in_array($col['type'] ?? 'text', ['money', 'qty']) ? 'num' : '' }}">{{ $col['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $n => $row)
                <tr class="{{ $n % 2 ? 'alt' : '' }}">
                    <td class="photo" style="width: 16mm;">
                        @if($row['image'])
                            <img src="{{ $row['image'] }}" style="height: 12mm; max-width: 15mm;">
                        @else
                            <span class="nophoto">Sin foto</span>
                        @endif
                    </td>
                    @foreach($row['cells'] as $i => $cell)
                        <td class="{{ in_array($columns[$i]['type'] ?? 'text', ['money', 'qty']) ? 'num' : '' }}">{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 1 }}" style="text-align:center; color:#6b7280; padding:14px;">No hay registros con los filtros seleccionados.</td></tr>
            @endforelse
            @if($total_cells)
                <tr class="total">
                    <td></td>
                    @foreach($total_cells as $i => $cell)
                        <td class="{{ $cell !== '' ? 'num' : '' }}">{{ $i == 0 && $cell === '' ? 'TOTAL' : $cell }}</td>
                    @endforeach
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
