<?php

namespace App\Filament\Resources\Galeris\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class GalerisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    ImageColumn::make('gambar')
                        ->label('Foto')
                        ->disk('public')
                        ->imageWidth('100%')
                        ->imageHeight(180),

                    TextColumn::make('judul')
                        ->label('Judul')
                        ->weight(FontWeight::Bold)
                        ->searchable()
                        ->limit(30)
                        ->placeholder('Tanpa judul'),

                    Split::make([
                        TextColumn::make('is_slider')
                            ->badge()
                            ->color('success')
                            ->formatStateUsing(fn ($state) => $state ? 'Slider' : null)
                            ->grow(false),

                        TextColumn::make('is_home')
                            ->badge()
                            ->color('info')
                            ->formatStateUsing(fn ($state) => $state ? 'Home' : null)
                            ->grow(false),
                    ]),

                    TextColumn::make('urutan')
                        ->prefix('Urutan: ')
                        ->color('gray'),
                ])->space(2),
            ])
            ->contentGrid([
                'sm' => 2,
                'md' => 3,
                'xl' => 4,
            ])
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->paginationPageOptions([12, 24, 48])
            ->defaultPaginationPageOption(12)
            ->filters([
                TernaryFilter::make('is_slider')->label('Tampil di slider'),
                TernaryFilter::make('is_home')->label('Tampil di Home'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}