<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Builds the ['labels' => [...], 'values' => [...]] arrays consumed by <x-chart>.
 */
class AppointmentCharts
{
    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    /**
     * Appointments per month for the last $months months (current month included).
     * Months with no appointments are kept as zero so the time axis has no holes.
     *
     * @param  iterable  $scheduledDates  scheduled_at values (Carbon instances or date strings)
     */
    public static function monthly(iterable $scheduledDates, int $months = 6): array
    {
        $counts = collect($scheduledDates)
            ->filter()
            ->countBy(fn ($date) => Carbon::parse($date)->format('Y-m'));

        $labels = [];
        $values = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $labels[] = $month->locale(app()->getLocale())->translatedFormat('M Y');
            $values[] = (int) $counts->get($month->format('Y-m'), 0);
        }

        return compact('labels', 'values');
    }

    /**
     * Appointments per status, always in the same order, zero-filled.
     *
     * @param  iterable  $countsByStatus  e.g. ['pending' => 3, 'confirmed' => 7]
     */
    public static function byStatus(iterable $countsByStatus): array
    {
        $counts = collect($countsByStatus);

        return [
            'labels' => array_map(fn ($status) => __(ucfirst($status)), self::STATUSES),
            'values' => array_map(fn ($status) => (int) $counts->get($status, 0), self::STATUSES),
        ];
    }

    /**
     * Parts of a whole for a donut: biggest first, at most $max slices.
     * Anything beyond that is folded into a single "Other" slice.
     *
     * @param  iterable  $countsByName  e.g. ['Orthodontics' => 12, 'Surgery' => 5]
     */
    public static function share(iterable $countsByName, int $max = 4): array
    {
        $counts = collect($countsByName)->map(fn ($count) => (int) $count)->filter()->sortDesc();

        $top = $counts->take($max);
        $rest = $counts->skip($max)->sum();

        $labels = $top->keys()->map(fn ($name) => (string) $name)->all();
        $values = $top->values()->all();

        if ($rest > 0) {
            $labels[] = __('Other');
            $values[] = $rest;
        }

        return compact('labels', 'values');
    }
}
