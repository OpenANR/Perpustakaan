<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use App\Models\Category;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Kategori', Category::count())
                ->description('Kategori buku terdaftar')
                ->descriptionIcon(Heroicon::OutlinedTag)
                ->color('info'),
            Stat::make('Total Buku', Book::count())
                ->description('Keseluruhan koleksi buku')
                ->descriptionIcon(Heroicon::OutlinedBookOpen)
                ->color('success'),
            Stat::make('Buku Tersedia', Book::where('status', 'tersedia')->count())
                ->description('Buku yang siap dipinjam')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success'),
            Stat::make('Buku Dipinjam', Book::where('status', 'dipinjam')->count())
                ->description('Buku yang sedang dipinjam')
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->color('danger'),
        ];
    }
}
