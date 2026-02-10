<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\FamilyTree;
use App\Models\Generation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FamilyTreeSeeder extends Seeder
{
    // Arabic name parts for generating 5-word names
    private array $arabicNameParts = [
        'عبد', 'أبو', 'بن', 'آل', 'ابن', 'أم', 'الشيخ', 'السيد', 'الحاج',
        'الدكتور', 'المهندس', 'الأستاذ', 'الشريف', 'الأمير', 'السلطان'
    ];

    // Arabic surnames/family names
    private array $arabicSurnames = [
        'العتيبي', 'الدوسري', 'القحطاني', 'الشمري', 'المطيري', 'الحربي', 'العنزي',
        'الغامدي', 'الزهراني', 'البقمي', 'السبيعي', 'الرشيدي', 'المالكي', 'الشهراني',
        'الجهني', 'البلوي', 'الحارثي', 'الغامدي', 'الشهري', 'الأحمدي'
    ];

    // English first names for email generation
    private array $englishMaleNames = [
        'mohammed', 'ahmad', 'abdullah', 'ali', 'omar', 'khalid', 'saeed', 'ibrahim',
        'yousef', 'hassan', 'hussein', 'abdulrahman', 'abdulaziz', 'fahad', 'sultan',
        'nasser', 'saleh', 'adel', 'majed', 'faisal'
    ];

    private array $englishFemaleNames = [
        'fatima', 'aisha', 'mariam', 'noura', 'sarah', 'hind', 'mona', 'layla',
        'rana', 'salma', 'lina', 'jawaher', 'nouf', 'reem', 'dana',
        'amal', 'haya', 'latifa', 'munira', 'jawhara'
    ];

    /**
     * Generate a 5-word Arabic name
     *
     * @param string $gender 'Male' or 'Female'
     * @return string
     */
    private function generateFiveWordName(string $gender): string
    {
        $nameArray = [];

        // First name (from original arrays)
        if ($gender === 'Male') {
            $maleNames = [
                'محمد', 'أحمد', 'عبدالله', 'علي', 'عمر', 'خالد', 'سعيد', 'إبراهيم',
                'يوسف', 'حسن', 'حسين', 'عبدالرحمن', 'عبدالعزيز', 'فهد', 'سلطان',
                'ناصر', 'صالح', 'عادل', 'ماجد', 'فيصل'
            ];
            $nameArray[] = $maleNames[array_rand($maleNames)];
        } else {
            $femaleNames = [
                'فاطمة', 'عائشة', 'مريم', 'نورة', 'سارة', 'هند', 'منى', 'ليلى',
                'رنا', 'سلمى', 'لينا', 'جواهر', 'نوف', 'ريم', 'دانة',
                'أمل', 'هيا', 'لطيفة', 'منيرة', 'الجوهرة'
            ];
            $nameArray[] = $femaleNames[array_rand($femaleNames)];
        }

        // Add 3 name parts
        for ($i = 0; $i < 3; $i++) {
            $nameArray[] = $this->arabicNameParts[array_rand($this->arabicNameParts)];
        }

        // Add surname
        $nameArray[] = $this->arabicSurnames[array_rand($this->arabicSurnames)];

        return implode(' ', $nameArray);
    }

    /**
     * Generate an English email address
     *
     * @param string $gender 'Male' or 'Female'
     * @return string
     */
    private function generateEnglishEmail(string $gender): string
    {
        $name = $gender === 'Male'
            ? $this->englishMaleNames[array_rand($this->englishMaleNames)]
            : $this->englishFemaleNames[array_rand($this->englishFemaleNames)];

        $domains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'example.com'];
        $domain = $domains[array_rand($domains)];

        return $name . rand(100, 999) . '@' . $domain;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if we have generations, if not create a default one
        $generation = Generation::first();
        if (!$generation) {
            $generation = new Generation();
            $generation->color = '#3498db';
            $generation->save();

            // Add translation for the generation name
            DB::table('translations')->insert([
                'translatable_type' => Generation::class,
                'translatable_id' => $generation->id,
                'locale' => 'ar',
                'field' => 'name',
                'text' => 'الجيل الأول'
            ]);
        }

        // Check if we have branches, if not create a default one
        $branch = Branch::first();
        if (!$branch) {
            $branch = new Branch();
            $branch->save();

            // Add translation for the branch name
            DB::table('translations')->insert([
                'translatable_type' => Branch::class,
                'translatable_id' => $branch->id,
                'locale' => 'ar',
                'field' => 'name',
                'text' => 'الفرع الرئيسي'
            ]);
        }

        // Arabic male names
        $maleNames = [
            'محمد', 'أحمد', 'عبدالله', 'علي', 'عمر', 'خالد', 'سعيد', 'إبراهيم',
            'يوسف', 'حسن', 'حسين', 'عبدالرحمن', 'عبدالعزيز', 'فهد', 'سلطان',
            'ناصر', 'صالح', 'عادل', 'ماجد', 'فيصل'
        ];

        // Arabic female names
        $femaleNames = [
            'فاطمة', 'عائشة', 'مريم', 'نورة', 'سارة', 'هند', 'منى', 'ليلى',
            'رنا', 'سلمى', 'لينا', 'جواهر', 'نوف', 'ريم', 'دانة',
            'أمل', 'هيا', 'لطيفة', 'منيرة', 'الجوهرة'
        ];

        // Create parent records (first generation)
        $parents = [];
        for ($i = 0; $i < 5; $i++) {
            // Create father
            $father = FamilyTree::create([
                'generation_id' => $generation->id,
                'branch_id' => $branch->id,
                'name' => $this->generateFiveWordName('Male'),
                'birth_year' => rand(1940, 1970),
                'gender' => 'Male',
                'is_live' => rand(0, 1),
                'birth_date' => now()->subYears(rand(50, 80))->format('Y-m-d'),
                'email' => $this->generateEnglishEmail('Male'),
                'notes' => 'تم إنشاؤه بواسطة البذور'
            ]);

            // Create mother
            $mother = FamilyTree::create([
                'generation_id' => $generation->id,
                'branch_id' => $branch->id,
                'name' => $this->generateFiveWordName('Female'),
                'birth_year' => rand(1945, 1975),
                'gender' => 'Female',
                'is_live' => rand(0, 1),
                'birth_date' => now()->subYears(rand(45, 75))->format('Y-m-d'),
                'email' => $this->generateEnglishEmail('Female'),
                'notes' => 'تم إنشاؤها بواسطة البذور'
            ]);

            $parents[] = ['father' => $father, 'mother' => $mother];
        }

        // Create children for each parent pair
        foreach ($parents as $parentPair) {
            $father = $parentPair['father'];
            $mother = $parentPair['mother'];

            // Create 2-4 children for each parent pair
            $numChildren = rand(2, 4);
            for ($j = 0; $j < $numChildren; $j++) {
                // Randomly decide gender
                $gender = rand(0, 1) ? 'Male' : 'Female';
                $name = $this->generateFiveWordName($gender);

                FamilyTree::create([
                    'generation_id' => $generation->id,
                    'branch_id' => $branch->id,
                    'parent_id' => $father->id, // Set father as parent
                    'name' => $name,
                    'birth_year' => rand(1970, 2000),
                    'gender' => $gender,
                    'is_live' => 1,
                    'birth_date' => now()->subYears(rand(20, 50))->format('Y-m-d'),
                    'email' => $this->generateEnglishEmail($gender),
                    'phone' => '05' . rand(10000000, 99999999),
                    'notes' => 'ابن/ابنة ' . $father->name . ' و ' . $mother->name
                ]);
            }
        }
    }
}
