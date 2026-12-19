<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Holiday_package_model extends CI_Model {

    protected $table = 'holiday_packages';

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->ensure_table();
    }

    public function ensure_table() {
        if (!$this->db->table_exists($this->table)) {
            $sql = "CREATE TABLE `{$this->table}` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `title` VARCHAR(255) NOT NULL,
                `slug` VARCHAR(255) NOT NULL,
                `duration` VARCHAR(100) NOT NULL,
                `route` VARCHAR(255) NOT NULL,
                `price` VARCHAR(100) NOT NULL,
                `image` VARCHAR(500) NOT NULL,
                `category` VARCHAR(100) DEFAULT 'International',
                `overview` TEXT NULL,
                `highlights` TEXT NULL,
                `itinerary` LONGTEXT NULL,
                `inclusions` TEXT NULL,
                `exclusions` TEXT NULL,
                `status` TINYINT(1) NOT NULL DEFAULT 1,
                `sort_order` INT(11) NOT NULL DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_slug` (`slug`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($sql);
            $this->seed_defaults();
        }

        $extra_cols = [
            'departure_date' => "VARCHAR(100) DEFAULT '15 May 2026'",
            'departure_date_2' => "VARCHAR(100) NULL DEFAULT NULL",
            'departure_date_3' => "VARCHAR(100) NULL DEFAULT NULL",
            'tax_note' => "VARCHAR(150) DEFAULT 'Includes GST 5% & TCS 2%'",
            'payment_policy' => "TEXT NULL",
            'cancellation_policy' => "TEXT NULL",
            'faqs' => "LONGTEXT NULL",
        ];
        foreach ($extra_cols as $col => $def) {
            if (!$this->db->field_exists($col, $this->table)) {
                $this->db->query("ALTER TABLE `{$this->table}` ADD COLUMN `{$col}` {$def}");
            }
        }
    }

    protected function seed_defaults() {
        $defaults = [
            [
                'title' => 'Bali Tropical Escape',
                'slug' => 'bali-tropical-escape',
                'duration' => '5D & 4N',
                'route' => 'Kuta (3) → Ubud (2)',
                'price' => '₹74,000/-',
                'image' => 'assets/images/voyogo bali.png',
                'category' => 'International',
                'overview' => 'Experience the magic of Bali with pristine beaches, lush rice terraces, ancient temples, and vibrant cultural performances across Kuta and Ubud.',
                'highlights' => "Uluwatu Temple & Kecak Fire Dance\nUbud Monkey Forest & Tegalalang Rice Terraces\nNusa Penida Island Day Tour\nTanah Lot Sunset Experience",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'Arrival in Bali & Transfer to Kuta', 'description' => 'Arrive at Ngurah Rai International Airport, meet our representative, and transfer to your Kuta hotel. Evening at leisure.'],
                    ['day' => 'Day 2', 'title' => 'Nusa Penida Island Tour', 'description' => 'Full-day speedboat excursion to Nusa Penida visiting Kelingking Beach, Angel Billabong, and Broken Beach.'],
                    ['day' => 'Day 3', 'title' => 'Uluwatu Temple & Kecak Dance', 'description' => 'Morning water sports at Tanjung Benoa, followed by sunset at Uluwatu Cliff Temple and traditional Kecak Fire Dance.'],
                    ['day' => 'Day 4', 'title' => 'Transfer to Ubud & Sightseeing', 'description' => 'Check out from Kuta and head to Ubud. Visit Tegalalang Rice Terraces, Bali Swing, and Ubud Art Market.'],
                    ['day' => 'Day 5', 'title' => 'Departure', 'description' => 'Enjoy breakfast at the hotel and transfer to the airport for your return flight.'],
                ]),
                'inclusions' => "4 Nights accommodation in 4-star hotels\nDaily breakfast\nAirport transfers & sightseeing in private AC vehicle\nEnglish-speaking driver/guide",
                'exclusions' => "International airfare\nVisa on arrival fees\nPersonal expenses & tips\nTravel insurance",
                'status' => 1,
                'sort_order' => 1,
            ],
            [
                'title' => 'China Imperial & Wonders',
                'slug' => 'china-imperial-wonders',
                'duration' => '8D & 7N',
                'route' => 'Beijing (4) → Shanghai (4)',
                'price' => '₹2,05,000/-',
                'image' => 'assets/images/voyogo china.png',
                'category' => 'International',
                'overview' => 'Discover the ancient wonders of Beijing and the futuristic skyline of Shanghai on this curated 8-day China tour.',
                'highlights' => "Great Wall of China (Mutianyu)\nForbidden City & Tiananmen Square\nBullet Train from Beijing to Shanghai\nThe Bund & Yu Garden",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'Arrival in Beijing', 'description' => 'Arrive in Beijing and transfer to your hotel.'],
                    ['day' => 'Day 2', 'title' => 'Tiananmen Square & Forbidden City', 'description' => 'Explore imperial history at the Forbidden City and Temple of Heaven.'],
                    ['day' => 'Day 3', 'title' => 'Great Wall of China', 'description' => 'Full-day excursion to the Great Wall with cable car ride.'],
                    ['day' => 'Day 4', 'title' => 'Summer Palace', 'description' => 'Visit the Summer Palace and Olympic Park.'],
                    ['day' => 'Day 5', 'title' => 'Bullet Train to Shanghai', 'description' => 'Board high-speed train to Shanghai and evening walk at The Bund.'],
                    ['day' => 'Day 6', 'title' => 'Shanghai City Tour', 'description' => 'Visit Yu Garden, Jade Buddha Temple, and Nanjing Road.'],
                    ['day' => 'Day 7', 'title' => 'Zhujiajiao Water Town', 'description' => 'Half-day tour to the ancient water town and Huangpu River cruise.'],
                    ['day' => 'Day 8', 'title' => 'Departure', 'description' => 'Transfer to Shanghai Pudong Airport for your flight home.'],
                ]),
                'inclusions' => "7 Nights 4-star hotel stay\nDaily breakfast & selected meals\nHigh-speed bullet train ticket\nAll sightseeing & transfers",
                'exclusions' => "International flights\nChina Visa fees\nPersonal expenses",
                'status' => 1,
                'sort_order' => 2,
            ],
            [
                'title' => 'Sri Lanka Island Discovery',
                'slug' => 'sri-lanka-island-discovery',
                'duration' => '5D & 4N',
                'route' => 'Colombo (2) → Kandy (2) → Bentota (1)',
                'price' => '₹57,000/-',
                'image' => 'assets/images/voyogo srilanka.png',
                'category' => 'International',
                'overview' => 'Explore the pearl of the Indian Ocean with cultural heritage in Kandy, golden beaches in Bentota, and vibrant city life in Colombo.',
                'highlights' => "Temple of the Sacred Tooth Relic\nPinnawala Elephant Orphanage\nMadu River Boat Safari\nColombo City & Shopping Tour",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'Arrival & Transfer to Kandy', 'description' => 'Arrive in Colombo, visit Pinnawala Elephant Orphanage en route to Kandy.'],
                    ['day' => 'Day 2', 'title' => 'Kandy Cultural Tour', 'description' => 'Visit Peradeniya Botanical Gardens and Temple of the Tooth.'],
                    ['day' => 'Day 3', 'title' => 'Kandy to Bentota', 'description' => 'Drive to Bentota, enjoy Madu River boat safari and turtle hatchery.'],
                    ['day' => 'Day 4', 'title' => 'Bentota to Colombo', 'description' => 'Transfer to Colombo for city tour and shopping.'],
                    ['day' => 'Day 5', 'title' => 'Departure', 'description' => 'Transfer to Bandaranaike International Airport.'],
                ]),
                'inclusions' => "4 Nights hotel accommodation\nDaily breakfast\nPrivate AC vehicle with chauffeur-guide",
                'exclusions' => "Airfare\nSri Lanka ETA Visa\nEntrance tickets & personal expenses",
                'status' => 1,
                'sort_order' => 3,
            ],
            [
                'title' => 'Vietnam Heritage & Cruise',
                'slug' => 'vietnam-heritage-cruise',
                'duration' => '6D & 5N',
                'route' => 'Hanoi (2) → Halong Bay (1) → Danang (2)',
                'price' => '₹1,18,000/-',
                'image' => 'assets/images/voyogo veitnam.png',
                'category' => 'International',
                'overview' => 'Sail through emerald waters in Halong Bay, explore Hanoi’s Old Quarter, and walk the famous Golden Bridge in Danang.',
                'highlights' => "Overnight Halong Bay Cruise\nBa Na Hills & Golden Bridge\nHoi An Ancient Town\nHanoi Old Quarter",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'Arrival in Hanoi', 'description' => 'Arrive in Hanoi and explore the Old Quarter.'],
                    ['day' => 'Day 2', 'title' => 'Halong Bay Overnight Cruise', 'description' => 'Board luxury cruise, kayaking & cave exploration.'],
                    ['day' => 'Day 3', 'title' => 'Halong Bay to Danang', 'description' => 'Disembark and fly to Danang.'],
                    ['day' => 'Day 4', 'title' => 'Ba Na Hills & Golden Bridge', 'description' => 'Full-day excursion to Ba Na Hills.'],
                    ['day' => 'Day 5', 'title' => 'Hoi An Ancient Town', 'description' => 'Visit Marble Mountains and lantern-lit Hoi An.'],
                    ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'Transfer to Danang Airport.'],
                ]),
                'inclusions' => "5 Nights accommodation including 1N cruise\nDaily breakfast\nInternal flight Hanoi–Danang\nAll transfers",
                'exclusions' => "International airfare\nVietnam E-Visa\nPersonal expenses",
                'status' => 1,
                'sort_order' => 4,
            ],
            [
                'title' => 'Singapore & Malaysia Combo',
                'slug' => 'singapore-malaysia-combo',
                'duration' => '6D & 5N',
                'route' => 'Singapore (3) → Kuala Lumpur (2)',
                'price' => '₹1,05,000/-',
                'image' => 'assets/images/voyogo singapore & malaysia.png',
                'category' => 'International',
                'overview' => 'Two iconic Southeast Asian hubs in one seamless trip: Sentosa Island, Gardens by the Bay, Batu Caves, and Petronas Twin Towers.',
                'highlights' => "Universal Studios & Sentosa\nGardens by the Bay\nBatu Caves & Genting Highlands\nPetronas Twin Towers",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'Arrival in Singapore', 'description' => 'Arrive in Singapore and Night Safari tour.'],
                    ['day' => 'Day 2', 'title' => 'Singapore City & Gardens by the Bay', 'description' => 'Half-day city tour and Cloud Forest.'],
                    ['day' => 'Day 3', 'title' => 'Sentosa Island', 'description' => 'Cable car, Madame Tussauds, and Wings of Time.'],
                    ['day' => 'Day 4', 'title' => 'Coach to Kuala Lumpur', 'description' => 'Scenic coach transfer to Kuala Lumpur.'],
                    ['day' => 'Day 5', 'title' => 'Genting Highlands & Batu Caves', 'description' => 'Full-day excursion with cable car ride.'],
                    ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'KL city tour and airport transfer.'],
                ]),
                'inclusions' => "5 Nights 4-star hotels\nDaily breakfast\nSingapore–KL coach\nSightseeing & transfers",
                'exclusions' => "Airfare\nVisa fees\nPersonal expenses",
                'status' => 1,
                'sort_order' => 5,
            ],
            [
                'title' => 'Vietnam & Cambodia Expedition',
                'slug' => 'vietnam-cambodia-expedition',
                'duration' => '8D & 7N',
                'route' => 'Hanoi (3) → Siem Reap (4)',
                'price' => '₹1,35,000/-',
                'image' => 'assets/images/voyogo vietnam & cambodia.png',
                'category' => 'International',
                'overview' => 'Combine the natural beauty of Northern Vietnam with the ancient temple complexes of Angkor Wat in Cambodia.',
                'highlights' => "Angkor Wat Sunrise Tour\nHalong Bay Day Cruise\nTa Prohm & Bayon Temple\nHanoi City Tour",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'Arrival in Hanoi', 'description' => 'Airport pickup and hotel check-in.'],
                    ['day' => 'Day 2', 'title' => 'Halong Bay Day Cruise', 'description' => 'Full-day cruise in Halong Bay.'],
                    ['day' => 'Day 3', 'title' => 'Hanoi City Tour', 'description' => 'Explore Ho Chi Minh Mausoleum and Temple of Literature.'],
                    ['day' => 'Day 4', 'title' => 'Fly to Siem Reap', 'description' => 'Transfer to airport and fly to Siem Reap.'],
                    ['day' => 'Day 5', 'title' => 'Angkor Wat & Angkor Thom', 'description' => 'Full-day Angkor temple complex tour.'],
                    ['day' => 'Day 6', 'title' => 'Tonle Sap Floating Village', 'description' => 'Boat ride on Tonle Sap Lake.'],
                    ['day' => 'Day 7', 'title' => 'Leisure & Pub Street', 'description' => 'Free day for shopping and local cuisine.'],
                    ['day' => 'Day 8', 'title' => 'Departure', 'description' => 'Transfer to Siem Reap Airport.'],
                ]),
                'inclusions' => "7 Nights hotel stay\nDaily breakfast\nInternal flight\nGuided tours",
                'exclusions' => "International flights\nVisas\nPersonal expenses",
                'status' => 1,
                'sort_order' => 6,
            ],
            [
                'title' => 'Japan Cherry Blossom Wonders',
                'slug' => 'japan-cherry-blossom-wonders',
                'duration' => '8D & 7N',
                'route' => 'Tokyo (4) → Osaka (3)',
                'price' => '₹2,50,000/-',
                'image' => 'assets/images/voyogo japan.png',
                'category' => 'International',
                'overview' => 'Experience Japan’s timeless blend of tradition and modernity from Tokyo’s neon streets to Kyoto’s shrines and Osaka’s food culture.',
                'highlights' => "Mt. Fuji & Lake Ashi\nShinkansen Bullet Train\nKyoto Golden Pavilion & Fushimi Inari\nTokyo Asakusa & Shibuya",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'Arrival in Tokyo', 'description' => 'Arrive at Narita/Haneda and transfer to hotel.'],
                    ['day' => 'Day 2', 'title' => 'Tokyo City Tour', 'description' => 'Asakusa Senso-ji Temple, Tokyo Skytree, and Shibuya Crossing.'],
                    ['day' => 'Day 3', 'title' => 'Mt. Fuji & Hakone', 'description' => 'Full-day tour to Mt. Fuji 5th Station and Lake Ashi cruise.'],
                    ['day' => 'Day 4', 'title' => 'Tokyo Leisure', 'description' => 'Free day for Akihabara or DisneySea.'],
                    ['day' => 'Day 5', 'title' => 'Bullet Train to Osaka', 'description' => 'Ride Shinkansen to Osaka and visit Dotonbori.'],
                    ['day' => 'Day 6', 'title' => 'Kyoto Day Trip', 'description' => 'Kinkaku-ji, Arashiyama Bamboo Grove, and Fushimi Inari.'],
                    ['day' => 'Day 7', 'title' => 'Nara & Osaka Castle', 'description' => 'Visit Nara Deer Park and Osaka Castle.'],
                    ['day' => 'Day 8', 'title' => 'Departure', 'description' => 'Transfer to Kansai Airport.'],
                ]),
                'inclusions' => "7 Nights 4-star hotels\nDaily breakfast\nShinkansen ticket\nGuided sightseeing",
                'exclusions' => "International airfare\nJapan Visa\nPersonal expenses",
                'status' => 1,
                'sort_order' => 7,
            ],
            [
                'title' => 'Meghalaya Explorer',
                'slug' => 'meghalaya-explorer',
                'duration' => '5D & 4N',
                'route' => 'Shillong (2) → Cherrapunji (2)',
                'price' => '₹25,000/-',
                'image' => 'assets/images/voyogo meghalaya.png',
                'category' => 'Domestic',
                'overview' => 'Explore the Abode of Clouds with living root bridges, crystal-clear Umngot River in Dawki, and misty waterfalls in Cherrapunji.',
                'highlights' => "Dawki Crystal Clear River\nMawlynnong Cleanest Village\nDouble Decker Living Root Bridge\nNohkalikai Falls",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'Guwahati to Shillong', 'description' => 'Arrive in Guwahati, visit Umiam Lake en route to Shillong.'],
                    ['day' => 'Day 2', 'title' => 'Dawki & Mawlynnong', 'description' => 'Day trip to Asia’s cleanest village and Dawki boating.'],
                    ['day' => 'Day 3', 'title' => 'Shillong to Cherrapunji', 'description' => 'Visit Elephant Falls, Mawsmai Cave, and Nohkalikai Falls.'],
                    ['day' => 'Day 4', 'title' => 'Living Root Bridge Trek', 'description' => 'Trek to Nongriat Double Decker Living Root Bridge.'],
                    ['day' => 'Day 5', 'title' => 'Departure', 'description' => 'Transfer to Guwahati Airport.'],
                ]),
                'inclusions' => "4 Nights hotel stay\nDaily breakfast\nPrivate SUV/Sedan for all transfers",
                'exclusions' => "Flights/Train tickets\nEntry fees & boating charges\nPersonal expenses",
                'status' => 1,
                'sort_order' => 8,
            ],
            [
                'title' => 'Darjeeling Special',
                'slug' => 'darjeeling-special',
                'duration' => '4D & 3N',
                'route' => 'Darjeeling (2) → Kalimpong (1)',
                'price' => '₹22,000/-',
                'image' => 'assets/images/voyogo darjelling.png',
                'category' => 'Domestic',
                'overview' => 'Wake up to Kanchenjunga sunrise views from Tiger Hill, ride the heritage Toy Train, and stroll through lush Darjeeling tea gardens.',
                'highlights' => "Tiger Hill Sunrise\nDarjeeling Himalayan Toy Train\nBatasia Loop & Ghoom Monastery\nKalimpong Pine View Nursery",
                'itinerary' => json_encode([
                    ['day' => 'Day 1', 'title' => 'NJP/Bagdogra to Darjeeling', 'description' => 'Arrive and transfer to Darjeeling hotel.'],
                    ['day' => 'Day 2', 'title' => 'Tiger Hill & Local Sightseeing', 'description' => 'Early morning Tiger Hill sunrise, Batasia Loop, and Tea Garden.'],
                    ['day' => 'Day 3', 'title' => 'Darjeeling to Kalimpong', 'description' => 'Transfer to Kalimpong and visit Deolo Hill.'],
                    ['day' => 'Day 4', 'title' => 'Departure', 'description' => 'Transfer to Bagdogra Airport / NJP Station.'],
                ]),
                'inclusions' => "3 Nights hotel accommodation\nDaily breakfast\nPrivate vehicle transfers",
                'exclusions' => "Airfare/Train fare\nToy Train ticket\nPersonal expenses",
                'status' => 1,
                'sort_order' => 9,
            ],
        ];

        foreach ($defaults as $row) {
            $this->db->insert($this->table, $row);
        }
    }

    public function get_active_packages() {
        return $this->db->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get($this->table)
            ->result();
    }

    public function get_all_packages() {
        return $this->db->order_by('sort_order', 'ASC')
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function get_by_id($id) {
        return $this->db->where('id', (int)$id)->get($this->table)->row();
    }

    public function get_by_slug($slug) {
        return $this->db->where('slug', $slug)->where('status', 1)->get($this->table)->row();
    }

    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id', (int)$id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', (int)$id)->delete($this->table);
    }

    public function generate_unique_slug($title, $exclude_id = null) {
        $base = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        if ($base === '') {
            $base = 'package';
        }
        $slug = $base;
        $i = 1;
        while (true) {
            $this->db->where('slug', $slug);
            if ($exclude_id) {
                $this->db->where('id !=', (int)$exclude_id);
            }
            if ($this->db->count_all_results($this->table) === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
