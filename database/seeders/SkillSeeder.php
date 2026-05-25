<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('skills')->insert([

            'title' => 'المهارة الختامية للبحث العلمي',

            'description' => 'مهارة متقدمة تحتوي على نشاط مدعوم بالذكاء الاصطناعي ومهمة ختامية',

            'level' => 'advanced',

            'learning_style' => 'blended',

            'sort_order' => 1,

            'is_final_skill' => true,

            'has_ai_activity' => true,

            'has_final_task' => true,

            'created_at' => now(),

            'updated_at' => now()
        ]);
    }
}