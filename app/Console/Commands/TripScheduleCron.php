<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\v3\V3TourPackage;
use App\Models\v3\V3PackageSchedule;
use \Carbon\Carbon;
use \Carbon\CarbonPeriod;

class TripScheduleCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:trip-schedule-cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Buat Jadwal Trip Otomatis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tourPackages = V3TourPackage::with('tourPackageSchedules')->select('id')->where('status','active')->get();

        $startDate    = \Carbon\Carbon::now()->startOfWeek();
        $endDate      = \Carbon\Carbon::now()->startOfWeek()->addWeeks(2);
        $period       = \Carbon\CarbonPeriod::create($startDate, $endDate);
        $durationDays = 1;

        foreach ($tourPackages as $tourPackage) {
            // Ambil relasi yang tersedia (sesuaikan 'tourPackageSchedules' jika nama relasi di model memang itu)
            $rawSchedules = $tourPackage->tourPackageSchedules ?? $tourPackage->tourPackageSchedule ?? collect();
            $schedules    = collect($rawSchedules instanceof \Illuminate\Support\Collection || is_iterable($rawSchedules)
                ? $rawSchedules
                : [$rawSchedules]
            )->filter();

            foreach ($period as $departureCarbon) {
                $departureDate = $departureCarbon->copy()->format('Y-m-d');
                $returnDate    = $departureCarbon->copy()->addDays($durationDays)->format('Y-m-d');

                $alreadyExists = $schedules->contains(function ($schedule) use ($departureDate, $returnDate) {
                    $dep = $schedule->departure_date instanceof \Carbon\CarbonInterface
                        ? $schedule->departure_date->format('Y-m-d')
                        : \Carbon\Carbon::parse($schedule->departure_date)->format('Y-m-d');

                    $ret = $schedule->return_date instanceof \Carbon\CarbonInterface
                        ? $schedule->return_date->format('Y-m-d')
                        : \Carbon\Carbon::parse($schedule->return_date)->format('Y-m-d');

                    return $dep === $departureDate && $ret === $returnDate;
                });

                if (! $alreadyExists) {
                    V3PackageSchedule::create([
                        'v3_tour_package_id' => $tourPackage->id,
                        'departure_date'     => $departureDate,
                        'return_date'        => $returnDate,
                        'quota_total'        => 250
                    ]);
                }
            }
        }

    //     $msg = 'Test msg using laravel task scheduling';
    //    \Log::info($msg);
    }
}
