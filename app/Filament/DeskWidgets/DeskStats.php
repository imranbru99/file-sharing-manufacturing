<?php

namespace App\Filament\DeskWidgets;

use App\Models\FileSharingManufacturingRecord;
use App\Models\FileSharingManufacturingParty;
use App\Models\FileSharingManufacturingCash;
use App\Models\FileSharingManufacturingCrew;
use App\Models\FileSharingManufacturingSupply;
use App\Models\FileSharingManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('File Sharing Manufacturing', (string) FileSharingManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · File Sharing Manufacturing', (string) FileSharingManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live party rows')->color('primary'),            Stat::make('Money · Umberhouse', (string) FileSharingManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · London', (string) FileSharingManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · File Sharing Manufacturing', (string) FileSharingManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Umberhouse', (string) FileSharingManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live diary rows')->color('primary'),
        ];
    }
}
