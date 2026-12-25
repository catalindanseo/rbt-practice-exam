<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ExamResource;
use App\Filament\Resources\QuestionReportResource;
use App\Filament\Resources\QuestionResource;
use Filament\Resources\Resource;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NavigationCards extends BaseWidget
{
    protected function getStats(): array
    {
        $resources = [
            ExamResource::class,
            QuestionResource::class,
            QuestionReportResource::class,
        ];

        return array_map(function ($resource) {
            /** @var Resource $resource */
            return Stat::make($resource::getNavigationBadge(), $resource::getLabel())
                ->icon($resource::getNavigationIcon())
                ->url($resource::getUrl());
        }, $resources);
    }
}
