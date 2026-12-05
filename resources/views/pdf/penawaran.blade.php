<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Penawaran</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 2cm;
        }

        body {
            font-family: 'DejaVu Sans', 'Times New Roman', serif;
            font-size: 11pt;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }

        .no-break {
            page-break-inside: avoid;
        }

        .header-right {
            text-align: right;
            margin-bottom: 20px;
            font-size: 11pt;
        }

        .penerima {
            margin-bottom: 20px;
            font-size: 11pt;
        }

        .penerima p {
            margin: 2px 0;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .info-table td {
            border: none;
            padding: 2px 0;
            font-size: 11pt;
            vertical-align: top;
        }

        .label-col {
            width: 100px;
        }

        .colon-col {
            width: 10px;
        }

        .salaman {
            margin-bottom: 10px;
            font-size: 11pt;
        }

        .paragraf {
            margin-bottom: 20px;
            text-align: justify;
            font-size: 11pt;
        }

        .jadwal-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .jadwal-table th,
        .jadwal-table td {
            border: 0.5px solid #000;
            padding: 4px 6px;
            font-size: 10pt;
            vertical-align: top;
        }

        .jadwal-table th {
            background: #eaeaea;
            text-align: center;
            font-weight: bold;
        }

        .jadwal-table .text-center {
            text-align: center;
        }

        .jadwal-table .text-right {
            text-align: right;
        }

        .jadwal-table .grand-total {
            font-weight: bold;
            border-top: 1px solid #000;
        }

        .judul-snack {
            font-size: 12pt;
            font-weight: bold;
            text-align: center;
            margin: 20px 0 10px 0;
        }

        .keterangan {
            margin-bottom: 20px;
            font-size: 11pt;
        }

        .keterangan ol {
            margin: 5px 0 0 20px;
            padding: 0;
        }

        .keterangan li {
            margin-bottom: 3px;
        }

        .penutup {
            margin-bottom: 30px;
            text-align: justify;
            font-size: 11pt;
        }

        .ttd {
            text-align: right;
            margin-top: 40px;
            font-size: 11pt;
            page-break-inside: avoid;
        }

        .ttd p {
            margin: 2px 0;
            text-align: center;
        }

        .ttd .nama {
            margin-top: 40px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Kanan atas: kota, tanggal -->
    <div class="header-right">
        {{
            $penawaran->kota
                .', '
                .\Carbon\Carbon::parse($penawaran->tanggal_surat)->translatedFormat('d F Y')
        }}
    </div>

    <!-- Blok penerima rata kiri -->
    <div class="penerima no-break">
        <p>Kepada Yth,</p>
        <p><strong>{{ strtoupper($penawaran->perusahaan_tujuan) }}</strong></p>
        <p>Di Tempat</p>
    </div>

    <!-- Tabel info tanpa border -->
    <table class="info-table">
        <tr>
            <td class="label-col">Reff No</td>
            <td class="colon-col">:</td>
            <td>{{ $penawaran->no_referensi }}</td>
        </tr>
        <tr>
            <td class="label-col">Perihal</td>
            <td class="colon-col">:</td>
            <td>{{ $penawaran->perihal }}</td>
        </tr>
        <tr>
            <td class="label-col">Cp</td>
            <td class="colon-col">:</td>
            <td>{{ $penawaran->cp }}</td>
        </tr>
    </table>

    <!-- Salaman -->
    <div class="salaman">Dengan Hormat,</div>

    <!-- Paragraf pembuka -->
    <div class="paragraf">
        Bersama surat ini, kami {{ $penawaran->pengirim }}, ingin mengajukan penawaran harga Snack Box. Dengan komposisi sebagai berikut:
    </div>

    <!-- Tabel jadwal -->
    <table class="jadwal-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th class="text-center" style="width: 110px;">Tgl</th>
                <th>Nama Snack</th>
                <th class="text-center" style="width: 70px;">Jumlah</th>
                <th class="text-center" style="width: 60px;">Satuan</th>
                <th class="text-right" style="width: 110px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $grandTotal = 0;
                $jadwalByDate = $penawaran->jadwal->groupBy('tanggal');
                $menusUsed = [];
            @endphp

            @foreach ($jadwalByDate as $tanggal => $items)
                @php
                    $dateFormatted = \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y');
                    $dateTotal = 0;
                @endphp

                @foreach ($items as $item)
                    @php
                        $menusUsed[$item->menu_id] = $item->menu;
                        $dateTotal += (float) $item->subtotal;
                        $grandTotal += (float) $item->subtotal;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->first ? $no++ : '' }}</td>
                        <td class="text-center">{{ $loop->first ? $dateFormatted : '' }}</td>
                        <td>
                            @if ($loop->first)
                                - {{ $item->menu->name }}
                            @else
                                <br>- {{ $item->menu->name }}
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($loop->first)
                                - {{ $item->jumlah }}
                            @else
                                <br>- {{ $item->jumlah }}
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($loop->first)
                                {{ $item->menu?->unit ?? 'Pcs' }}
                            @else
                                <br>{{ $item->menu?->unit ?? 'Pcs' }}
                            @endif
                        </td>
                        <td class="text-right">
                            @if ($loop->first)
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            @else
                                <br>Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="5" class="text-right">Subtotal {{ $dateFormatted }}</td>
                    <td class="text-right">Rp {{ number_format($dateTotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach

            <tr class="grand-total">
                <td colspan="5" class="text-right">Grand Total</td>
                <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Judul dan keterangan harga -->
    <div class="judul-snack">Snack Box</div>

    <div class="keterangan">
        <p>Keterangan:</p>
        <ol>
            @php
                $noKet = 1;
            @endphp
            @foreach ($menusUsed as $menu)
                <li>Harga {{ $menu->name }}/{{ $menu->unit ?? 'Pcs' }} Rp. {{ number_format($menu->price, 0, ',', '.') }},-</li>
            @endforeach
        </ol>
    </div>

    <!-- Penutup -->
    <div class="penutup">
        Demikian surat penawaran harga ini kami buat, atas perhatian dan kerja samanya kami ucapkan terima kasih.
    </div>

    <!-- TTD kanan bawah -->
    <div class="ttd">
        <p>Hormat Kami,</p>
        <p>{{ $penawaran->penandatangan_perusahaan }}</p>
        <p style="height: 80px;"></p>
        <p class="nama">{{ $penawaran->penandatangan_nama }}</p>
    </div>
</body>
</html>
