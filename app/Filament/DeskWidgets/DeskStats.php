<?php

namespace App\Filament\DeskWidgets;

use App\Models\DeliveryOrderTrackerRecord;
use App\Models\DeliveryOrderTrackerParty;
use App\Models\DeliveryOrderTrackerCash;
use App\Models\DeliveryOrderTrackerCrew;
use App\Models\DeliveryOrderTrackerSupply;
use App\Models\DeliveryOrderTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Delivery Order Tracker', (string) DeliveryOrderTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Delivery Order Tracker', (string) DeliveryOrderTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanternworks', (string) DeliveryOrderTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) DeliveryOrderTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Delivery Order Tracker', (string) DeliveryOrderTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanternworks', (string) DeliveryOrderTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
