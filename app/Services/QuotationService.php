<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\PenawaranJadwal;
use App\Models\Quotation;
use Carbon\Carbon;

class QuotationService
{
    public function generateQuotationNumber(): string
    {
        $prefix = 'QT-'.now()->format('Ym');

        $lastQuotation = Quotation::query()
            ->where('quotation_number', 'like', "{$prefix}-%")
            ->latest('id')
            ->first();

        $sequence = $lastQuotation ? ((int) substr($lastQuotation->quotation_number, -3)) + 1 : 1;

        return sprintf('%s-%03d', $prefix, $sequence);
    }

    public function generateNoReferensi(Carbon $tanggal): string
    {
        $romanMap = [
            'M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400,
            'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40,
            'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1,
        ];

        $bulan = (int) $tanggal->month;
        $tahun = (int) $tanggal->year;

        $romawi = '';
        $temp = $bulan;
        foreach ($romanMap as $rom => $val) {
            while ($temp >= $val) {
                $romawi .= $rom;
                $temp -= $val;
            }
        }

        $last = Quotation::query()
            ->whereYear('tanggal_surat', $tahun)
            ->whereMonth('tanggal_surat', $bulan)
            ->orderByDesc('id')
            ->first();

        $urut = $last ? ((int) explode('/', $last->no_referensi)[0]) + 1 : 1;

        return "{$urut}/PNWR/JC/{$romawi}/{$tahun}";
    }

    public function createFromData(array $data): Quotation
    {
        $tanggalSurat = Carbon::parse($data['tanggal_surat']);
        $noReferensi = $this->generateNoReferensi($tanggalSurat);

        $jadwal = $data['jadwal'] ?? [];
        $subtotal = 0;

        foreach ($jadwal as $j) {
            $menu = Menu::find($j['menu_id']);
            $hargaSatuan = $menu ? (float) $menu->price : (float) ($j['harga_satuan'] ?? 0);
            $jumlah = (float) ($j['jumlah'] ?? 0);
            $subtotal += $jumlah * $hargaSatuan;
        }

        $discountPercentage = (int) ($data['discount_percentage'] ?? 0);
        $discountAmount = (float) ($data['discount_amount'] ?? 0);
        $totalAmount = $subtotal - $discountAmount;
        $amountInWords = $this->terbilang($totalAmount) . ' Rupiah';

        $quotation = Quotation::create([
            'no_referensi' => $noReferensi,
            'customer_id' => $data['customer_id'] ?? null,
            'kota' => $data['kota'] ?? null,
            'tanggal_surat' => $data['tanggal_surat'] ?? null,
            'perihal' => $data['perihal'] ?? null,
            'perusahaan_tujuan' => $data['perusahaan_tujuan'] ?? null,
            'cp' => $data['cp'] ?? null,
            'pengirim' => $data['pengirim'] ?? null,
            'penandatangan_perusahaan' => $data['penandatangan_perusahaan'] ?? null,
            'penandatangan_nama' => $data['penandatangan_nama'] ?? null,
            'po_number' => $data['po_number'] ?? null,
            'subtotal' => $subtotal,
            'discount_percentage' => $discountPercentage,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'amount_in_words' => $amountInWords,
            'status' => $data['status'] ?? 'draft',
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($jadwal as $j) {
            $menu = Menu::find($j['menu_id']);
            $hargaSatuan = $menu ? (float) $menu->price : (float) ($j['harga_satuan'] ?? 0);
            $jumlah = (float) ($j['jumlah'] ?? 0);

            PenawaranJadwal::create([
                'penawaran_id' => $quotation->id,
                'menu_id' => $j['menu_id'],
                'tanggal' => $j['tanggal'] ?? null,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $jumlah * $hargaSatuan,
            ]);
        }

        return $quotation;
    }

    public function terbilang(float $number): string
    {
        $number = (int) $number;
        $words = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];

        if ($number < 12) {
            return $words[$number];
        } elseif ($number < 20) {
            return $this->terbilang($number - 10) . ' Belas';
        } elseif ($number < 100) {
            return $this->terbilang(intdiv($number, 10)) . ' Puluh ' . $this->terbilang($number % 10);
        } elseif ($number < 200) {
            return 'Seratus ' . $this->terbilang($number - 100);
        } elseif ($number < 1000) {
            return $this->terbilang(intdiv($number, 100)) . ' Ratus ' . $this->terbilang($number % 100);
        } elseif ($number < 2000) {
            return 'Seribu ' . $this->terbilang($number - 1000);
        } elseif ($number < 1000000) {
            return $this->terbilang(intdiv($number, 1000)) . ' Ribu ' . $this->terbilang($number % 1000);
        } elseif ($number < 1000000000) {
            return $this->terbilang(intdiv($number, 1000000)) . ' Juta ' . $this->terbilang($number % 1000000);
        }

        return (string) $number;
    }
}
