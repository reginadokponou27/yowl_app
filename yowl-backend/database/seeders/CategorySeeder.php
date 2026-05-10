<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'description' => 'Discussions about new technologies, gadgets and innovations'],
            ['name' => 'Health', 'description' => 'Wellness, fitness, nutrition and medical advice'],
            ['name' => 'Finance', 'description' => 'Investments, economy and financial management'],
            ['name' => 'Travel', 'description' => 'Destinations, travel tips and experiences'],
            ['name' => 'Cooking', 'description' => 'Recipes, culinary techniques and gastronomy'],
            ['name' => 'Sports', 'description' => 'Sports news and team discussions'],
            ['name' => 'Education', 'description' => 'Learning, training and personal development'],
            ['name' => 'Entertainment', 'description' => 'Movies, series, music and shows'],
            ['name' => 'Fashion', 'description' => 'Fashion trends and lifestyle'],
            ['name' => 'Art', 'description' => 'Artistic creation, exhibitions and culture'],
            ['name' => 'Nature', 'description' => 'Environment, ecology and planet protection'],
            ['name' => 'Automotive', 'description' => 'Cars, motorcycles and transportation vehicles'],
            ['name' => 'Real Estate', 'description' => 'Real estate market, buying and renting'],
            ['name' => 'Gaming', 'description' => 'Video games, e-sports and new releases'],
            ['name' => 'Politics', 'description' => 'Political debates and government news'],
            ['name' => 'Science', 'description' => 'Scientific discoveries and research'],
            ['name' => 'Family', 'description' => 'Parenting, child education and family life'],
            ['name' => 'Animals', 'description' => 'Pet care and life with companion animals'],
            ['name' => 'DIY', 'description' => 'DIY projects, renovation and manual work'],
            ['name' => 'Photography', 'description' => 'Photo techniques, equipment and creative sharing'],
            ['name' => 'Music', 'description' => 'Instruments, compositions and musical discovery'],
            ['name' => 'Literature', 'description' => 'Books, reviews and literary discussions'],
            ['name' => 'Gardening', 'description' => 'Horticulture, plants and outdoor landscaping'],
            ['name' => 'Lifestyle', 'description' => 'Lifestyle, trends and daily wellness']
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['name' => $categoryData['name']],
                ['description' => $categoryData['description']]
            );
        }
    }
}
