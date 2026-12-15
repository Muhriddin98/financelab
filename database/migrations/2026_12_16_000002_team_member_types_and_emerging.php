<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * team_members: is_founder → type (founder / advisor / emerging).
     * + "Emerging talent" uchun 3 ta default karta (3 tilda).
     */
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->string('type', 20)->default('advisor')->after('locale');
        });

        DB::table('team_members')->where('is_founder', true)->update(['type' => 'founder']);
        DB::table('team_members')->where('is_founder', false)->update(['type' => 'advisor']);

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn('is_founder');
        });

        $now = now();
        $rows = [];
        $emerging = [
            [
                'en' => ['Jasur Tursunov', 'Financial Modeling & Investment Analysis', 'Early-career analyst supporting financial modeling, feasibility studies and investment research.'],
                'ru' => ['Жасур Турсунов', 'Финансовое моделирование и инвестиционный анализ', 'Молодой аналитик: поддержка финансового моделирования, ТЭО и инвестиционных исследований.'],
                'uz' => ['Jasur Tursunov', 'Moliyaviy modellashtirish va investitsiya tahlili', 'Moliyaviy modellashtirish, TIA va investitsiya tadqiqotlarini qo‘llab-quvvatlovchi yosh tahlilchi.'],
            ],
            [
                'en' => ['Malika Saidova', 'Data Analytics & Business Intelligence', 'Junior analyst working with SQL, Power BI dashboards and business data analysis.'],
                'ru' => ['Малика Саидова', 'Аналитика данных и бизнес-аналитика', 'Начинающий аналитик: работа с SQL, дашбордами Power BI и анализом бизнес-данных.'],
                'uz' => ['Malika Saidova', 'Ma’lumotlar tahlili va biznes-analitika', 'SQL, Power BI dashboardlari va biznes ma’lumotlarini tahlil qilish bilan ishlovchi yosh tahlilchi.'],
            ],
            [
                'en' => ['Aziz Karimov', 'Feasibility Studies & Project Economics', 'Research associate contributing to feasibility assessments, market analysis and project economics.'],
                'ru' => ['Азиз Каримов', 'Технико-экономические обоснования и экономика проектов', 'Исследователь: участие в оценке реализуемости, анализе рынка и экономике проектов.'],
                'uz' => ['Aziz Karimov', 'Texnik-iqtisodiy asoslash va loyiha iqtisodiyoti', 'Asoslilikni baholash, bozor tahlili va loyiha iqtisodiyotiga hissa qo‘shuvchi tadqiqotchi.'],
            ],
        ];

        foreach ($emerging as $i => $locales) {
            foreach ($locales as $locale => $data) {
                $rows[] = [
                    'locale' => $locale, 'type' => 'emerging', 'name' => $data[0],
                    'role' => $data[1], 'description' => $data[2], 'photo' => null,
                    'sort_order' => $i + 1, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now,
                ];
            }
        }

        DB::table('team_members')->insert($rows);
    }

    public function down(): void
    {
        DB::table('team_members')->where('type', 'emerging')->delete();

        Schema::table('team_members', function (Blueprint $table) {
            $table->boolean('is_founder')->default(false)->after('locale');
        });

        DB::table('team_members')->where('type', 'founder')->update(['is_founder' => true]);

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
