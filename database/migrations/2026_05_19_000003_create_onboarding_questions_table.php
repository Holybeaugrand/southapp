<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('onboarding_questions', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->string('category')->default('general'); // general, terminology, expression, location, lifestyle
            $table->string('difficulty')->default('easy');  // easy, medium, hard
            $table->unsignedTinyInteger('weight')->default(1);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('onboarding_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('onboarding_questions')->cascadeOnDelete();
            $table->string('text');
            $table->boolean('is_correct')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['question_id', 'sort_order']);
        });

        // Seed default cultural questions (Brazzaville / Republic of Congo)
        $now = now();

        $questions = [
            [
                'question'   => 'Quel fleuve traverse la ville de Brazzaville ?',
                'category'   => 'location',
                'difficulty' => 'easy',
                'weight'     => 1,
                'answers'    => [
                    ['text' => 'Le fleuve Congo',   'is_correct' => true],
                    ['text' => 'Le Nil',             'is_correct' => false],
                    ['text' => 'Le Niger',           'is_correct' => false],
                    ['text' => 'La Sangha',          'is_correct' => false],
                ],
            ],
            [
                'question'   => 'Que signifie "Mbote" en lingala ?',
                'category'   => 'terminology',
                'difficulty' => 'easy',
                'weight'     => 1,
                'answers'    => [
                    ['text' => 'Bonjour / Salut',   'is_correct' => true],
                    ['text' => 'Merci',              'is_correct' => false],
                    ['text' => 'Au revoir',          'is_correct' => false],
                    ['text' => 'Comment tu t\'appelles ?', 'is_correct' => false],
                ],
            ],
            [
                'question'   => 'Quel est le surnom populaire de la ville de Brazzaville ?',
                'category'   => 'location',
                'difficulty' => 'easy',
                'weight'     => 1,
                'answers'    => [
                    ['text' => 'Brazza',             'is_correct' => true],
                    ['text' => 'Kinshasa la Belle',  'is_correct' => false],
                    ['text' => 'La Savane',          'is_correct' => false],
                    ['text' => 'La Perle',           'is_correct' => false],
                ],
            ],
            [
                'question'   => 'Quel plat à base de feuilles est très populaire en République du Congo ?',
                'category'   => 'lifestyle',
                'difficulty' => 'easy',
                'weight'     => 1,
                'answers'    => [
                    ['text' => 'Saka-saka (pondu)', 'is_correct' => true],
                    ['text' => 'Thiéboudienne',      'is_correct' => false],
                    ['text' => 'Jollof rice',        'is_correct' => false],
                    ['text' => 'Tagine',             'is_correct' => false],
                ],
            ],
            [
                'question'   => 'Quel est le préfixe téléphonique de la République du Congo ?',
                'category'   => 'general',
                'difficulty' => 'easy',
                'weight'     => 1,
                'answers'    => [
                    ['text' => '+242',               'is_correct' => true],
                    ['text' => '+243',               'is_correct' => false],
                    ['text' => '+237',               'is_correct' => false],
                    ['text' => '+241',               'is_correct' => false],
                ],
            ],
            [
                'question'   => 'Comment appelle-t-on les habitants de Brazzaville ?',
                'category'   => 'location',
                'difficulty' => 'medium',
                'weight'     => 1,
                'answers'    => [
                    ['text' => 'Brazzavillois',      'is_correct' => true],
                    ['text' => 'Kinois',             'is_correct' => false],
                    ['text' => 'Congolois',          'is_correct' => false],
                    ['text' => 'Brazzoiens',         'is_correct' => false],
                ],
            ],
        ];

        foreach ($questions as $idx => $q) {
            $qId = DB::table('onboarding_questions')->insertGetId([
                'question'   => $q['question'],
                'category'   => $q['category'],
                'difficulty' => $q['difficulty'],
                'weight'     => $q['weight'],
                'is_active'  => true,
                'sort_order' => $idx,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($q['answers'] as $aIdx => $a) {
                DB::table('onboarding_answers')->insert([
                    'question_id' => $qId,
                    'text'        => $a['text'],
                    'is_correct'  => $a['is_correct'],
                    'sort_order'  => $aIdx,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('onboarding_answers');
        Schema::dropIfExists('onboarding_questions');
    }
};
