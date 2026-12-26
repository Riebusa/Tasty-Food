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
                // ===== Kolom kiri: isi berita =====
                Group::make([
                    Section::make('Isi berita')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Judul')
                                ->placeholder('Contoh: Mengenal Batagor, Jajanan Khas Bandung')
                                ->helperText('Judul wajib diisi, termasuk untuk draf.')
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
                                ->helperText('Tampil di kartu berita (1–2 kalimat). Wajib saat diterbitkan, boleh kosong untuk draf.')
                                ->required(fn (Get $get): bool => (bool) $get('is_terbit'))
                                ->rows(3)
                                ->maxLength(500),

                            Textarea::make('isi')
                                ->label('Isi berita')
                                ->helperText('Tekan Enter dua kali untuk membuat paragraf baru. Wajib saat diterbitkan, boleh kosong untuk draf.')
                                ->required(fn (Get $get): bool => (bool) $get('is_terbit'))
                                ->rows(14),
                        ]),
                ])->columnSpan(['lg' => 2]),

                // ===== Kolom kanan: publikasi, headline, gambar =====
                Group::make([
                    Section::make('Publikasi')
                        ->icon('heroicon-o-rocket-launch')
                        ->schema([
                            Toggle::make('is_terbit')
                                ->label('Terbitkan')
                                ->helperText('Matikan untuk menyimpan sebagai draf (tidak tampil di website).')
                                ->default(true)
                                ->live(),

                            DateTimePicker::make('diterbitkan_pada')
                                ->label('Tanggal terbit')
                                ->helperText('Isi tanggal mendatang untuk menjadwalkan: berita tampil otomatis saat tanggalnya tiba.')
                                ->default(now())
                                ->native(false)
                                ->seconds(false),
                        ]),

                    Section::make('Headline')
                        ->icon('heroicon-o-star')
                        ->description('Berita yang tampil besar di Home dan halaman Berita.')
                        ->schema([
                            Toggle::make('is_utama')
                                ->label('Jadikan headline')
                                ->helperText('Hanya satu berita yang bisa jadi headline. Memilih ini otomatis melepas headline sebelumnya.')
                                ->live()
                                ->afterStateUpdated(function (bool $state, Set $set): void {
                                    // Headline harus terbit agar tampil di website
                                    if ($state) {
                                        $set('is_terbit', true);
                                    }
                                }),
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