<?php

namespace App\Filament\DeskWidgets;

use App\Models\DeliveryRoutePlannerRecord;
use App\Models\DeliveryRoutePlannerParty;
use App\Models\DeliveryRoutePlannerCash;
use App\Models\DeliveryRoutePlannerCrew;
use App\Models\DeliveryRoutePlannerSupply;
use App\Models\DeliveryRoutePlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Delivery Route Planner', (string) DeliveryRoutePlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Delivery Route Planner', (string) DeliveryRoutePlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Beacondesk', (string) DeliveryRoutePlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) DeliveryRoutePlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Delivery Route Planner', (string) DeliveryRoutePlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beacondesk', (string) DeliveryRoutePlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
