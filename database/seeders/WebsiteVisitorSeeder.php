<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WebsiteVisitor;
use Carbon\Carbon;

class WebsiteVisitorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama
        WebsiteVisitor::truncate();

        // Array data dummy untuk membuat variasi
        $countries = ['Indonesia', 'Malaysia', 'Singapore', 'Thailand', 'Philippines', 'Vietnam', 'United States', 'Japan', 'South Korea'];
        $cities = ['Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Kuala Lumpur', 'Singapore', 'Bangkok', 'Manila', 'Ho Chi Minh City'];
        $deviceTypes = ['desktop', 'mobile', 'tablet'];
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge', 'Opera'];
        $os = ['Windows', 'MacOS', 'Linux', 'Android', 'iOS'];
        $urls = [
            'https://example.com/',
            'https://example.com/about',
            'https://example.com/services',
            'https://example.com/projects',
            'https://example.com/blog',
            'https://example.com/contact',
            'https://example.com/careers',
        ];
        $referers = [
            'https://google.com',
            'https://facebook.com',
            'https://twitter.com',
            'https://linkedin.com',
            'https://instagram.com',
            null, // Direct traffic
        ];

        // Generate data untuk 6 bulan terakhir
        $startDate = Carbon::now()->subMonths(6);
        $endDate = Carbon::now();

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            // Generate 10-150 visitors per hari (random)
            $dailyVisitors = rand(10, 150);
            
            // Lebih banyak visitor di weekday, lebih sedikit di weekend
            if ($date->isWeekend()) {
                $dailyVisitors = (int)($dailyVisitors * 0.7);
            }

            // Generate IP addresses untuk hari ini
            $ipAddresses = [];
            for ($i = 0; $i < $dailyVisitors; $i++) {
                // Generate unique IP untuk setiap visitor
                do {
                    $ip = rand(1, 255) . '.' . rand(1, 255) . '.' . rand(1, 255) . '.' . rand(1, 255);
                } while (in_array($ip, $ipAddresses));
                
                $ipAddresses[] = $ip;
            }

            // Insert visitors untuk hari ini
            foreach ($ipAddresses as $ip) {
                $deviceType = $deviceTypes[array_rand($deviceTypes)];
                $browser = $browsers[array_rand($browsers)];
                $operatingSystem = $os[array_rand($os)];
                
                // User agent berdasarkan device dan browser
                $userAgent = $this->generateUserAgent($deviceType, $browser, $operatingSystem);
                
                WebsiteVisitor::create([
                    'ip_address' => $ip,
                    'user_agent' => $userAgent,
                    'url' => $urls[array_rand($urls)],
                    'referer' => $referers[array_rand($referers)],
                    'country' => $countries[array_rand($countries)],
                    'city' => $cities[array_rand($cities)],
                    'device_type' => $deviceType,
                    'browser' => $browser,
                    'os' => $operatingSystem,
                    'visit_date' => $date->format('Y-m-d'),
                    'created_at' => $date->copy()->addHours(rand(0, 23))->addMinutes(rand(0, 59)),
                    'updated_at' => $date->copy()->addHours(rand(0, 23))->addMinutes(rand(0, 59)),
                ]);
            }
        }

        $this->command->info('Website visitors seeder completed! Generated data for 6 months.');
    }

    /**
     * Generate realistic user agent string
     */
    private function generateUserAgent($deviceType, $browser, $os)
    {
        $userAgents = [
            'desktop' => [
                'Chrome' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Firefox' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:109.0) Gecko/20100101 Firefox/121.0',
                'Safari' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Edge' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Edg/120.0.0.0',
            ],
            'mobile' => [
                'Chrome' => 'Mozilla/5.0 (Linux; Android 10; SM-G973F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Mobile Safari/537.36',
                'Safari' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
                'Firefox' => 'Mozilla/5.0 (Mobile; rv:109.0) Gecko/121.0 Firefox/121.0',
            ],
            'tablet' => [
                'Chrome' => 'Mozilla/5.0 (Linux; Android 10; SM-T870) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Safari' => 'Mozilla/5.0 (iPad; CPU OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
            ],
        ];

        if (isset($userAgents[$deviceType][$browser])) {
            return $userAgents[$deviceType][$browser];
        }

        // Fallback
        return 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
    }
}
