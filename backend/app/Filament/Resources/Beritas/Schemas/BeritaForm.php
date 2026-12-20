<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Isi berita')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Judul')
                                ->placeholder('Contoh: Apa Saja Makanan Khas Nusantara?')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                                    if (blank($get('slug'))) {
                                        $set('slug', Str::slug((string) $state));
                                    }
                                }),

                            TextInput::make('slug')
                                ->label('Alamat berita')
                                ->prefix('/berita/')
                                ->helperText('Terisi otomatis dari judul. Boleh diubah.')
                                ->maxLength(255)
                                ->unique(ignoreRecord: true),

                            Textarea::make('ringkasan')
                                ->label('Ringkasan')
                                ->helperText('Tampil di kartu berita. Cukup 1–2 kalimat.')
                                ->required()
                                ->rows(3)
                                ->maxLength(500),

                            Textarea::make('isi')
                                ->label('Isi berita')
                                ->helperText('Tekan Enter dua kali untuk membuat paragraf baru.')
                                ->required()
                                ->rows(14),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Publikasi')
                        ->icon('heroicon-o-rocket-launch')
                        ->schema([
                            Toggle::make('is_terbit')
                                ->label('Terbitkan')
                                ->default(true),

                            Toggle::make('is_utama')
                                ->label('Berita utama')
                                ->helperText('Tampil besar di Home dan halaman Berita.'),

                            DateTimePicker::make('diterbitkan_pada')
                                ->label('Tanggal terbit')
                                ->default(now())
                                ->native(false)
                                ->seconds(false),
                        ]),

                    Section::make('Gambar')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            FileUpload::make('gambar')
                                ->label('Gambar berita')
                                ->image()
                                ->disk('public')
                                ->directory('berita')
                                ->visibility('public')
                                ->maxSize(5120)
                                ->imageEditor()
                                ->automaticallyResizeImagesMode('contain')
                                ->automaticallyResizeImagesToWidth('1600')
                                ->automaticallyResizeImagesToHeight('1600'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}