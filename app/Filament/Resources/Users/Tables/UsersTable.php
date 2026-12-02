<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Tambahkan kolom foto di sini
                ImageColumn::make('foto'),
                    // ->label('Foto')
                    // ->circular() // Membuat foto berbentuk bulat
                    // ->disk('public') // Memastikan mengambil data dari folder storage/public
                    // ->defaultImageUrl(url('/assets/images/default-avatar.png')), // Gambar default jika user tidak punya foto
                
                TextColumn::make('name')->label('nama'),
                TextColumn::make('email')->label('email'),
                TextColumn::make('alamat')->label('alamat'),
                TextColumn::make('nomor_hp')->label('nomor hp'),
                TextColumn::make('jenis_kelamin')->label('jenis kelamin'),
                TextColumn::make('role')->label('role'),
            ])
            ->filters([
                Filter::make('search')
                    ->form([
                        TextInput::make('id')->label('ID'),
                        TextInput::make('name')->label('Nama'),
                        TextInput::make('email')->label('Email'),
                        Select::make('role')->options(['admin' => 'Admin', 'user' => 'User']),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['id'] ?? null, fn ($q, $value) => $q->whereKey($value))
                        ->when($data['name'] ?? null, fn ($q, $value) => $q->where('name', 'like', "%{$value}%"))
                        ->when($data['email'] ?? null, fn ($q, $value) => $q->where('email', 'like', "%{$value}%"))
                        ->when($data['role'] ?? null, fn ($q, $value) => $q->where('role', $value))),
            ])
            ->actions([ // Menggunakan actions() agar tombol Edit & Delete muncul di setiap baris
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                Action::make('export')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('exports.download', ['type' => 'users']))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}