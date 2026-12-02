<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailPayrollRecord;
use App\Models\RetailPayrollParty;
use App\Models\RetailPayrollCash;
use App\Models\RetailPayrollCrew;
use App\Models\RetailPayrollSupply;
use App\Models\RetailPayrollDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Payroll', (string) RetailPayrollRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Payroll', (string) RetailPayrollParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarrylane', (string) RetailPayrollCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Hanoi', (string) RetailPayrollCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Payroll', (string) RetailPayrollSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarrylane', (string) RetailPayrollDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live diary rows')->color('primary'),
        ];
    }
}
