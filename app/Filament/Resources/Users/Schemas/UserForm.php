<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->placeholder('Ardi Pamungkas')->label('Nama User')->autocapitalize('words')->required(),
                TextInput::make('email')->placeholder('ardi@gmail.com')->label('Email')->email()->required(),
                TextInput::make('password')->label('Kata Sandi')->placeholder('********')->password()->required(),
                Textarea::make('alamat')->label('Alamat')->placeholder('Jalan Sukaraja')->required(),
                TextInput::make('nomor_hp')->label('Nomor HP')->placeholder('081996947657')->required(),
                Radio::make('jenis_kelamin')
                    ->options([
                        'laki-laki' => 'Laki-laki',
                        'perempuan' => 'Perempuan',
                    ])->label('Jenis Kelamin')->required(),
                Select::make('role')
                    ->options([
                        'deliveryman' => 'Kurir',
                    ])->label('Role User')->required(),
                FileUpload::make('foto') // Sesuaikan 'foto' dengan nama field di database Anda
                    ->label('Foto Profil')
                    ->image() // Memastikan hanya file gambar yang boleh diupload
                    ->directory('user-photos') // Folder penyimpanan di storage/app/public
                    ->avatar() // Menampilkan preview berbentuk lingkaran kecil (opsional)
                    ->imageEditor(), // Memungkinkan admin memotong gambar (opsional)
                    // Tampilan preview bulat mirip mockup user
            ]);
    }
}
