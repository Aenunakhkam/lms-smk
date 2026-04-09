<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Ujian - {{ $exam->title }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; color: #666; }
        
        .info { margin-bottom: 20px; }
        .info table { width: 100%; }
        .info td { padding: 3px 0; font-size: 14px; }
        .info .label { font-bold: true; width: 150px; }
        
        table.results { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.results th, table.results td { border: 1px solid #ccc; padding: 8px; text-align: left; font-size: 12px; }
        table.results th { bg-color: #f5f5f5; font-weight: bold; text-transform: uppercase; }
        table.results tr:nth-child(even) { background-color: #fafafa; }
        
        .footer { margin-top: 30px; font-size: 10px; color: #999; text-align: right; }
        
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #1e3a8a; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Klik untuk Cetak / Simpan ke PDF</button>
    </div>

    <div class="header">
        <h1>Laporan Hasil Ujian CBT</h1>
        <p>Sistem Informasi Manajemen Sekolah Terpadu (Si-MATA)</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td class="label"><b>Nama Ujian</b></td>
                <td>: {{ $exam->title }}</td>
                <td class="label"><b>Mata Pelajaran</b></td>
                <td>: {{ $exam->questionBank->subject->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label"><b>Waktu Ujian</b></td>
                <td>: {{ $exam->start_time?->format('d/m/Y H:i') }}</td>
                <td class="label"><b>Guru Pengampu</b></td>
                <td>: {{ $exam->user->name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <table class="results">
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">No</th>
                <th>Nama Peserta</th>
                <th style="width: 100px;">NISN</th>
                <th style="width: 100px;">Kelas</th>
                <th style="width: 80px; text-align: center;">Status</th>
                <th style="width: 60px; text-align: center;">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sessions as $i => $session)
            <tr>
                <td style="text-align: center;">{{ $i + 1 }}</td>
                <td>{{ $session->student->name ?? '-' }}</td>
                <td>{{ $session->student->nisn ?? '-' }}</td>
                <td>{{ $session->student->classRoom->name ?? '-' }}</td>
                <td style="text-align: center;">{{ $session->status === 'finished' ? 'Selesai' : 'Sedang' }}</td>
                <td style="text-align: center;"><b>{{ $session->score !== null ? number_format($session->score, 0) : '-' }}</b></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
