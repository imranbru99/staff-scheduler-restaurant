<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffSchedulerRestaurantRecord;
use App\Models\StaffSchedulerRestaurantParty;
use App\Models\StaffSchedulerRestaurantCash;
use App\Models\StaffSchedulerRestaurantCrew;
use App\Models\StaffSchedulerRestaurantSupply;
use App\Models\StaffSchedulerRestaurantDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Scheduler Restaurant', (string) StaffSchedulerRestaurantRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Scheduler Restaurant', (string) StaffSchedulerRestaurantParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live party rows')->color('primary'),            Stat::make('Money · Marrowworks', (string) StaffSchedulerRestaurantCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Hanoi', (string) StaffSchedulerRestaurantCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Scheduler Restaurant', (string) StaffSchedulerRestaurantSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Marrowworks', (string) StaffSchedulerRestaurantDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live diary rows')->color('primary'),
        ];
    }
}
