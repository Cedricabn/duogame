<?php

namespace Tests\Feature;

use App\Models\DuoSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DuoGameQuestionOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_session_stores_the_selected_question_deck(): void
    {
        $question = [
            'theme' => 'origine',
            'label' => 'Notre origine',
            'tagClass' => 'cat-leger',
            'text' => 'Quelle aventure aimerais-tu vivre avec moi ?',
        ];

        $this->postJson('/session', [
            'code' => 'QST123',
            'nameA' => 'Léa',
            'nameB' => 'Noé',
            'questions' => array_fill(0, 30, $question),
        ])->assertOk()
            ->assertJsonCount(30, 'questions');

        $this->getJson('/session/QST123')
            ->assertOk()
            ->assertJsonPath('questions.0.text', $question['text']);
    }

    public function test_session_rejects_question_counts_outside_the_available_choices(): void
    {
        $question = [
            'theme' => 'origine',
            'label' => 'Notre origine',
            'text' => 'Question test',
        ];

        $this->postJson('/session', [
            'code' => 'BAD123',
            'questions' => array_fill(0, 31, $question),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('questions');
    }

    public function test_question_order_is_initialized_once_and_other_game_patches_are_merged(): void
    {
        DuoSession::create([
            'code' => 'ABC123',
            'game' => ['mode' => 'soft'],
        ]);

        $this->postJson('/session/ABC123/game', [
            'patch' => [
                'questionOrder' => [3, 1, 2],
                'mode' => 'hard',
            ],
        ])->assertOk()
            ->assertJsonPath('game.questionOrder', [3, 1, 2])
            ->assertJsonPath('game.mode', 'hard');

        $this->postJson('/session/ABC123/game', [
            'patch' => [
                'questionOrder' => [2, 1, 3],
                'round' => 1,
            ],
        ])->assertOk()
            ->assertJsonPath('game.questionOrder', [3, 1, 2])
            ->assertJsonPath('game.round', 1);
    }
}
