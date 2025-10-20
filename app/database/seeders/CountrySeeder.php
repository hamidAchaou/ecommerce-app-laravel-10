<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Array of countries with name and ISO 3166-1 alpha-3 code
        $countries = [
            // North America
            ['name' => 'United States', 'code' => 'USA'],
            ['name' => 'Canada', 'code' => 'CAN'],
            ['name' => 'Mexico', 'code' => 'MEX'],
            
            // Europe
            ['name' => 'United Kingdom', 'code' => 'GBR'],
            ['name' => 'Germany', 'code' => 'DEU'],
            ['name' => 'France', 'code' => 'FRA'],
            ['name' => 'Italy', 'code' => 'ITA'],
            ['name' => 'Spain', 'code' => 'ESP'],
            ['name' => 'Netherlands', 'code' => 'NLD'],
            ['name' => 'Belgium', 'code' => 'BEL'],
            ['name' => 'Switzerland', 'code' => 'CHE'],
            ['name' => 'Portugal', 'code' => 'PRT'],
            ['name' => 'Sweden', 'code' => 'SWE'],
            ['name' => 'Norway', 'code' => 'NOR'],
            ['name' => 'Denmark', 'code' => 'DNK'],
            ['name' => 'Ireland', 'code' => 'IRL'],
            ['name' => 'Austria', 'code' => 'AUT'],
            ['name' => 'Greece', 'code' => 'GRC'],
            ['name' => 'Poland', 'code' => 'POL'],
            ['name' => 'Czech Republic', 'code' => 'CZE'],
            ['name' => 'Hungary', 'code' => 'HUN'],
            
            // Asia
            ['name' => 'Japan', 'code' => 'JPN'],
            ['name' => 'South Korea', 'code' => 'KOR'],
            ['name' => 'China', 'code' => 'CHN'],
            ['name' => 'India', 'code' => 'IND'],
            ['name' => 'United Arab Emirates', 'code' => 'ARE'],
            ['name' => 'Singapore', 'code' => 'SGP'],
            ['name' => 'Malaysia', 'code' => 'MYS'],
            ['name' => 'Thailand', 'code' => 'THA'],
            ['name' => 'Vietnam', 'code' => 'VNM'],
            ['name' => 'Philippines', 'code' => 'PHL'],
            ['name' => 'Indonesia', 'code' => 'IDN'],
            ['name' => 'Saudi Arabia', 'code' => 'SAU'],
            ['name' => 'Qatar', 'code' => 'QAT'],
            ['name' => 'Turkey', 'code' => 'TUR'],
            ['name' => 'Israel', 'code' => 'ISR'],
            
            // Oceania
            ['name' => 'Australia', 'code' => 'AUS'],
            ['name' => 'New Zealand', 'code' => 'NZL'],
            
            // Africa
            ['name' => 'South Africa', 'code' => 'ZAF'],
            ['name' => 'Egypt', 'code' => 'EGY'],
            ['name' => 'Morocco', 'code' => 'MAR'],
            ['name' => 'Nigeria', 'code' => 'NGA'],
            ['name' => 'Kenya', 'code' => 'KEN'],
            ['name' => 'Ghana', 'code' => 'GHA'],
            ['name' => 'Tunisia', 'code' => 'TUN'],
            ['name' => 'Algeria', 'code' => 'DZA'],
            
            // South America
            ['name' => 'Brazil', 'code' => 'BRA'],
            ['name' => 'Argentina', 'code' => 'ARG'],
            ['name' => 'Chile', 'code' => 'CHL'],
            ['name' => 'Colombia', 'code' => 'COL'],
            ['name' => 'Peru', 'code' => 'PER'],
        ];

        // Insert countries, checking for duplicates
        foreach ($countries as $country) {
            Country::firstOrCreate(
                ['code' => $country['code']],
                ['name' => $country['name']]
            );
        }
    }
}