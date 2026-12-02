<?php

namespace App\Filament\Resources\Riwayats\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;

class RiwayatsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('file_struk')
                    ->searchable(),
                TextColumn::make('jenis_bbm')
                    ->badge(),
                TextColumn::make('jumlah_liter')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('harga_perliter')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('harga_total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('tanggal_upload_struk')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('operasional_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('search')
                    ->form([
                        TextInput::make('id')->label('ID'),
                        TextInput::make('operasional_id')->label('ID operasional'),
                        Select::make('jenis_bbm')->options(['premium' => 'Premium', 'pertalite' => 'Pertalite', 'pertamax' => 'Pertamax']),
                        DatePicker::make('tanggal_dari')->label('Tanggal dari'),
                        DatePicker::make('tanggal_sampai')->label('Tanggal sampai'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['id'] ?? null, fn ($q, $value) => $q->whereKey($value))
                        ->when($data['operasional_id'] ?? null, fn ($q, $value) => $q->where('operasional_id', $value))
                        ->when($data['jenis_bbm'] ?? null, fn ($q, $value) => $q->where('jenis_bbm', $value))
                        ->when($data['tanggal_dari'] ?? null, fn ($q, $value) => $q->whereDate('tanggal_upload_struk', '>=', $value))
                        ->when($data['tanggal_sampai'] ?? null, fn ($q, $value) => $q->whereDate('tanggal_upload_struk', '<=', $value))),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                Action::make('export')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('exports.download', ['type' => 'riwayats']))
                    ->openUrlInNewTab(),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
