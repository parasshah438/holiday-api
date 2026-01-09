<?php

namespace App\Services;

class HolidayService 
{
    protected $baseUrl = "https://api.11holidays.com/v1/holidays";
    protected $calendarificUrl = "https://calendarific.com/api/v2/holidays";
    protected $googleUrl = "https://www.googleapis.com/calendar/v3/calendars/";
    protected $calendarificApiKey;
    protected $googleApiKey;
   
    public function fetchHolidays(string $country, int $year)
    {
        try {
            $url = $this->baseUrl . "?" . http_build_query([
                'country' => $country,
                'year'    => $year
            ]);

            $ch = curl_init();

            $options = [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'HolidayAPI/1.0',
            ];

            // SSL Settings (Local vs Production)
            if (app()->environment('local')) {
                // Local: skip SSL check to avoid issues
                $options[CURLOPT_SSL_VERIFYPEER] = false;
                $options[CURLOPT_SSL_VERIFYHOST] = false;
            } else {
                // Production: proper SSL verification
                $options[CURLOPT_SSL_VERIFYPEER] = true;
                $options[CURLOPT_SSL_VERIFYHOST] = 2;
                $options[CURLOPT_CAINFO] = public_path('cacert.pem'); // SSL cert
            }

            curl_setopt_array($ch, $options);

            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error    = curl_error($ch);

            curl_close($ch);

            if ($result === false || $error) {
                throw new \Exception("cURL Error: {$error}");
            }

            if ($httpCode !== 200) {
                throw new \Exception("HTTP Error Code: {$httpCode}");
            }

            $data = json_decode($result, true);
            //echo '<pre>'; print_r($data); echo '</pre>'; exit;

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception("JSON Decode Error: " . json_last_error_msg());
            }

            return $data;

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function calendarific_holidays(string $country, int $year)
    {
        try {
            // Get API key from config or environment
            $this->calendarificApiKey = config('services.calendarific.api_key', env('CALENDARIFIC_API_KEY'));
            
            if (!$this->calendarificApiKey) {
                throw new \Exception("Calendarific API key not configured");
            }

            $url = $this->calendarificUrl . "?" . http_build_query([
                'api_key' => $this->calendarificApiKey,
                'country' => $country,
                'year'    => $year
            ]);

            $ch = curl_init();

            $options = [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'HolidayAPI/1.0',
            ];

            // SSL Settings (Local vs Production)
            if (app()->environment('local')) {
                // Local: skip SSL check to avoid issues
                $options[CURLOPT_SSL_VERIFYPEER] = false;
                $options[CURLOPT_SSL_VERIFYHOST] = false;
            } else {
                // Production: proper SSL verification
                $options[CURLOPT_SSL_VERIFYPEER] = true;
                $options[CURLOPT_SSL_VERIFYHOST] = 2;
                $options[CURLOPT_CAINFO] = public_path('cacert.pem'); // SSL cert
            }

            curl_setopt_array($ch, $options);

            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error    = curl_error($ch);

            curl_close($ch);

            if ($result === false || $error) {
                throw new \Exception("cURL Error: {$error}");
            }

            if ($httpCode !== 200) {
                throw new \Exception("HTTP Error Code: {$httpCode}");
            }

            $data = json_decode($result, true);
            //echo '<pre>'; print_r($data); echo '</pre>'; exit;

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception("JSON Decode Error: " . json_last_error_msg());
            }

            // Check if the response has the expected structure
            if (!isset($data['response']['holidays'])) {
                throw new \Exception("Invalid response structure from Calendarific API");
            }

            // Extract holidays from the response
            $holidays = $data['response']['holidays'];
            
            // Transform the data to match the expected format
            $transformedHolidays = [];
            foreach ($holidays as $holiday) {
                $transformedHolidays[] = [
                    'name' => $holiday['name'],
                    'date' => $holiday['date']['iso'],
                    'type' => implode(', ', $holiday['type']),
                    'primary_type' => $holiday['primary_type'] ?? '',
                    'description' => $holiday['description'] ?? '',
                    'country' => $holiday['country']['name'] ?? '',
                    'locations' => $holiday['locations'] ?? '',
                    'states' => $holiday['states'] ?? '',
                    'canonical_url' => $holiday['canonical_url'] ?? ''
                ];
            }

            return $transformedHolidays;

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function google_holidays(string $country, int $year)
    {
        try {
            // Get API key from config or environment
            $this->googleApiKey = config('services.google.api_key', env('GOOGLE_API_KEY'));

            if (!$this->googleApiKey) {
                throw new \Exception("Google API key not configured");
            }

            // Google uses calendar IDs for different countries
            // You'll need to map country codes to Google calendar IDs
            $calendarId = $this->getGoogleCalendarId($country);
            
            if (!$calendarId) {
                throw new \Exception("Google calendar not available for country: {$country}");
            }

            $timeMin = "{$year}-01-01T00:00:00Z";
            $timeMax = ($year + 1) . "-01-01T00:00:00Z";

            $url = $this->googleUrl .$calendarId . "/events?" . http_build_query([
                'key' => $this->googleApiKey,
                'timeMin' => $timeMin,
                'timeMax' => $timeMax,
                'singleEvents' => 'true',
                'orderBy' => 'startTime',
                'maxResults' => 100
            ]);

           
            $ch = curl_init();

            $options = [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'HolidayAPI/1.0',
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                ]
            ];

            // SSL Settings (Local vs Production)
            if (app()->environment('local')) {
                // Local: skip SSL check to avoid issues
                $options[CURLOPT_SSL_VERIFYPEER] = false;
                $options[CURLOPT_SSL_VERIFYHOST] = false;
            } else {
                // Production: proper SSL verification
                $options[CURLOPT_SSL_VERIFYPEER] = true;
                $options[CURLOPT_SSL_VERIFYHOST] = 2;
                $options[CURLOPT_CAINFO] = public_path('cacert.pem'); // SSL cert
            }

            curl_setopt_array($ch, $options);

            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error    = curl_error($ch);

            curl_close($ch);

            if ($result === false || $error) {
                throw new \Exception("cURL Error: {$error}");
            }

            if ($httpCode !== 200) {
                throw new \Exception("HTTP Error Code: {$httpCode}");
            }

            $data = json_decode($result, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception("JSON Decode Error: " . json_last_error_msg());
            }

            // Check if the response has the expected structure
            if (!isset($data['items'])) {
                throw new \Exception("Invalid response structure from Google Calendar API");
            }

            // Return the complete Google Calendar API response
            // This preserves all the original fields for the frontend to display
            return $data['items'];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    private function getGoogleCalendarId($countryCode)
    {
        // Map country codes to Google public holiday calendar IDs
        $calendarMap = [
            'us' => 'en.usa%23holiday@group.v.calendar.google.com',
            'uk' => 'en.uk%23holiday@group.v.calendar.google.com',
            'gb' => 'en.uk%23holiday@group.v.calendar.google.com',
            'ca' => 'en.canadian%23holiday@group.v.calendar.google.com',
            'au' => 'en.australian%23holiday@group.v.calendar.google.com',
            'de' => 'en.german%23holiday@group.v.calendar.google.com',
            'fr' => 'en.french%23holiday@group.v.calendar.google.com',
            'it' => 'en.italian%23holiday@group.v.calendar.google.com',
            'es' => 'en.spain%23holiday@group.v.calendar.google.com',
            'jp' => 'en.japanese%23holiday@group.v.calendar.google.com',
            'in' => 'en.indian%23holiday@group.v.calendar.google.com',
            'br' => 'en.brazilian%23holiday@group.v.calendar.google.com',
            'mx' => 'en.mexican%23holiday@group.v.calendar.google.com',
            'cn' => 'en.china%23holiday@group.v.calendar.google.com',
            'kr' => 'en.south_korea%23holiday@group.v.calendar.google.com',
            'sg' => 'en.singapore%23holiday@group.v.calendar.google.com',
            'my' => 'en.malaysia%23holiday@group.v.calendar.google.com',
            'th' => 'en.th%23holiday@group.v.calendar.google.com',
            'ph' => 'en.philippines%23holiday@group.v.calendar.google.com',
            'id' => 'en.indonesia%23holiday@group.v.calendar.google.com',
            'vn' => 'en.vietnam%23holiday@group.v.calendar.google.com',
            'tw' => 'en.taiwan%23holiday@group.v.calendar.google.com',
            'hk' => 'en.hong_kong%23holiday@group.v.calendar.google.com',
            'nz' => 'en.new_zealand%23holiday@group.v.calendar.google.com',
            'za' => 'en.sa%23holiday@group.v.calendar.google.com',
        ];

        return $calendarMap[strtolower($countryCode)] ?? null;
    }
}
