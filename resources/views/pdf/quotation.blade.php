<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Penawaran Harga</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px 20px;
            padding: 0;
        }

        .page-break {
            page-break-after: always;
        }

        .as {
            text-align: right;
            margin: 0;
            font-size: 10px;
        }

        .container {
            padding: 6px;
            border: double 3px black;
        }

        .table-top {
            border-collapse: collapse;
            border-spacing: 0;
            width: 100%;
        }

        td {
            font-size: 10px;
            height: 25px;
        }

        .titik-dua {
            width: 10px;
        }

        .table-excel,
        .table-count {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-family: Arial, sans-serif;
        }

        .table-excel td {
            border: 1px solid black;
            font-size: 11px;
            height: 15px;
        }

        .table-excel th {
            padding: 10px;
            border: 1px solid black;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
        }

        .table-count td {
            font-size: 11px;
            height: 15px;
        }
    </style>
</head>
<body>
    <div class="page-break">
        <p class="as">Surat Penawaran Harga</p>
        <div class="container">
            <table class="table-top" border="0" style="width: 100%;">
                <tr>
                    <td style="width: 50%; vertical-align: top; padding-right: 20px;">
                        <table border="0" style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 90px;"><strong>Kepada</strong></td>
                                <td class="titik-dua">:</td>
                                <td><strong>{{ $quotation->customer?->name ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td style="vertical-align: top;"><strong>Alamat</strong></td>
                                <td class="titik-dua" style="vertical-align: top;">:</td>
                                <td style="vertical-align: top;">{{ $quotation->customer?->address ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kota</strong></td>
                                <td class="titik-dua">:</td>
                                <td>{{ $quotation->customer?->city ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Telepon</strong></td>
                                <td class="titik-dua">:</td>
                                <td>{{ $quotation->customer?->phone ?? '-' }}</td>
                            </tr>
                        </table>
                    </td>

                    <td style="width: 50%; vertical-align: top; padding-left: 20px;">
                        <table border="0" style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 150px;"><strong>No. Surat Penawaran</strong></td>
                                <td class="titik-dua">:</td>
                                <td style="width: 150px; text-align: center;">{{ $quotation->quotation_number }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal</strong></td>
                                <td class="titik-dua">:</td>
                                <td style="text-align: center;">{{
                                    $quotation->quotation_date
                                        ? \Carbon\Carbon::parse($quotation->quotation_date)->translatedFormat('l, d M Y')
                                        : '-'
                                }}</td>
                            </tr>
                            <tr>
                                <td><strong>Berlaku Hingga</strong></td>
                                <td class="titik-dua">:</td>
                                <td style="text-align: center;">{{
                                    $quotation->valid_until
                                        ? \Carbon\Carbon::parse($quotation->valid_until)->translatedFormat('d M Y')
                                        : '-'
                                }}</td>
                            </tr>
                            <tr>
                                <td><strong>No. PO</strong></td>
                                <td class="titik-dua">:</td>
                                <td style="text-align: center;">{{ $quotation->po_number ?? '-' }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <table class="table-excel">
                <thead>
                    <tr>
                        <th>DESCRIPTION</th>
                        <th>QUANTITY</th>
                        <th>UNIT PRICE</th>
                        <th>AMOUNT RP</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $TOTAL_ROWS = 12;
                        $items = $quotation->items;
                        $dataCount = count($items);
                    @endphp

                    @for ($i = 0; $i < $TOTAL_ROWS; $i++)
                        @if ($i < $dataCount)
                            @php $item = $items[$i]; @endphp
                            <tr>
                                <td style="padding-left: 5px;">{{ $item->name }}</td>
                                <td style="text-align: center;">{{ $item->quantity }}</td>
                                <td style="text-align: right; padding-right: 5px;">{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td style="text-align: right; padding-right: 5px;">{{ number_format($item->quantity * $item->unit_price, 0, ',', '.') }}</td>
                            </tr>
                        @else
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                        @endif
                    @endfor
                </tbody>
            </table>
            <table class="table-count" border="0">
                <tr>
                    <td style="width: 80%; vertical-align: top; padding-right: 20px;">
                        <table border="0" style="width: 100%; border-collapse: collapse;">
                            @if (filled($quotation->notes))
                                <tr>
                                    <td style="width: 90px;"><strong>Catatan</strong></td>
                                    <td class="titik-dua">:</td>
                                    <td>{{ $quotation->notes }}</td>
                                </tr>
                            @endif
                        </table>
                    </td>

                    <td style="width: 20%; vertical-align: top; padding-left: 20px;">
                        <table border="0" style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 150px; text-align: right;">SUB TOTAL</td>
                                <td class="titik-dua">:</td>
                                <td style="width: 150px; padding: 0;">
                                    <table style="width: 100%; border-collapse: collapse; border: 1px solid black;">
                                        <tr>
                                            <td style="text-align: left; border: none;">RP</td>
                                            <td style="text-align: right; border: none;">{{ number_format($quotation->subtotal ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style="height: 2px;"></td>
                            </tr>
                            <tr>
                                <td style="width: 150px; text-align: right;">DISC (%)</td>
                                <td class="titik-dua">:</td>
                                <td style="width: 150px; padding: 0;">
                                    <table style="width: 100%; border-collapse: collapse; border: 1px solid black;">
                                        <tr>
                                            <td style="text-align: left; border: none;">RP</td>
                                            <td style="text-align: right; border: none;">{{ number_format($quotation->discount_percentage ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style="height: 2px;"></td>
                            </tr>
                            <tr>
                                <td style="width: 150px; text-align: right;"></td>
                                <td class="titik-dua"></td>
                                <td style="width: 150px; padding: 0;">
                                    <table style="width: 100%; border-collapse: collapse; border: 1.5px solid black;">
                                        <tr>
                                            <td style="text-align: left; border: none;">RP</td>
                                            <td style="text-align: right; border: none;"><strong>{{ number_format($quotation->total_amount ?? 0, 0, ',', '.') }}</strong></td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <table border="0" style="width: 100%; border-collapse: collapse; margin-top: 30px;">
                <tr>
                    <td style="width: 60%; vertical-align: top;">
                        <table border="0" style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 50px; vertical-align: top; font-size: 11px; padding-top: 15px;">Says :</td>
                                <td style="padding: 15px 20px; border: 2px solid black; font-size: 11px; text-align: center; font-weight: bold;">
                                    {{ $quotation->amount_in_words ?? '-' }}
                                </td>
                                <td style="width: 40px;">&nbsp;</td>
                            </tr>
                        </table>
                    </td>

                    <td style="width: 40%; vertical-align: top; text-align: center;">
                        <table border="0" style="width: 100%; border-collapse: collapse; text-align: center;">
                            <tr>
                                <td style="font-size: 11px; height: 10px;">
                                    @php
                                        $city = $company->city ?? '-';
                                        $now = \Carbon\Carbon::now()->format('d M Y');
                                        echo $city.', '.$now;
                                    @endphp
                                </td>
                            </tr>
                            <tr>
                                <td style="font-size: 11px; height: 10px; font-weight: bold; padding-bottom: 75px;">{{
                                    \Illuminate\Support\Str::upper($company->name ?? '-')
                                }}</td>
                            </tr>
                            <tr>
                                <td style="font-size: 11px; font-weight: bold; text-decoration: underline;">{{
                                    $company->director_name ?? '-'
                                }}</td>
                            </tr>
                            <tr>
                                <td style="font-size: 11px; color: #333;">Direktur</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <table style="width: 100%;">
                <tr>
                    <td style="border: 2px solid black; text-align: center;">Terima kasih atas kepercayaan Anda</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
