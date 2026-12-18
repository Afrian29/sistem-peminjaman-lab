<?php

namespace App\Enums;

enum RoleEnum: string
{
    case ADMIN = 'Admin';
    case ASISTEN_LAB = 'Asisten Lab';
    case MAHASISWA = 'Mahasiswa';
    case KETUA_TINGKAT = 'Ketua Tingkat';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Admin',
            self::ASISTEN_LAB => 'Aslab',
            self::MAHASISWA => 'Mahasiswa',
            self::KETUA_TINGKAT => 'Keting',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ADMIN => 'text-bg-danger',
            self::ASISTEN_LAB => 'text-bg-success',
            self::MAHASISWA => 'text-bg-secondary',
            self::KETUA_TINGKAT => 'text-bg-primary',
        };
    }
}