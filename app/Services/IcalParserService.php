<?php

namespace App\Services;

use App\Models\CachedEvent;
use App\Models\IcalSource;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IcalParserService
{
    public function syncAll(): array
    {
        $results = [];
        foreach (IcalSource::where('is_active', true)->get() as $source) {
            $results[$source->id] = $this->sync($source);
        }
        return $results;
    }

    public function sync(IcalSource $source): array
    {
        try {
            $raw    = $this->fetchIcal($source->ical_url);
            $events = $this->parse($raw, $source);

            $source->events()->delete();

            $count = 0;
            foreach ($events as $event) {
                CachedEvent::create(array_merge($event, ['ical_source_id' => $source->id]));
                $count++;
            }

            $source->update(['last_synced_at' => now()]);

            return ['success' => true, 'count' => $count];

        } catch (\Throwable $e) {
            Log::error("iCal sync failed for source {$source->id}: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    private function fetchIcal(string $url): string
    {
        if (str_starts_with($url, 'file://')) {
            $path = str_replace('file://', '', $url);
            if (!file_exists($path)) {
                throw new \RuntimeException("Local file not found: {$path}");
            }
            return file_get_contents($path);
        }

        $host = parse_url($url, PHP_URL_HOST);
        if (in_array($host, ['localhost', '127.0.0.1', '::1'])) {
            $urlPath   = parse_url($url, PHP_URL_PATH);
            $localPath = public_path(ltrim($urlPath, '/'));
            if (!file_exists($localPath)) {
                throw new \RuntimeException("Local file not found at: {$localPath}");
            }
            return file_get_contents($localPath);
        }

        try {
            $response = Http::withOptions([
                'verify'          => false,
                'allow_redirects' => true,
                'timeout'         => 20,
            ])->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; StaySync/1.0)',
            ])->get($url);

            if (!$response->successful()) {
                throw new \RuntimeException("HTTP {$response->status()} fetching iCal URL: {$url}");
            }

            $body = $response->body();

            if (!str_contains($body, 'BEGIN:VCALENDAR')) {
                throw new \RuntimeException("Not valid iCal content. Got: " . substr($body, 0, 200));
            }

            return $body;

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            throw new \RuntimeException("Could not connect to URL: " . $e->getMessage());
        }
    }

    public function parse(string $raw, IcalSource $source): array
    {
        $events = [];

        $raw = preg_replace("/\r\n[ \t]/", '', $raw);
        $raw = preg_replace("/\n[ \t]/", '', $raw);
        $raw = str_replace("\r\n", "\n", $raw);
        $raw = str_replace("\r", "\n", $raw);

        $lines = explode("\n", $raw);

        $calendarTimezone = 'UTC';
        foreach ($lines as $line) {
            $line = trim($line);
            if (str_starts_with($line, 'X-WR-TIMEZONE:')) {
                $calendarTimezone = trim(explode(':', $line, 2)[1]);
                break;
            }
        }

        $inEvent = false;
        $current = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;

            if ($line === 'BEGIN:VEVENT') {
                $inEvent = true;
                $current = [];
                continue;
            }

            if ($line === 'END:VEVENT') {
                $inEvent = false;
                $event = $this->processEvent($current, $source, $calendarTimezone);
                if ($event) {
                    $events[] = $event;
                }
                continue;
            }

            if ($inEvent && str_contains($line, ':')) {
                [$rawKey, $value] = explode(':', $line, 2);

                $keyParts = explode(';', $rawKey);
                $key      = strtoupper(trim($keyParts[0]));

                foreach ($keyParts as $part) {
                    if (str_starts_with(strtoupper(trim($part)), 'TZID=')) {
                        $current['_TZID'] = trim(explode('=', $part, 2)[1]);
                    }
                }

                $value = $this->decodeValue(trim($value));

                if (!isset($current[$key])) {
                    $current[$key] = $value;
                }
            }
        }

        return $events;
    }

    private function decodeValue(string $value): string
    {
        $value = str_replace('\\n',  "\n", $value);
        $value = str_replace('\\N',  "\n", $value);
        $value = str_replace('\\,',  ',',  $value);
        $value = str_replace('\\;',  ';',  $value);
        $value = str_replace('\\\\', '\\', $value);
        return $value;
    }

    private function processEvent(array $data, IcalSource $source, string $calendarTimezone = 'UTC'): ?array
    {
        $status = strtoupper($data['STATUS'] ?? 'CONFIRMED');
        if ($status === 'CANCELLED') return null;

        $summary = trim($data['SUMMARY'] ?? '');
        if ($summary === '') return null;

        $blockedPatterns = [
            '/^not available$/i',
            '/^blocked$/i',
            '/^airbnb \(not available\)$/i',
            '/^vrbo\.com \(not available\)$/i',
            '/^booking\.com \(not available\)$/i',
            '/^unavailable$/i',
            '/^closed$/i',
            '/^owner block/i',
            '/^maintenance/i',
            '/^hold$/i',
            '/^reserved$/i',
            '/^busy$/i',
        ];

        foreach ($blockedPatterns as $pattern) {
            if (preg_match($pattern, $summary)) return null;
        }

        $timezone  = $data['_TZID'] ?? $calendarTimezone;
        $startDate = $this->parseDate($data['DTSTART'] ?? '', $timezone);
        $endDate   = $this->parseDate($data['DTEND']   ?? '', $timezone);

        if (!$startDate || !$endDate) return null;

        $description = $data['DESCRIPTION'] ?? '';
        $guestName   = $this->extractGuestName($summary, $description, $source->platform);

        return [
            'uid'         => $data['UID'] ?? null,
            'summary'     => $summary,
            'guest_name'  => $guestName,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'description' => $description,
            'status'      => $status,
        ];
    }

    private function parseDate(string $value, string $timezone = 'UTC'): ?string
    {
        if (empty($value)) return null;

        try {
            $value = trim($value);

            // All-day: 20260308 — use as-is, no timezone conversion needed
            if (preg_match('/^\d{8}$/', $value)) {
                return Carbon::createFromFormat('Ymd', $value)->toDateString();
            }

            // UTC datetime: 20260307T193000Z — convert to local timezone
            if (str_ends_with($value, 'Z')) {
                $clean = preg_replace('/[^0-9]/', '', substr($value, 0, 15));
                $clean = str_pad($clean, 14, '0');
                $dt    = Carbon::createFromFormat('YmdHis', $clean, 'UTC');
                $dt->setTimezone($timezone);
                return $dt->toDateString();
            }

            // Local datetime: 20260307T193000 — already in local timezone
            $clean = preg_replace('/[^0-9]/', '', substr($value, 0, 15));
            $clean = str_pad($clean, 14, '0');
            $dt    = Carbon::createFromFormat('YmdHis', $clean, $timezone);
            return $dt->toDateString();

        } catch (\Throwable $e) {
            Log::warning("parseDate failed for '{$value}': " . $e->getMessage());
            return null;
        }
    }

    private function extractGuestName(string $summary, string $description, string $platform): string
    {
        $name = match($platform) {
            'airbnb'  => $this->extractAirbnbName($summary, $description),
            'vrbo'    => $this->extractVrboName($summary, $description),
            'booking' => $this->extractBookingName($summary, $description),
            default   => $this->extractGenericName($summary, $description),
        };

        return trim($name) ?: trim($summary) ?: 'Guest';
    }

    private function extractAirbnbName(string $summary, string $description): string
    {
        if (preg_match('/\bNAME\b\s*:\s*([^\n\r]+)/i', $description, $m)) {
            return trim($m[1]);
        }
        $name = preg_replace('/\s*\([A-Z0-9]{4,}\)\s*$/', '', $summary);
        return trim($name) ?: $summary;
    }

    private function extractVrboName(string $summary, string $description): string
    {
        if (preg_match('/^Reservation\s*[-–—]\s*(.+)$/i', $summary, $m)) {
            return trim($m[1]);
        }
        if (preg_match('/(?:guest|name)\s*:\s*([A-Za-z][^\n\r:]+)/i', $description, $m)) {
            return trim($m[1]);
        }
        return trim($summary);
    }

    private function extractBookingName(string $summary, string $description): string
    {
        if (preg_match('/^CLOSED\s*[-–—]\s*(.+)$/i', $summary, $m)) {
            return trim($m[1]);
        }
        if (preg_match('/(?:guest|name)\s*:\s*([A-Za-z][^\n\r:]+)/i', $description, $m)) {
            return trim($m[1]);
        }
        return trim($summary);
    }

    private function extractGenericName(string $summary, string $description): string
    {
        if (preg_match('/(?:guest|name)\s*:\s*([A-Za-z][^\n\r:]+)/i', $description, $m)) {
            return trim($m[1]);
        }
        $name = preg_replace('/^(Reservation|Booking|Stay|Guest)\s*[-–—:]\s*/i', '', $summary);
        return trim($name) ?: trim($summary);
    }
}
