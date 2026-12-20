<?php

namespace App\Filament\Resources\Pesans\Pages;

use App\Filament\Resources\Pesans\PesanResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPesan extends EditRecord
{
    protected static string $resource = PesanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('balas')
                ->label('Balas lewat email')
                ->icon('heroicon-o-paper-airplane')
                ->url(fn (): string => 'mailto:'.$this->getRecord()->email.'?subject='.rawurlencode('Re: '.$this->getRecord()->subject))
                ->openUrlInNewTab(),

            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (! $this->getRecord()->sudah_dibaca) {
            $this->getRecord()->update(['sudah_dibaca' => true]);
        }

        $data['sudah_dibaca'] = true;

        return $data;
    }
}