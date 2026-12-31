<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            'Listening Comprehension' => 'Being able to listen to a text read by an adult and answer questions.',
            'Oral Expression' => 'Being able to introduce oneself and take part in class discussions.',
            'Vocabulary' => 'Being able to identify and use new words learned in class.',
            'Grammar & Structures' => 'Being able to build simple sentences using correct basic structures.',
            'Memorization & Songs' => 'Being able to memorize and reproduce songs or rhymes.',
            'Engagement & Participation' => 'Being able to volunteer, participate, and work well in a team.',
            'Reading and pronunciation' => 'Able to read short French texts with accurate pronunciation.',
            'Numbers 0-100' => 'Able to recognize, say, and count numbers from 0 to 100 in French.',
        ];

        foreach ($skills as $libSkill => $criteria) {
            Skill::updateOrCreate(
                ['libSkill' => $libSkill],
                ['criteria' => $criteria],
            );

        }
    }
}
