<?php

namespace App\Filament\DeskWidgets;

use App\Models\DriverTrackerFoodRecord;
use App\Models\DriverTrackerFoodParty;
use App\Models\DriverTrackerFoodCash;
use App\Models\DriverTrackerFoodCrew;
use App\Models\DriverTrackerFoodSupply;
use App\Models\DriverTrackerFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Driver Tracker Food', (string) DriverTrackerFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Driver Tracker Food', (string) DriverTrackerFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Crowndesk', (string) DriverTrackerFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) DriverTrackerFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Driver Tracker Food', (string) DriverTrackerFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Crowndesk', (string) DriverTrackerFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
