<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProductionOrderManagerRecord;
use App\Models\ProductionOrderManagerParty;
use App\Models\ProductionOrderManagerCash;
use App\Models\ProductionOrderManagerCrew;
use App\Models\ProductionOrderManagerSupply;
use App\Models\ProductionOrderManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Production Order Manager', (string) ProductionOrderManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Production Order Manager', (string) ProductionOrderManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live party rows')->color('primary'),            Stat::make('Money · Northhouse', (string) ProductionOrderManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · London', (string) ProductionOrderManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Production Order Manager', (string) ProductionOrderManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northhouse', (string) ProductionOrderManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live diary rows')->color('primary'),
        ];
    }
}
