<?php

namespace App\Enums;

enum DataSourceType: string
{
    case ListingPortal = 'listing_portal';
    case AgentDirect = 'agent_direct';
    case OwnerDirect = 'owner_direct';
    case OpenStreetMap = 'openstreetmap';
    case PublicStatistics = 'public_statistics';

    public function label(): string
    {
        return match ($this) {
            self::ListingPortal => 'Portal Listing',
            self::AgentDirect => 'Agen Langsung',
            self::OwnerDirect => 'Pemilik Langsung',
            self::OpenStreetMap => 'OpenStreetMap',
            self::PublicStatistics => 'Statistik Publik',
        };
    }
}
