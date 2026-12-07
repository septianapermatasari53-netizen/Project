<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Proyek IT</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #212529;
            margin: 20px;
        }
        .header {
            border-bottom: 3px solid #dc3545;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            color: #dc3545;
            font-size: 18px;
        }
        .meta {
            font-size: 10px;
            color: #6c757d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #dc3545;
            color: #ffffff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .text-end {
            text-align: right;
        }
        .total-row td {
            font-weight: bold;
            background-color: #f1f3f5;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Proyek IT</h2>
        <div class="meta">Dicetak pada: {{ $printedAt }} | Total Data: {{ $projects->count() }} Proyek</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 22%;">Nama Proyek</th>
                <th style="width: 18%;">Unit Bisnis</th>
                <th style="width: 15%;" class="text-end">Anggaran</th>
                <th style="width: 13%;">Tanggal Mulai</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 15%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $index => $project)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $project->name }}</td>
                    <td>{{ $project->business_unit }}</td>
                    <td class="text-end">Rp {{ number_format($project->budget, 0, ',', '.') }}</td>
                    <td>{{ $project->start_date }}</td>
                    <td>{{ $project->status }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($project->description, 90) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 16px;">Belum ada data proyek.</td>
                </tr>
            @endforelse
            @if ($projects->count() > 0)
                <tr class="total-row">
                    <td colspan="3" class="text-end">Total Anggaran</td>
                    <td class="text-end">Rp {{ number_format($totalBudget, 0, ',', '.') }}</td>
                    <td colspan="3"></td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>