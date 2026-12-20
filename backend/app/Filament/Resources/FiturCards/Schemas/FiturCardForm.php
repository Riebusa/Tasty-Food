<?php

namespace App\Filament\Resources\FiturCards\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FiturCardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->label('Nama menu')
                    ->required()
                    ->maxLength(255),

                TextInput::make('urutan')
                    ->label('Urutan')
                    ->helperText('Angka kecil tampil lebih dulu di deretan menu.')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),

                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                FileUpload::make('gambar')
                    ->label('Gambar menu (disarankan PNG transparan, persegi)')
                    ->helperText('Menu bisa ditambah sebanyak mungkin. Di halaman Home tampil sebagai deretan yang bisa digeser ke samping.')
                    ->image()
                    ->disk('public')
                    ->directory('fitur')
                    ->visibility('public')
                    ->maxSize(3072)
                    ->columnSpanFull(),
            ]);
    }
}