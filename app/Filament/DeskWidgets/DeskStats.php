<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailGrowthDashboardRecord;
use App\Models\RetailGrowthDashboardParty;
use App\Models\RetailGrowthDashboardCash;
use App\Models\RetailGrowthDashboardCrew;
use App\Models\RetailGrowthDashboardSupply;
use App\Models\RetailGrowthDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Growth Dashboard', (string) RetailGrowthDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Growth Dashboard', (string) RetailGrowthDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Metroworks', (string) RetailGrowthDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) RetailGrowthDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Growth Dashboard', (string) RetailGrowthDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metroworks', (string) RetailGrowthDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
