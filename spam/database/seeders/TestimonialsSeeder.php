<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use Carbon\Carbon;

class TestimonialsSeeder extends Seeder
{
    public function run()
    {
        $testimonials = [
            [
                'name' => 'Dr. Maria Santos',
                'email' => 'maria.santos@dentalclinic.com',
                'message' => 'Natura System has been our trusted partner for over 15 years. The quality of their porcelain teeth is exceptional, and our patients consistently praise the natural appearance and comfort. The Luxopal CLH series has revolutionized our practice.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(30),
            ],
            [
                'name' => 'Dr. James Rodriguez',
                'email' => 'j.rodriguez@smilecare.ph',
                'message' => 'As a prosthodontist, I demand the highest quality materials. Natura\'s artificial teeth provide excellent aesthetics and durability. My patients love the natural look, and I appreciate the consistent quality and reliable delivery.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(25),
            ],
            [
                'name' => 'Dr. Sarah Chen',
                'email' => 'sarah.chen@moderndentallab.com',
                'message' => 'The precision and craftsmanship of Natura products are outstanding. We\'ve been using their acrylic teeth for complex cases, and the results exceed our expectations every time. Excellent customer support too!',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(20),
            ],
            [
                'name' => 'Dr. Michael Thompson',
                'email' => 'mthompson@dentalexcellence.com',
                'message' => 'Natura System\'s century of experience really shows in their products. The fluorescent properties of their teeth create incredibly lifelike restorations. Our lab technicians love working with these materials.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(18),
            ],
            [
                'name' => 'Dr. Lisa Fernandez',
                'email' => 'lisa.f@premiumdental.ph',
                'message' => 'Outstanding quality and service! The Orbital series has been a game-changer for our practice. Patients are amazed by the natural appearance, and the durability is impressive. Highly recommend Natura System.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(15),
            ],
            [
                'name' => 'Dr. Robert Kim',
                'email' => 'robert.kim@advanceddental.com',
                'message' => 'We\'ve tried many brands over the years, but Natura consistently delivers superior results. The cross-linked artificial teeth are incredibly strong, and the color matching is perfect. Professional service from start to finish.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(12),
            ],
            [
                'name' => 'Dr. Angela Martinez',
                'email' => 'a.martinez@familydental.ph',
                'message' => 'Natura\'s commitment to innovation is evident in every product. The CAD-CAM compatibility has streamlined our workflow significantly. Patients consistently compliment the natural feel and appearance of their restorations.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(10),
            ],
            [
                'name' => 'Dr. David Wilson',
                'email' => 'dwilson@elitedental.com',
                'message' => 'Exceptional products backed by over 100 years of expertise. The vacuum-fired porcelain teeth are simply the best in the market. Our practice has grown significantly since partnering with Natura System.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(8),
            ],
            [
                'name' => 'Dr. Carmen Reyes',
                'email' => 'carmen.reyes@dentalstudio.ph',
                'message' => 'The attention to detail in Natura products is remarkable. Every tooth is crafted to perfection, and the shade matching system makes our work so much easier. Patients love the results, and so do we!',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(6),
            ],
            [
                'name' => 'Dr. Thomas Anderson',
                'email' => 'tanderson@prostheticsdental.com',
                'message' => 'Natura System has set the gold standard in dental materials. The durability and aesthetics of their products are unmatched. After 20 years in practice, I can confidently say they\'re the best choice for quality restorations.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(4),
            ],
            [
                'name' => 'Dr. Jennifer Lopez',
                'email' => 'j.lopez@cosmeticdental.ph',
                'message' => 'Working with Natura has elevated our cosmetic dentistry practice. The natural fluorescence and translucency of their porcelain teeth create stunning, lifelike smiles. Our patients are thrilled with the results!',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'name' => 'Dr. Mark Johnson',
                'email' => 'mjohnson@dentalinnovations.com',
                'message' => 'The German engineering and Philippine craftsmanship combination is perfect. Natura\'s products offer the reliability we need and the aesthetics our patients demand. Truly a world-class dental solution.',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(1),
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Contact::create($testimonial);
        }
    }
} 