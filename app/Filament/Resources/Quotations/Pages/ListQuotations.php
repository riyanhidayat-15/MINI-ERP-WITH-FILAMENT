<?php

namespace App\Filament\Resources\Quotations\Pages;

use App\Filament\Resources\Quotations\QuotationResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListQuotations extends ListRecords
{
    protected static string $resource = QuotationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label('Buat Surat Penawaran')
                ->icon('heroicon-o-plus')
                ->color('success')
            ->url(QuotationResource::getUrl('create')),
        ];
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}
