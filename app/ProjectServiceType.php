<?php

namespace App;

enum ProjectServiceType: string
{
    case Building = 'gedung';
    case Factory = 'pabrik';
    case Renovation = 'renovasi';
    case DesignBuild = 'design-build';
    case Infrastructure = 'infrastruktur';
    case Interior = 'interior';

    public function label(): string
    {
        return match ($this) {
            self::Building => 'Pembangunan Gedung (High-rise / Komersial)',
            self::Factory => 'Pembangunan Pabrik & Gudang Logistik',
            self::Renovation => 'Renovasi Bangunan & Retrofitting Struktur',
            self::DesignBuild => 'Design & Build (EPC Terintegrasi)',
            self::Infrastructure => 'Infrastruktur & Pekerjaan Tanah (Civil Works)',
            self::Interior => 'Interior & Eksterior Fit-Out Premium',
        };
    }
}
