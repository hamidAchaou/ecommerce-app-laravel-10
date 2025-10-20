<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Country;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Array of cities mapped to country codes
        $cities = [
            // North America
            'USA' => [
                ['name' => 'New York'],
                ['name' => 'Los Angeles'],
                ['name' => 'Chicago'],
                ['name' => 'Houston'],
                ['name' => 'Phoenix'],
                ['name' => 'Philadelphia'],
                ['name' => 'San Antonio'],
                ['name' => 'San Diego'],
                ['name' => 'Dallas'],
                ['name' => 'San Jose'],
            ],
            'CAN' => [
                ['name' => 'Toronto'],
                ['name' => 'Vancouver'],
                ['name' => 'Montreal'],
                ['name' => 'Calgary'],
                ['name' => 'Edmonton'],
                ['name' => 'Ottawa'],
                ['name' => 'Winnipeg'],
                ['name' => 'Quebec City'],
                ['name' => 'Hamilton'],
                ['name' => 'Halifax'],
            ],
            'MEX' => [
                ['name' => 'Mexico City'],
                ['name' => 'Guadalajara'],
                ['name' => 'Monterrey'],
                ['name' => 'Puebla'],
                ['name' => 'Tijuana'],
                ['name' => 'León'],
                ['name' => 'Ciudad Juárez'],
            ],

            // Europe
            'GBR' => [
                ['name' => 'London'],
                ['name' => 'Manchester'],
                ['name' => 'Birmingham'],
                ['name' => 'Liverpool'],
                ['name' => 'Leeds'],
                ['name' => 'Glasgow'],
                ['name' => 'Sheffield'],
                ['name' => 'Bristol'],
                ['name' => 'Edinburgh'],
                ['name' => 'Cardiff'],
            ],
            'DEU' => [
                ['name' => 'Berlin'],
                ['name' => 'Munich'],
                ['name' => 'Hamburg'],
                ['name' => 'Cologne'],
                ['name' => 'Frankfurt'],
                ['name' => 'Stuttgart'],
                ['name' => 'Düsseldorf'],
                ['name' => 'Dortmund'],
                ['name' => 'Essen'],
                ['name' => 'Leipzig'],
            ],
            'FRA' => [
                ['name' => 'Paris'],
                ['name' => 'Marseille'],
                ['name' => 'Lyon'],
                ['name' => 'Toulouse'],
                ['name' => 'Nice'],
                ['name' => 'Nantes'],
                ['name' => 'Strasbourg'],
                ['name' => 'Montpellier'],
                ['name' => 'Bordeaux'],
                ['name' => 'Lille'],
            ],
            'ITA' => [
                ['name' => 'Rome'],
                ['name' => 'Milan'],
                ['name' => 'Naples'],
                ['name' => 'Turin'],
                ['name' => 'Palermo'],
                ['name' => 'Genoa'],
                ['name' => 'Bologna'],
                ['name' => 'Florence'],
                ['name' => 'Venice'],
                ['name' => 'Verona'],
            ],
            'ESP' => [
                ['name' => 'Madrid'],
                ['name' => 'Barcelona'],
                ['name' => 'Valencia'],
                ['name' => 'Seville'],
                ['name' => 'Zaragoza'],
                ['name' => 'Málaga'],
                ['name' => 'Murcia'],
                ['name' => 'Palma'],
                ['name' => 'Las Palmas'],
                ['name' => 'Bilbao'],
            ],
            'NLD' => [
                ['name' => 'Amsterdam'],
                ['name' => 'Rotterdam'],
                ['name' => 'The Hague'],
                ['name' => 'Utrecht'],
                ['name' => 'Eindhoven'],
                ['name' => 'Groningen'],
                ['name' => 'Tilburg'],
            ],
            'BEL' => [
                ['name' => 'Brussels'],
                ['name' => 'Antwerp'],
                ['name' => 'Ghent'],
                ['name' => 'Charleroi'],
                ['name' => 'Liège'],
                ['name' => 'Bruges'],
            ],

            // Asia
            'JPN' => [
                ['name' => 'Tokyo'],
                ['name' => 'Yokohama'],
                ['name' => 'Osaka'],
                ['name' => 'Nagoya'],
                ['name' => 'Sapporo'],
                ['name' => 'Fukuoka'],
                ['name' => 'Kobe'],
                ['name' => 'Kyoto'],
                ['name' => 'Kawasaki'],
                ['name' => 'Saitama'],
            ],
            'KOR' => [
                ['name' => 'Seoul'],
                ['name' => 'Busan'],
                ['name' => 'Incheon'],
                ['name' => 'Daegu'],
                ['name' => 'Daejeon'],
                ['name' => 'Gwangju'],
                ['name' => 'Suwon'],
                ['name' => 'Ulsan'],
                ['name' => 'Changwon'],
            ],
            'CHN' => [
                ['name' => 'Shanghai'],
                ['name' => 'Beijing'],
                ['name' => 'Shenzhen'],
                ['name' => 'Guangzhou'],
                ['name' => 'Chengdu'],
                ['name' => 'Nanjing'],
                ['name' => 'Wuhan'],
                ['name' => 'Xi\'an'],
                ['name' => 'Hangzhou'],
                ['name' => 'Dongguan'],
            ],
            'IND' => [
                ['name' => 'Mumbai'],
                ['name' => 'Delhi'],
                ['name' => 'Bangalore'],
                ['name' => 'Hyderabad'],
                ['name' => 'Ahmedabad'],
                ['name' => 'Chennai'],
                ['name' => 'Kolkata'],
                ['name' => 'Surat'],
                ['name' => 'Pune'],
                ['name' => 'Jaipur'],
            ],
            'ARE' => [
                ['name' => 'Dubai'],
                ['name' => 'Abu Dhabi'],
                ['name' => 'Sharjah'],
                ['name' => 'Al Ain'],
                ['name' => 'Ajman'],
                ['name' => 'Ras Al Khaimah'],
            ],
            'SGP' => [
                ['name' => 'Singapore'],
            ],
            'MYS' => [
                ['name' => 'Kuala Lumpur'],
                ['name' => 'George Town'],
                ['name' => 'Ipoh'],
                ['name' => 'Shah Alam'],
                ['name' => 'Petaling Jaya'],
                ['name' => 'Johor Bahru'],
            ],

            // Oceania
            'AUS' => [
                ['name' => 'Sydney'],
                ['name' => 'Melbourne'],
                ['name' => 'Brisbane'],
                ['name' => 'Perth'],
                ['name' => 'Adelaide'],
                ['name' => 'Gold Coast'],
                ['name' => 'Canberra'],
                ['name' => 'Newcastle'],
                ['name' => 'Wollongong'],
                ['name' => 'Hobart'],
            ],
            'NZL' => [
                ['name' => 'Auckland'],
                ['name' => 'Wellington'],
                ['name' => 'Christchurch'],
                ['name' => 'Hamilton'],
                ['name' => 'Tauranga'],
                ['name' => 'Napier'],
                ['name' => 'Dunedin'],
            ],

            // Africa
            'ZAF' => [
                ['name' => 'Johannesburg'],
                ['name' => 'Cape Town'],
                ['name' => 'Durban'],
                ['name' => 'Pretoria'],
                ['name' => 'Port Elizabeth'],
                ['name' => 'Bloemfontein'],
                ['name' => 'East London'],
            ],
            'EGY' => [
                ['name' => 'Cairo'],
                ['name' => 'Alexandria'],
                ['name' => 'Giza'],
                ['name' => 'Shubra El-Kheima'],
                ['name' => 'Port Said'],
                ['name' => 'Suez'],
            ],
            'MAR' => [
                ['name' => 'Casablanca'],
                ['name' => 'Fes'],
                ['name' => 'Tangier'],
                ['name' => 'Marrakesh'],
                ['name' => 'Salé'],
                ['name' => 'Meknes'],
                ['name' => 'Rabat'],
                ['name' => 'Oujda'],
                ['name' => 'Kenitra'],
                ['name' => 'Agadir'],
            ],
            'NGA' => [
                ['name' => 'Lagos'],
                ['name' => 'Kano'],
                ['name' => 'Ibadan'],
                ['name' => 'Abuja'],
                ['name' => 'Port Harcourt'],
                ['name' => 'Benin City'],
                ['name' => 'Maiduguri'],
            ],

            // South America
            'BRA' => [
                ['name' => 'São Paulo'],
                ['name' => 'Rio de Janeiro'],
                ['name' => 'Brasília'],
                ['name' => 'Salvador'],
                ['name' => 'Fortaleza'],
                ['name' => 'Belo Horizonte'],
                ['name' => 'Manaus'],
                ['name' => 'Curitiba'],
                ['name' => 'Recife'],
                ['name' => 'Porto Alegre'],
            ],
            'ARG' => [
                ['name' => 'Buenos Aires'],
                ['name' => 'Córdoba'],
                ['name' => 'Rosario'],
                ['name' => 'Mendoza'],
                ['name' => 'San Miguel de Tucumán'],
                ['name' => 'La Plata'],
                ['name' => 'Mar del Plata'],
            ],
            'CHL' => [
                ['name' => 'Santiago'],
                ['name' => 'Puente Alto'],
                ['name' => 'Antofagasta'],
                ['name' => 'Viña del Mar'],
                ['name' => 'Valparaíso'],
                ['name' => 'Talcahuano'],
            ],
        ];

        // Insert cities for each country
        foreach ($cities as $countryCode => $cityList) {
            $country = Country::where('code', $countryCode)->first();
            if ($country) {
                foreach ($cityList as $city) {
                    City::firstOrCreate(
                        [
                            'name' => $city['name'],
                            'country_id' => $country->id,
                        ],
                        [
                            'name' => $city['name'],
                            'country_id' => $country->id,
                        ]
                    );
                }
            }
        }
    }
}