<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jamoa a'zolari: Founder bloki + "Associate Senior Advisors" kartalari.
     * Admin CRUD (admin/team) orqali tahrirlanadi. Default qatorlar 3 tilda.
     */
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5)->default('en');
            $table->boolean('is_founder')->default(false);
            $table->string('name');
            $table->string('role')->nullable();
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->index(['locale', 'is_founder', 'sort_order']);
        });

        $now = now();
        $rows = [];

        $founder = [
            'en' => [
                'name' => 'Laziz Sherovatov',
                'role' => 'Financial & Investment Advisor',
                'description' => 'A finance and investment professional with 8+ years of experience in financial modeling, investment analysis, feasibility studies and independent financial-economic review of investment projects.',
            ],
            'ru' => [
                'name' => 'Лазиз Шероватов',
                'role' => 'Финансовый и инвестиционный советник',
                'description' => 'Специалист в сфере финансов и инвестиций с опытом работы более 8 лет в финансовом моделировании, инвестиционном анализе, подготовке ТЭО и независимой финансово-экономической экспертизе инвестиционных проектов.',
            ],
            'uz' => [
                'name' => 'Laziz Sherovatov',
                'role' => 'Moliyaviy va investitsiya maslahatchisi',
                'description' => 'Moliya va investitsiyalar sohasidagi mutaxassis, moliyaviy modellashtirish, investitsiya tahlili, TIA va investitsiya loyihalarining mustaqil moliyaviy-iqtisodiy ekspertizasida 8 yildan ortiq tajribaga ega.',
            ],
        ];

        foreach ($founder as $locale => $m) {
            $rows[] = [
                'locale' => $locale, 'is_founder' => true, 'name' => $m['name'],
                'role' => $m['role'], 'description' => $m['description'], 'photo' => null,
                'sort_order' => 0, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now,
            ];
        }

        $advisors = [
            [
                'en' => ['Dr. Bekzod Akhmedov', 'Industrial Operations & Investment Projects', '25+ years of experience in industrial development, operations and project execution across manufacturing sectors.'],
                'ru' => ['Д-р Бекзод Ахмедов', 'Промышленные операции и инвестиционные проекты', 'Более 25 лет опыта в развитии промышленности, операционной деятельности и реализации проектов в производственных отраслях.'],
                'uz' => ['Dr. Bekzod Akhmedov', 'Sanoat operatsiyalari va investitsiya loyihalari', 'Ishlab chiqarish tarmoqlarida sanoatni rivojlantirish, operatsiyalar va loyihalarni amalga oshirish bo‘yicha 25+ yillik tajriba.'],
            ],
            [
                'en' => ['Alisher Kadirov', 'Automotive Industry & Localization', '20+ years of experience in the automotive industry, including localization, production and supply chain development.'],
                'ru' => ['Алишер Кадыров', 'Автомобильная промышленность и локализация', 'Более 20 лет опыта в автомобильной промышленности, включая локализацию, производство и развитие цепочек поставок.'],
                'uz' => ['Alisher Kadirov', 'Avtomobilsozlik va mahalliylashtirish', 'Avtomobilsozlik sohasida 20+ yillik tajriba, jumladan mahalliylashtirish, ishlab chiqarish va ta’minot zanjirini rivojlantirish.'],
            ],
            [
                'en' => ['Dilrabo Karimova', 'Data Analytics & Digital Solutions', '15+ years of experience in data analytics, financial modeling and digital solutions for business and investment projects.'],
                'ru' => ['Дильрабо Каримова', 'Аналитика данных и цифровые решения', 'Более 15 лет опыта в аналитике данных, финансовом моделировании и цифровых решениях для бизнес- и инвестиционных проектов.'],
                'uz' => ['Dilrabo Karimova', 'Ma’lumotlar tahlili va raqamli yechimlar', 'Ma’lumotlar tahlili, moliyaviy modellashtirish va biznes hamda investitsiya loyihalari uchun raqamli yechimlar sohasida 15+ yillik tajriba.'],
            ],
            [
                'en' => ['Rustam Yusupov', 'Mining & Metallurgy', '20+ years of experience in mining project evaluation, resource economics and industrial development.'],
                'ru' => ['Рустам Юсупов', 'Горнодобывающая отрасль и металлургия', 'Более 20 лет опыта в оценке горнодобывающих проектов, экономике ресурсов и промышленном развитии.'],
                'uz' => ['Rustam Yusupov', 'Konchilik va metallurgiya', 'Konchilik loyihalarini baholash, resurs iqtisodiyoti va sanoat rivojlanishi bo‘yicha 20+ yillik tajriba.'],
            ],
            [
                'en' => ['Feruza Rakhimova', 'Manufacturing & Operational Excellence', '18+ years of experience in manufacturing strategy, production economics and operational performance improvement.'],
                'ru' => ['Феруза Рахимова', 'Производство и операционная эффективность', 'Более 18 лет опыта в производственной стратегии, экономике производства и повышении операционной эффективности.'],
                'uz' => ['Feruza Rakhimova', 'Ishlab chiqarish va operatsion samaradorlik', 'Ishlab chiqarish strategiyasi, ishlab chiqarish iqtisodiyoti va operatsion samaradorlikni oshirish bo‘yicha 18+ yillik tajriba.'],
            ],
            [
                'en' => ['Timur Alimov', 'Investment & Corporate Finance', '15+ years of experience in investment analysis, project finance and corporate finance advisory.'],
                'ru' => ['Тимур Алимов', 'Инвестиции и корпоративные финансы', 'Более 15 лет опыта в инвестиционном анализе, проектном финансировании и корпоративных финансах.'],
                'uz' => ['Timur Alimov', 'Investitsiyalar va korporativ moliya', 'Investitsiya tahlili, loyiha moliyalashtirish va korporativ moliya bo‘yicha 15+ yillik tajriba.'],
            ],
        ];

        foreach ($advisors as $i => $locales) {
            foreach ($locales as $locale => $data) {
                $rows[] = [
                    'locale' => $locale, 'is_founder' => false, 'name' => $data[0],
                    'role' => $data[1], 'description' => $data[2], 'photo' => null,
                    'sort_order' => $i + 1, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now,
                ];
            }
        }

        DB::table('team_members')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
