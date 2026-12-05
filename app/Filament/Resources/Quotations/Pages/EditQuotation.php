<?php

namespace App\Filament\Resources\Quotations\Pages;

use App\Filament\Resources\Quotations\QuotationResource;
use App\Models\Quotation;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditQuotation extends EditRecord
{
    protected static string $resource = QuotationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->visible(fn (): bool => $this->getRecord() instanceof Quotation)
                ->action(function (): void {
                    $record = $this->getRecord();

                    if (! $record instanceof Quotation) {
                        return;
                    }

                    $missing = $this->missingPdfFields($record);

                    if (! empty($missing)) {
                        Notification::make()
                            ->title('Belum bisa download PDF')
                            ->body('Field berikut masih kosong: '.implode(', ', $missing))
                            ->danger()
                            ->send();

                        return;
                    }

                    $this->js("window.open('".route('quotation.pdf', $record)."', '_blank')");
                }),
            DeleteAction::make(),
        ];
    }

    protected function missingPdfFields(Quotation $record): array
    {
        $missing = [];

        $requiredFields = [
            'kota' => 'Kota',
            'tanggal_surat' => 'Tanggal Surat',
            'perihal' => 'Perihal',
            'perusahaan_tujuan' => 'Perusahaan Tujuan',
            'cp' => 'Contact Person',
            'pengirim' => 'Pengirim',
            'penandatangan_perusahaan' => 'Perusahaan Penandatangan',
            'penandatangan_nama' => 'Nama Penandatangan',
        ];

        foreach ($requiredFields as $field => $label) {
            if (blank($record->$field)) {
                $missing[] = $label;
            }
        }

        if ($record->jadwal->isEmpty()) {
            $missing[] = 'Jadwal Menu';
        }

        if (blank($record->total_amount)) {
            $missing[] = 'Grand Total';
        }

        return array_values(array_unique($missing));
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}
