<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Calibri, Arial, sans-serif;
            font-size: 10pt;
            color: #1e2f2b;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        .banner td {
            background-color: #1e4d43;
            color: #ffffff;
            padding: 12px 14px;
            border: 1px solid #1e4d43;
        }
        .accent-bar td {
            background-color: #68ef3f;
            height: 4px;
            padding: 0;
            border: none;
        }
        .meta td {
            background-color: #eef7ee;
            color: #1e2f2b;
            font-size: 9pt;
            padding: 6px 10px;
            border: 1px solid #c9e2cf;
        }
        thead th {
            background-color: #1e4d43;
            color: #ffffff;
            font-weight: bold;
            font-size: 9.5pt;
            text-align: center;
            vertical-align: middle;
            padding: 9px 8px;
            border: 1px solid #14362f;
        }
        tbody td {
            padding: 7px 8px;
            vertical-align: middle;
            border: 1px solid #cfe0d4;
            font-size: 9.5pt;
        }
        .row-even td {
            background-color: #f4f9f7;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-cell { mso-number-format: '\@'; }
        .badge-waiting {
            background-color: #eef2f0;
            color: #374151;
            font-weight: bold;
        }
        .badge-replying {
            background-color: #fef3c7;
            color: #92400e;
            font-weight: bold;
        }
        .badge-completed {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: bold;
        }
        .footer-note td {
            background-color: #eef7ee;
            font-size: 8.5pt;
            color: #4b5563;
            padding: 6px 10px;
            border: 1px solid #cfe0d4;
        }
    </style>
</head>
<body>
    <table>
        <tr class="banner">
            <td colspan="13" style="text-align:left;">
                <span style="font-size:14pt; font-weight:bold; letter-spacing:0.5px;">KLINIK PRATAMA UNUSA</span><br>
                <span style="font-size:10pt; color:#d1fae5;">Laporan Hasil Skrining Keluhan Pasien</span>
            </td>
        </tr>
        <tr class="accent-bar">
            <td colspan="13"></td>
        </tr>
        <tr class="meta">
            <td colspan="7">
                <strong>Dicetak oleh:</strong> dr. {{ $doctorName }} &nbsp;|&nbsp;
                <strong>Tanggal Cetak:</strong> {{ $generatedAt->format('d M Y, H:i') }} WIB
            </td>
            <td colspan="6" style="text-align:right;">
                <strong>Periode:</strong>
                {{ !empty($filters['from']) ? $filters['from'] : 'Awal' }} s/d {{ !empty($filters['to']) ? $filters['to'] : 'Sekarang' }}
                &nbsp;|&nbsp;
                <strong>Total Data:</strong> {{ $rows->count() }}
            </td>
        </tr>
        <tr><td colspan="13" style="height:8px; border:none;"></td></tr>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Nama Pasien</th>
                <th>NIK</th>
                <th>No. BPJS</th>
                <th>Jenis Kelamin</th>
                <th>Usia</th>
                <th>No. WhatsApp</th>
                <th>Keluhan</th>
                <th>Durasi</th>
                <th>Status</th>
                <th>Dibalas Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                @php
                    $statusClass = match ($row['status']) {
                        'sedang_dibalas' => 'badge-replying',
                        'selesai' => 'badge-completed',
                        default => 'badge-waiting',
                    };
                @endphp
                <tr class="{{ $loop->even ? 'row-even' : '' }}">
                    <td class="text-center">{{ $row['no'] }}</td>
                    <td class="text-center">{{ $row['date'] }}</td>
                    <td class="text-center">{{ $row['time'] }}</td>
                    <td class="text-left" style="font-weight:bold;">{{ $row['name'] }}</td>
                    <td class="text-center text-cell">{{ $row['nik'] }}</td>
                    <td class="text-center text-cell">{{ $row['bpjs'] }}</td>
                    <td class="text-center">{{ $row['gender'] }}</td>
                    <td class="text-center">{{ $row['age'] }}</td>
                    <td class="text-center text-cell">{{ $row['phone'] }}</td>
                    <td class="text-left">{{ $row['complaint'] }}</td>
                    <td class="text-center">{{ $row['duration'] }}</td>
                    <td class="text-center {{ $statusClass }}">{{ $row['status_label'] }}</td>
                    <td class="text-center">{{ $row['replied_by'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="text-center" style="padding:18px; color:#6b7280;">
                        Tidak ada data hasil skrining pasien sesuai filter yang dipilih.
                    </td>
                </tr>
            @endforelse
            <tr class="footer-note">
                <td colspan="13">
                    Dicetak dari Sistem Informasi Manajemen Klinik Pratama UNUSA &mdash; Dokumen ini berisi data laporan hasil skrining pasien.
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
