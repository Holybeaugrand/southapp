<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\GroupCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        // Seed categories first
        foreach (GroupCategory::defaultCategories() as $cat) {
            GroupCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
        $this->command->info('Group categories seeded.');

        $categories = GroupCategory::pluck('id', 'slug')->toArray();

        $groups = [
            [
                'title' => 'Johannesburg Congolese Community',
                'category' => 'community-support',
                'short_description' => 'A welcoming community for Congolese people living in Johannesburg',
                'description' => "Connect with fellow Congolese in Johannesburg! We organize regular meetups, cultural events, and provide support for newcomers.\n\nActivities include:\n- Monthly community dinners\n- Traditional dance and music events\n- Language exchange (French, Lingala, Swahili)\n- Support for new arrivals\n- Celebrations of Congolese holidays\n\nEveryone is welcome! Join us to stay connected to our culture while building a new life in South Africa.",
                'location' => 'Johannesburg, Gauteng',
                'whatsapp' => '081 234 5678',
                'contact_name' => 'Marie Kabongo',
                'members_count' => 245,
                'sort_order' => 10,
            ],
            [
                'title' => 'Congolese Professionals Network',
                'category' => 'professional',
                'short_description' => 'Networking for Congolese professionals and entrepreneurs',
                'description' => "A professional network for Congolese professionals, entrepreneurs, and business owners in South Africa.\n\nWe offer:\n- Business networking events\n- Job opportunity sharing\n- Mentorship programs\n- Professional development workshops\n- Investment and partnership opportunities\n\nConnect with other professionals and grow your career or business!",
                'location' => 'Pretoria & Johannesburg',
                'whatsapp' => '082 345 6789',
                'contact_name' => 'Jean-Pierre Mulumba',
                'members_count' => 128,
                'sort_order' => 20,
            ],
            [
                'title' => 'Congolese Students Association',
                'category' => 'youth',
                'short_description' => 'Supporting Congolese students in South African universities',
                'description' => "A support group for Congolese students studying at South African universities and colleges.\n\nServices:\n- Academic support and tutoring\n- Accommodation assistance\n- Visa and study permit guidance\n- Social events and networking\n- Career counseling\n\nJoin us to connect with fellow students and succeed in your studies!",
                'location' => 'University campuses across Gauteng',
                'whatsapp' => '083 456 7890',
                'contact_name' => 'Grace Tshibangu',
                'members_count' => 89,
                'sort_order' => 15,
            ],
            [
                'title' => 'Kinois Football Club',
                'category' => 'sports',
                'short_description' => 'Football team for Congolese youth in Soweto',
                'description' => "A football club bringing together young Congolese players in Soweto. We compete in local leagues and organize friendly matches.\n\nTraining sessions:\n- Tuesdays & Thursdays: 5pm–7pm\n- Saturdays: 9am–12pm\n\nLocation: Dobsonville Stadium, Soweto\n\nAll skill levels welcome! Come play, make friends, and stay active.",
                'location' => 'Soweto, Johannesburg',
                'whatsapp' => '084 567 8901',
                'contact_name' => 'Coach Patrick',
                'members_count' => 42,
                'sort_order' => 5,
            ],
            [
                'title' => 'French-Lingala Language Exchange',
                'category' => 'education',
                'short_description' => 'Practice French and Lingala with native speakers',
                'description' => "A language exchange group for practicing French and Lingala. Perfect for both Congolese wanting to improve their French and South Africans wanting to learn Congolese languages.\n\nMeeting schedule:\n- Wednesdays: 6pm–8pm at Sunnyside Library\n\nWe provide:\n- Conversation practice\n- Beginner classes\n- Cultural exchange\n- Free learning materials\n\nAll levels welcome!",
                'location' => 'Sunnyside, Pretoria',
                'whatsapp' => '085 678 9012',
                'contact_name' => 'Claudine Mpoyi',
                'members_count' => 67,
                'sort_order' => 8,
            ],
            [
                'title' => 'Congolese Gospel Choir',
                'category' => 'arts-culture',
                'short_description' => 'Worship through Congolese gospel music',
                'description' => "A choir dedicated to Congolese gospel music and worship. We perform at churches, weddings, and community events.\n\nRehearsals:\n- Fridays: 6pm–9pm\n- Sundays: 2pm–5pm\n\nLocation: Yeoville Community Center\n\nJoin us to praise God through the beautiful sounds of Congolese gospel!",
                'location' => 'Yeoville, Johannesburg',
                'whatsapp' => '086 789 0123',
                'contact_name' => 'Pastor Daniel',
                'members_count' => 35,
                'sort_order' => 12,
            ],
            [
                'title' => 'Mothers Support Circle',
                'category' => 'community-support',
                'short_description' => 'Support group for Congolese mothers in South Africa',
                'description' => "A safe space for Congolese mothers to share experiences, advice, and support. We discuss parenting, education, health, and family matters.\n\nMeeting format:\n- Bi-weekly gatherings\n- Childcare provided during meetings\n- WhatsApp support group\n- Resource sharing\n\nJoin us to connect with other mothers and build your support network!",
                'location' => 'Hillbrow & Surrounding Areas',
                'whatsapp' => '087 890 1234',
                'contact_name' => 'Mama Esther',
                'members_count' => 56,
                'sort_order' => 18,
            ],
            [
                'title' => 'Rumba & Ndulelo Dance Crew',
                'category' => 'arts-culture',
                'short_description' => 'Learn traditional and modern Congolese dance',
                'description' => "Dance group teaching traditional Congolese dances including Rumba, Soukous, and Ndulelo. We perform at cultural events and festivals.\n\nClasses:\n- Beginners: Saturdays 10am–12pm\n- Intermediate/Advanced: Saturdays 2pm–5pm\n\nAll ages welcome! No experience needed for beginner classes.",
                'location' => 'Pretoria CBD',
                'whatsapp' => '088 901 2345',
                'contact_name' => 'Choreographer Felly',
                'members_count' => 48,
                'sort_order' => 14,
            ],
        ];

        foreach ($groups as $group) {
            $catSlug = $group['category'];
            unset($group['category']);

            Group::create(array_merge($group, [
                'group_category_id' => $categories[$catSlug] ?? null,
                'slug' => Str::slug($group['title']) . '-' . Str::random(5),
                'status' => 'active',
            ]));
        }

        $this->command->info(count($groups) . ' demo groups created.');
    }
}
