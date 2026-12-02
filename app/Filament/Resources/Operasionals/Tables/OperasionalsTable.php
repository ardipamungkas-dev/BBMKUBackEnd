<?php

namespace App\Filament\Resources\Operasionals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class OperasionalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('kendaraan.id')
                    ->searchable(),
                TextColumn::make('foto_kendaraan')
                    ->searchable(),
                TextColumn::make('foto_stnk')
                    ->searchable(),
                TextColumn::make('tanggal_operasional')
                    ->date()
                    ->sortable(),
                TextColumn::make('jarak_tempuh')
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
                        TextInput::make('nama_kendaraan')->label('Nama kendaraan'),
                        TextInput::make('tujuan')->label('Tujuan'),
                        DatePicker::make('tanggal_dari')->label('Tanggal dari'),
                        DatePicker::make('tanggal_sampai')->label('Tanggal sampai'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['id'] ?? null, fn ($q, $value) => $q->whereKey($value))
                        ->when($data['nama_kendaraan'] ?? null, fn ($q, $value) => $q->whereHas('kendaraan', fn ($k) => $k->where('nama_kendaraan', 'like', "%{$value}%")))
                        ->when($data['tujuan'] ?? null, fn ($q, $value) => $q->where('tujuan', 'like', "%{$value}%"))
                        ->when($data['tanggal_dari'] ?? null, fn ($q, $value) => $q->whereDate('tanggal_operasional', '>=', $value))
                        ->when($data['tanggal_sampai'] ?? null, fn ($q, $value) => $q->whereDate('tanggal_operasional', '<=', $value))),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                Action::make('export')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('exports.download', ['type' => 'operasionals']))
                    ->openUrlInNewTab(),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
