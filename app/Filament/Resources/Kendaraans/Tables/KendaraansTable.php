<?php

namespace App\Filament\Resources\Kendaraans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class KendaraansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_kendaraan')
                    ->searchable(),
                TextColumn::make('nama_kendaraan')
                    ->searchable(),
                TextColumn::make('jenis_kendaraan')
                    ->badge(),
                TextColumn::make('merek_kendaraan')
                    ->searchable(),
                TextColumn::make('seri_model')
                    ->searchable(),
                TextColumn::make('plat_nomor')
                    ->searchable(),
                TextColumn::make('nomor_rangka')
                    ->searchable(),
                TextColumn::make('tahun_perakitan')
                    ->searchable(),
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
                        DatePicker::make('created_from')->label('Dibuat dari'),
                        DatePicker::make('created_until')->label('Dibuat sampai'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['id'] ?? null, fn ($q, $value) => $q->whereKey($value))
                        ->when($data['nama_kendaraan'] ?? null, fn ($q, $value) => $q->where('nama_kendaraan', 'like', "%{$value}%"))
                        ->when($data['created_from'] ?? null, fn ($q, $value) => $q->whereDate('created_at', '>=', $value))
                        ->when($data['created_until'] ?? null, fn ($q, $value) => $q->whereDate('created_at', '<=', $value))),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                Action::make('export')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('exports.download', ['type' => 'kendaraans']))
                    ->openUrlInNewTab(),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
