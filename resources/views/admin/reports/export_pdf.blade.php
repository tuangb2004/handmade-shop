<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo hMADE</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        h1 { text-align: center; color: #4CAF50; }
        h2 { margin-top: 30px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: center; }
        th { background: #4CAF50; color: #fff; }
        .footer { margin-top: 30px; font-size: 12px; text-align: center; color: #666; }
    </style>
</head>
<body>
    <h1>hMADE - Báo cáo doanh thu</h1>

    @foreach($reports as $key => $report)
        <h2>{{ $report['title'] }}</h2>
        <table>
            <thead>
                <tr>
                    @foreach($report['headers'] as $h)
                        <th>{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($report['rows'] as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td>{{ is_numeric($cell) ? number_format($cell,0,',','.') : $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="footer">
        Xuất lúc {{ now()->format('H:i d/m/Y') }} - hMADE
    </div>
</body>
</html>
