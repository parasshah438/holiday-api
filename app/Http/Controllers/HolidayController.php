<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Services\HolidayService;

class HolidayController extends Controller
{
    public function index(Request $request)
    {
        return view('holidays.index');
    }

    public function fetch(HolidayService $holidayService)
    {
        $country = request('country');
        $year = request('year');

        $cacheKey = "holidays_{$country}_{$year}";

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($holidayService, $country, $year) {
            return $holidayService->fetchHolidays($country, $year);
        });
    }

    public function calendarific_index(Request $request){
        return view('holidays.calendarific_index');
    }

    public function calendarific_fetch(HolidayService $holidayService)
    {
        $country = request('country');
        $year = request('year');

        $cacheKey = "holidays_{$country}_{$year}";

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($holidayService, $country, $year) {
            return $holidayService->calendarific_holidays($country, $year);
        });
    }

    public function google_index(Request $request){
        return view('holidays.google_index');
    }

    public function google_fetch(HolidayService $holidayService)
    {
        $country = request('country');
        $year = request('year');

        $cacheKey = "google_holidays_{$country}_{$year}";

       // return Cache::remember($cacheKey, now()->addHours(24), function () use ($holidayService, $country, $year) {
            return $holidayService->google_holidays($country, $year);
       // });
    }
}
