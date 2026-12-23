<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MadhyaPradeshDealersSeeder extends Seeder
{
    public function run(): void
    {
        $mpDealers = [
            [1, 'Gupta Agency', '94254 13181', 'Alirajpur'],
            [2, 'Darshan Electric & Furniture', '94254 85544', 'Alirajpur'],
            [3, 'Noble Furniture', '98931 97663', 'Alirajpur'],
            [4, 'Shankarlal Rameshchandra Panchal', '99776 07728', 'Badnagar'],
            [5, 'Gupta Furniture', '98935 41147', 'Kukshi'],
            [6, 'Gupta Radio', '73892 62905', 'Kukshi'],
            [7, 'Anand Electronics', '99771 77579', 'Sagore'],
            [8, 'Arihant Metal', '94259 19568', 'Bag'],
            [9, 'Bhadkeshwar Furniture', '99812 78411', 'Dasai'],
            [10, 'Deepak Steel', '99812 78411', 'Dasai'],
            [11, 'Chaudhary Electric', '90092 07980', 'Simrol'],
            [12, 'Dev Collection', '94248 05595', 'Nanpur'],
            [13, 'Ganesh Electronics & Furniture', '75809 78009', 'Bhatapachlana'],
            [14, 'Hari Om Furniture', '99935 02885', 'Singhana'],
            [15, 'Jaiswal Electronics', '97541 04852', 'Khargone'],
            [16, 'Jaiswal Electronics', '98267 62448', 'Mahu'],
            [17, 'Maruti Electronic & Furniture', '85168 92611', 'Rajod'],
            [18, 'Maa Hinglaj Furniture', '80134 61111', 'Dahi'],
            [19, 'Mehta Electric', '98267 63275', 'Indore'],
            [20, 'Mahavir Enterprise', '94254 13777', 'Ranapur'],
            [21, 'Navkar Furniture', '99933 91401', 'Badnawar'],
            [22, 'Nakoda Parshwanath Furniture', '98937 96075', 'Rajgadh'],
            [23, 'Raj Furniture', '73548 48851', 'Dhar'],
            [24, 'Raj Electric & Furniture', '99269 13651', 'Dharampuri'],
            [25, 'Raj Furniture', '88270 06126', 'Betma'],
            [26, 'Shree Furniture', '84629 70257', 'Manawar'],
            [27, 'Shree Ganesh Plaza', '99939 92490', 'Shipra'],
            [28, 'Shubham Furniture', '99262 07585', 'Dhamnod'],
            [29, 'Tirupati Enterprise', '98272 29126', 'Khandwa'],
            [30, 'Tarun Furniture', '99264 87251', 'Rajpur'],
            [31, 'Jaiswal Electronics', '88906 70252', 'Bhawani Mandi'],
            [32, 'Indiwood Furniture', '78693 69789', 'Indore'],
            [33, 'Sai Darbar Electric & Furniture', '96449 70707', 'Thikri'],
            [34, 'Maa Baneshwari Furniture', '78987 95082', 'Kesur'],
            [35, 'Shailja Furniture', '93896 07563', 'Khategaon'],
            [36, 'Dhanshree Agency', '87707 93729', 'Jaora'],
            [37, 'Krishna Furniture', '94240 04014', 'Dhar'],
            [38, 'Laxmi Radio', '98260 50260', 'Burhanpur'],
            [39, 'Taha Furniture', '81095 06083', 'Khandwa'],
            [40, 'Bulbul Electric & Furniture', '88179 97734', 'Indore'],
            [41, 'Goodwill Departmental Store', '79998 83944', 'Betul'],
            [42, 'Gunjan Furniture', '99771 77579', 'Harda'],
            [43, 'Qutbi Furniture', '90393 56113', 'Badwani'],
            [44, 'Balaji Appalaincies', '91118 62023', 'Dharad'],
            [45, 'Porwal Metal', '94607 78876', 'Bhawani Mandi'],
            [46, 'Anand Furniture', '70000 43960', 'Ratlam'],
            [47, 'Sandip Marketing', '93005 08835', 'Dewas'],
            [48, 'Mahadev Furniture', '99264 92570', 'Harsud'],
            [49, 'S.S. Marketing', '98260 17449', 'Indore'],
            [50, 'Rakesh Furniture', '90395 14560', 'Ujjain'],
            [51, 'Sudarshan Home Décor', '98262 91580', 'Narmadapuram'],
            [52, 'Sankhala Traders', '98936 35566', 'Ghosala'],
            [53, 'Dhakad Furniture', '82108 56276', 'Sagore'],
            [54, 'Atlas Furniture', '93014 82345', 'Ujjain'],
            [55, 'Madhuram Electric', '98268 41303', 'Dahi'],
            [56, 'Ramam Furniture', '99772 14870', 'Rau'],
            [57, 'Sapna Electric', '81099 20223', 'Kasrawad'],
            [58, 'Pune Furniture', '85299 75353', 'Banswara'],
            [59, 'Shree Balaji Furniture', '83050 79811', 'Ratlam'],
            [60, 'Prajapati Furniture', '98260 51177', 'Sandwa'],
            [61, 'Shivam Furniture', '98278 10115', 'Umarban'],
            [62, 'Om Furniture', '98937 54547', 'Anjad'],
            [63, 'Laxmi Furniture', '89622 23244', 'Sajalpur'],
            [64, 'Sudarshan Furniture', '70008 99383', 'Hosangabad'],
            [65, 'Hiramoti Sales', '78981 02267', 'Khalgad'],
            [66, 'Supreme Furniture', '93437 10012', 'Maheshwar'],
            [67, 'Patidar Electric', '98930 16162', 'Manawar'],
            [68, 'Shivam Furniture', '97529 27640', 'Hatpipaliya'],
            [69, 'Vijayvargiy Furniture', '94254 37171', 'Shivpuri'],
            [70, 'PK Steel', '94254 86551', 'Thandla'],
            [71, 'Dhiraj Steel', '99770 76490', 'Mandleshwar'],
            [72, 'Gurunanak Furniture', '88270 06126', 'Betma'],
            [73, 'Makati Furniture', '99264 76859', 'Manawar'],
            [74, 'Rajda Furniture', '98270 47362', 'Ratlam'],
        ];

        DB::transaction(function () use ($mpDealers) {
            foreach ($mpDealers as [$sortOrder, $name, $phone, $city]) {
                $existing = DB::table('dealers')
                    ->where('state_tab', 'Madhya Pradesh')
                    ->where('sort_order', $sortOrder)
                    ->first();

                $payload = [
                    'state_tab' => 'Madhya Pradesh',
                    'state' => 'Madhya Pradesh',
                    'city' => $city,
                    'city_slug' => Str::slug($city),
                    'name' => $name,
                    'phone' => $phone,
                    'sort_order' => $sortOrder,
                    'is_active' => 1,
                    'updated_at' => now(),
                ];

                if ($existing) {
                    DB::table('dealers')->where('id', $existing->id)->update($payload);
                } else {
                    $payload['created_at'] = now();
                    DB::table('dealers')->insert($payload);
                }
            }
        });
    }
}
