<?php

namespace App\Filament\Resources\Quotations\Schemas;

use App\Models\Menu;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QuotationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Surat Penawaran')
                    ->columnSpan(['default' => 'full', 'lg' => 'full'])
                    ->columns(2)
                    ->schema([
                        TextInput::make('kota')
                            ->label('Kota')
                            ->required(),

                        DatePicker::make('tanggal_surat')
                            ->label('Tanggal Surat')
                            ->required(),

                        TextInput::make('perihal')
                            ->label('Perihal')
                            ->required(),

                        TextInput::make('perusahaan_tujuan')
                            ->label('Perusahaan Tujuan')
                            ->required(),

                        TextInput::make('cp')
                            ->label('Contact Person')
                            ->required(),

                        TextInput::make('pengirim')
                            ->label('Pengirim')
                            ->required(),

                        TextInput::make('penandatangan_perusahaan')
                            ->label('Perusahaan Penandatangan')
                            ->required(),

                        TextInput::make('penandatangan_nama')
                            ->label('Nama Penandatangan')
                            ->required(),
                    ]),

                Section::make('Jadwal Pesanan')
                    ->columnSpan(['default' => 'full', 'lg' => 'full'])
                    ->schema([
                        Repeater::make('jadwal')
                            ->label('Jadwal')
                            ->addable(true)
                            ->deletable(true)
                            ->defaultItems(1)
                            ->schema([
                                DatePicker::make('tanggal')
                                    ->label('Tanggal')
                                    ->required(),

                                Select::make('menu_id')
                                    ->label('Menu')
                                    ->options(Menu::query()->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                TextInput::make('jumlah')
                                    ->label('Jumlah')
                                    ->numeric()
                                    ->required()
                                    ->default(1),
                            ])
                            ->columns(3),
                    ]),

                Section::make('Ringkasan')
                    ->columnSpan(['default' => 'full', 'lg' => 'full'])
                    ->columns(2)
                    ->schema([
                        TextInput::make('discount_percentage')
                            ->label('Diskon (%)')
                            ->numeric()
                            ->suffix('%')
                            ->default(0),

                        TextInput::make('discount_amount')
                            ->label('Nominal Diskon')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),

                        Placeholder::make('total')
                            ->label('Grand Total')
                            ->columnSpan(['default' => 'full', 'lg' => 'full'])
                            ->content(function ($get): string {
                                $jadwal = $get('jadwal') ?? [];
                                $subtotal = 0;

                                foreach ($jadwal as $j) {
                                    $menu = Menu::find($j['menu_id'] ?? null);
                                    $harga = $menu ? (float) $menu->price : 0;
                                    $subtotal += (float) ($j['jumlah'] ?? 0) * $harga;
                                }

                                $disc = (float) ($get('discount_amount') ?? 0);

                                return 'Rp '.number_format($subtotal - $disc, 0, ',', '.');
                            }),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'sent' => 'Dikirim',
                                'accepted' => 'Diterima',
                                'rejected' => 'Ditolak',
                                'expired' => 'Kadaluarsa',
                            ])
                            ->default('draft')
                            ->required(),
                    ]),
            ]);
    }
}
