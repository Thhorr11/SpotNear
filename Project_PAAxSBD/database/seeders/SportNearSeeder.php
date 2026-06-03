<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SportNearSeeder extends Seeder
{
    /**
     * Seed SportNear base data.
     */
    public function run(): void
    {
        $now = now();

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@sportnear.test'],
            [
                'name' => 'Admin SportNear',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        );

        $customer = User::query()->updateOrCreate(
            ['email' => 'customer@sportnear.test'],
            [
                'name' => 'Customer SportNear',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'rani@sportnear.test'],
            [
                'name' => 'Rani Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ],
        );

        $categories = [
            ['name' => 'Badminton', 'description' => 'Lapangan indoor untuk olahraga badminton.', 'icon' => 'badminton.png'],
            ['name' => 'Futsal', 'description' => 'Lapangan futsal indoor dan semi indoor.', 'icon' => 'futsal.png'],
            ['name' => 'Basket', 'description' => 'Lapangan basket indoor.', 'icon' => 'basket.png'],
            ['name' => 'Gym', 'description' => 'Pusat kebugaran indoor.', 'icon' => 'gym.png'],
            ['name' => 'Tenis Meja', 'description' => 'Fasilitas tenis meja indoor.', 'icon' => 'tenis-meja.png'],
            ['name' => 'Renang Indoor', 'description' => 'Kolam renang indoor atau tertutup.', 'icon' => 'renang-indoor.png'],
        ];

        foreach ($categories as $category) {
            DB::table('sport_categories')->updateOrInsert(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }

        $sumbersariPolygon = <<<'JSON'
{
  "type": "Polygon",
  "coordinates": [
    [
      [113.74066581980765, -8.134559895315164],
      [113.73886637926717, -8.13665557860098],
      [113.73918392759686, -8.138751250927456],
      [113.7371727881681, -8.136969930149263],
      [113.73537334762574, -8.139170384077559],
      [113.73331383788263, -8.145386907442116],
      [113.73082637595655, -8.143500834089593],
      [113.73103807484483, -8.14549168903406],
      [113.7287093870845, -8.145072562500701],
      [113.72770381736922, -8.146434722131204],
      [113.7261690004359, -8.147692096138385],
      [113.72653955148786, -8.149892478190665],
      [113.72399916484113, -8.148897062901582],
      [113.72373454123215, -8.150573550382774],
      [113.72579860538167, -8.151149841331517],
      [113.72267604679428, -8.151726131450985],
      [113.7213000002535, -8.15062594132057],
      [113.72082367775619, -8.152669150671898],
      [113.72230557440582, -8.15335021707601],
      [113.7205080009594, -8.155003327796862],
      [113.71971413013233, -8.15421748386872],
      [113.7200316784639, -8.152855350734157],
      [113.71738544237206, -8.153850756173227],
      [113.71585062543875, -8.15584155961848],
      [113.71495090516851, -8.155265275429699],
      [113.71410410961897, -8.156732179002177],
      [113.71309853990374, -8.156103506702138],
      [113.71161664769289, -8.157832353149473],
      [113.71224011709074, -8.161092083207535],
      [113.70975265516466, -8.163397181364687],
      [113.70747689212692, -8.163973453826188],
      [113.70692933070848, -8.16753052097198],
      [113.70544743849769, -8.16863066537853],
      [113.70650593293374, -8.170202294983966],
      [113.70798782514453, -8.170149907430314],
      [113.70666470709949, -8.171773918400916],
      [113.70539451377516, -8.171250044616698],
      [113.70523573960946, -8.172454953292515],
      [113.70724688698539, -8.173851943651101],
      [113.7058179194953, -8.17631412839647],
      [113.7003666731477, -8.178933457181529],
      [113.69562185755308, -8.182594075521195],
      [113.6935577934018, -8.181808285908872],
      [113.69324024507029, -8.183170320251179],
      [113.69154665397303, -8.184270421513375],
      [113.69345196646941, -8.187518320209634],
      [113.6912820528749, -8.190661424297119],
      [113.69493042113027, -8.191849951349411],
      [113.70138723719134, -8.191849951349411],
      [113.70011704386889, -8.196040705675259],
      [113.73721717084771, -8.200126626495504],
      [113.73684669779368, -8.201383831268458],
      [113.7381698054345, -8.201698130730705],
      [113.73642328961466, -8.206307843896084],
      [113.73525893446623, -8.211085875917846],
      [113.73144835449506, -8.210090613437643],
      [113.7293313656213, -8.211714461462535],
      [113.7303369353366, -8.215014519241663],
      [113.7262617317565, -8.21637643985055],
      [113.72388011927364, -8.216952635624551],
      [113.72276870011694, -8.218576455575104],
      [113.72144558207009, -8.216952635624551],
      [113.71821717403952, -8.219205029254795],
      [113.71735378612044, -8.222297528435618],
      [113.71216716338182, -8.222716573734914],
      [113.70708639008825, -8.225178455922759],
      [113.70316996067214, -8.229002200063647],
      [113.70389782149783, -8.233693442037023],
      [113.7079553507345, -8.232827308644573],
      [113.71710468136479, -8.227866689995238],
      [113.7220373639654, -8.226921803209706],
      [113.72776564053356, -8.22975645680512],
      [113.74106006454832, -8.221092311105451],
      [113.74702701930727, -8.211091974285708],
      [113.76118319972488, -8.205355617817816],
      [113.76150143731212, -8.189133829505465],
      [113.7653874947078, -8.17175535708381],
      [113.76704904125558, -8.155582383147092],
      [113.76289517488738, -8.146810326931984],
      [113.7479412559648, -8.14160182757351],
      [113.74066581980765, -8.134559895315164]
    ]
  ]
}
JSON;

        DB::table('sumbersari_areas')->updateOrInsert(
            ['name' => 'Sumbersari'],
            [
                'type' => 'Kecamatan',
                'city' => 'Jember',
                'province' => 'Jawa Timur',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        DB::statement(
            'UPDATE sumbersari_areas SET geom = ST_SetSRID(ST_GeomFromGeoJSON(?), 4326), updated_at = ? WHERE name = ?',
            [$sumbersariPolygon, $now, 'Sumbersari'],
        );

        $areaId = DB::table('sumbersari_areas')->where('name', 'Sumbersari')->value('id');

        $this->call(RoadSeeder::class);

        $requiredRoads = [
            ['name' => 'Jalan Kalimantan', 'type' => 'secondary'],
            ['name' => 'Jalan Jawa', 'type' => 'secondary'],
            ['name' => 'Jalan Mastrip', 'type' => 'secondary'],
            ['name' => 'Jalan Karimata', 'type' => 'secondary'],
            ['name' => 'Jalan Riau', 'type' => 'secondary'],
        ];

        foreach ($requiredRoads as $road) {
            if (! DB::table('roads')->where('name', $road['name'])->exists()) {
                DB::table('roads')->insert([
                    'full_id' => null,
                    'osm_id' => null,
                    'osm_type' => null,
                    'name' => $road['name'],
                    'type' => $road['type'],
                    'surface' => null,
                    'oneway' => null,
                    'description' => 'Data fallback jalan pendukung area Sumbersari.',
                    'geom' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $categoryIds = DB::table('sport_categories')->pluck('id', 'name');
        $roadIds = DB::table('roads')->pluck('id', 'name');

        $places = [
            [
                'category' => 'Badminton',
                'road' => 'Jalan Kalimantan',
                'name' => 'GOR Sumbersari Badminton Center',
                'address' => 'Jl. Kalimantan, Sumbersari, Jember',
                'description' => 'Lapangan badminton indoor dekat area kampus.',
                'phone' => '081234500001',
                'rating' => 4.6,
                'review_count' => 8,
                'opening_hours' => '08.00 - 22.00',
                'price_range' => 'Rp50.000 - Rp100.000',
                'latitude' => -8.1645000,
                'longitude' => 113.7152000,
            ],
            [
                'category' => 'Futsal',
                'road' => 'Jalan Jawa',
                'name' => 'Jawa Futsal Indoor',
                'address' => 'Jl. Jawa, Sumbersari, Jember',
                'description' => 'Lapangan futsal indoor untuk booking sore dan malam.',
                'phone' => '081234500002',
                'rating' => 4.4,
                'review_count' => 11,
                'opening_hours' => '09.00 - 23.00',
                'price_range' => 'Rp120.000 - Rp180.000',
                'latitude' => -8.1653000,
                'longitude' => 113.7174000,
            ],
            [
                'category' => 'Gym',
                'road' => 'Jalan Mastrip',
                'name' => 'Mastrip Fitness Club',
                'address' => 'Jl. Mastrip, Sumbersari, Jember',
                'description' => 'Gym indoor dengan alat kardio dan weight training.',
                'phone' => '081234500003',
                'rating' => 4.7,
                'review_count' => 14,
                'opening_hours' => '06.00 - 21.00',
                'price_range' => 'Rp15.000 - Rp200.000',
                'latitude' => -8.1701000,
                'longitude' => 113.7129000,
            ],
            [
                'category' => 'Basket',
                'road' => 'Jalan Karimata',
                'name' => 'Karimata Indoor Court',
                'address' => 'Jl. Karimata, Sumbersari, Jember',
                'description' => 'Lapangan basket indoor untuk latihan komunitas.',
                'phone' => '081234500004',
                'rating' => 4.3,
                'review_count' => 6,
                'opening_hours' => '08.00 - 20.00',
                'price_range' => 'Rp75.000 - Rp150.000',
                'latitude' => -8.1682000,
                'longitude' => 113.7205000,
            ],
            [
                'category' => 'Tenis Meja',
                'road' => 'Jalan Riau',
                'name' => 'Riau Table Tennis Hall',
                'address' => 'Jl. Riau, Sumbersari, Jember',
                'description' => 'Hall tenis meja indoor dengan beberapa meja latihan.',
                'phone' => '081234500005',
                'rating' => 4.2,
                'review_count' => 5,
                'opening_hours' => '10.00 - 21.00',
                'price_range' => 'Rp20.000 - Rp50.000',
                'latitude' => -8.1618000,
                'longitude' => 113.7181000,
            ],
            [
                'category' => 'Renang Indoor',
                'road' => 'Jalan Mastrip',
                'name' => 'Sumbersari Indoor Swimming Pool',
                'address' => 'Jl. Mastrip, Sumbersari, Jember',
                'description' => 'Kolam renang indoor untuk latihan dan rekreasi.',
                'phone' => '081234500006',
                'rating' => 4.5,
                'review_count' => 9,
                'opening_hours' => '07.00 - 19.00',
                'price_range' => 'Rp25.000 - Rp60.000',
                'latitude' => -8.1726000,
                'longitude' => 113.7107000,
            ],
            [
                'category' => 'Badminton',
                'road' => 'Jalan Jawa',
                'name' => 'Jawa Badminton Arena',
                'address' => 'Jl. Jawa No. 18, Sumbersari, Jember',
                'description' => 'Arena badminton indoor dengan pencahayaan terang.',
                'phone' => '081234500007',
                'rating' => 4.8,
                'review_count' => 16,
                'opening_hours' => '07.00 - 22.00',
                'price_range' => 'Rp60.000 - Rp110.000',
                'latitude' => -8.1637000,
                'longitude' => 113.7193000,
            ],
            [
                'category' => 'Futsal',
                'road' => 'Jalan Karimata',
                'name' => 'Karimata Futsal Station',
                'address' => 'Jl. Karimata, Sumbersari, Jember',
                'description' => 'Futsal semi indoor dengan area parkir luas.',
                'phone' => '081234500008',
                'rating' => 4.1,
                'review_count' => 7,
                'opening_hours' => '08.00 - 23.00',
                'price_range' => 'Rp100.000 - Rp170.000',
                'latitude' => -8.1669000,
                'longitude' => 113.7217000,
            ],
            [
                'category' => 'Gym',
                'road' => 'Jalan Kalimantan',
                'name' => 'Kalimantan Gym House',
                'address' => 'Jl. Kalimantan No. 45, Sumbersari, Jember',
                'description' => 'Tempat fitness indoor untuk mahasiswa dan umum.',
                'phone' => '081234500009',
                'rating' => 4.0,
                'review_count' => 4,
                'opening_hours' => '06.00 - 22.00',
                'price_range' => 'Rp12.000 - Rp180.000',
                'latitude' => -8.1609000,
                'longitude' => 113.7148000,
            ],
            [
                'category' => 'Basket',
                'road' => 'Jalan Jawa',
                'name' => 'Sumbersari Hoop Center',
                'address' => 'Jl. Jawa, Sumbersari, Jember',
                'description' => 'Lapangan basket indoor untuk latihan reguler.',
                'phone' => '081234500010',
                'rating' => 4.6,
                'review_count' => 10,
                'opening_hours' => '09.00 - 21.00',
                'price_range' => 'Rp80.000 - Rp160.000',
                'latitude' => -8.1629000,
                'longitude' => 113.7166000,
            ],
            [
                'category' => 'Tenis Meja',
                'road' => 'Jalan Mastrip',
                'name' => 'Mastrip Pingpong Studio',
                'address' => 'Jl. Mastrip, Sumbersari, Jember',
                'description' => 'Studio tenis meja indoor untuk latihan privat.',
                'phone' => '081234500011',
                'rating' => 4.3,
                'review_count' => 6,
                'opening_hours' => '12.00 - 21.00',
                'price_range' => 'Rp25.000 - Rp55.000',
                'latitude' => -8.1713000,
                'longitude' => 113.7138000,
            ],
            [
                'category' => 'Badminton',
                'road' => 'Jalan Riau',
                'name' => 'Riau Shuttle Court',
                'address' => 'Jl. Riau, Sumbersari, Jember',
                'description' => 'Court badminton indoor untuk booking harian.',
                'phone' => '081234500012',
                'rating' => 4.5,
                'review_count' => 12,
                'opening_hours' => '08.00 - 22.00',
                'price_range' => 'Rp55.000 - Rp100.000',
                'latitude' => -8.1597000,
                'longitude' => 113.7199000,
            ],
        ];

        foreach ($places as $place) {
            DB::table('sport_places')->updateOrInsert(
                ['name' => $place['name']],
                [
                    'sport_category_id' => $categoryIds[$place['category']],
                    'sumbersari_area_id' => $areaId,
                    'road_id' => $roadIds[$place['road']],
                    'created_by' => $admin->id,
                    'address' => $place['address'],
                    'description' => $place['description'],
                    'phone' => $place['phone'],
                    'rating' => $place['rating'],
                    'review_count' => $place['review_count'],
                    'opening_hours' => $place['opening_hours'],
                    'price_range' => $place['price_range'],
                    'google_maps_url' => 'https://maps.google.com/?q='.$place['latitude'].','.$place['longitude'],
                    'image' => null,
                    'latitude' => $place['latitude'],
                    'longitude' => $place['longitude'],
                    'geom' => null,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }

        $placeIds = DB::table('sport_places')->pluck('id', 'name');

        $favorites = [
            $placeIds['GOR Sumbersari Badminton Center'],
            $placeIds['Mastrip Fitness Club'],
            $placeIds['Jawa Badminton Arena'],
            $placeIds['Riau Shuttle Court'],
        ];

        foreach ($favorites as $placeId) {
            DB::table('favorites')->updateOrInsert(
                [
                    'user_id' => $customer->id,
                    'sport_place_id' => $placeId,
                ],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }

        $reviews = [
            ['place' => 'GOR Sumbersari Badminton Center', 'rating' => 5.0, 'comment' => 'Lapangan bersih dan nyaman untuk main malam.'],
            ['place' => 'Jawa Futsal Indoor', 'rating' => 4.0, 'comment' => 'Tempat strategis, cocok untuk sparing rutin.'],
            ['place' => 'Mastrip Fitness Club', 'rating' => 5.0, 'comment' => 'Alat cukup lengkap dan suasana nyaman.'],
            ['place' => 'Karimata Indoor Court', 'rating' => 4.0, 'comment' => 'Lapangan basket oke, parkir cukup mudah.'],
            ['place' => 'Riau Shuttle Court', 'rating' => 4.0, 'comment' => 'Harga sewa masuk akal dan lokasi mudah dicari.'],
        ];

        foreach ($reviews as $review) {
            DB::table('reviews')->updateOrInsert(
                [
                    'user_id' => $customer->id,
                    'sport_place_id' => $placeIds[$review['place']],
                ],
                [
                    'rating' => $review['rating'],
                    'comment' => $review['comment'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }

        DB::table('user_locations')->updateOrInsert(
            [
                'user_id' => $customer->id,
                'name' => 'Kampus UNEJ',
            ],
            [
                'description' => 'Titik contoh lokasi customer di sekitar Sumbersari.',
                'latitude' => -8.1647000,
                'longitude' => 113.7156000,
                'geom' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        $userLocationId = DB::table('user_locations')
            ->where('user_id', $customer->id)
            ->where('name', 'Kampus UNEJ')
            ->value('id');

        foreach ([
            [
                'user_location_id' => $userLocationId,
                'user_id' => $customer->id,
                'sport_place_id' => $placeIds['GOR Sumbersari Badminton Center'],
                'distance_meter' => 350.00,
                'distance_score' => 93.0000,
                'rating_score' => 92.0000,
                'recommendation_score' => 92.7000,
                'searched_at' => $now,
            ],
            [
                'user_location_id' => $userLocationId,
                'user_id' => $customer->id,
                'sport_place_id' => $placeIds['Jawa Badminton Arena'],
                'distance_meter' => 700.00,
                'distance_score' => 86.0000,
                'rating_score' => 96.0000,
                'recommendation_score' => 89.0000,
                'searched_at' => $now,
            ],
        ] as $log) {
            DB::table('recommendation_logs')->updateOrInsert(
                [
                    'user_location_id' => $log['user_location_id'],
                    'user_id' => $log['user_id'],
                    'sport_place_id' => $log['sport_place_id'],
                ],
                $log,
            );
        }
    }
}
