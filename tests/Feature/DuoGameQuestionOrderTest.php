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
            'pinA' => '123456',
            'pinA_confirmation' => '123456',
            'questions' => array_fill(0, 30, $question),
        ])->assertOk()
            ->assertJsonCount(30, 'questions');

        $this->getJson('/session/QST123')
            ->assertOk()
            ->assertJsonPath('questions.0.text', $question['text'])
            ->assertJsonPath('pinConfiguredA', true)
            ->assertJsonPath('pinConfiguredB', false)
            ->assertJsonMissingPath('pin_a_hash')
            ->assertJsonMissingPath('pin_b_hash');

        $this->postJson('/session/QST123/identify', [
            'role' => 'a',
            'pin' => '123456',
        ])->assertOk()
            ->assertJsonPath('role', 'a')
            ->assertJsonPath('name', 'Léa');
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

    public function test_player_pin_is_hashed_and_used_to_recover_a_role(): void
    {
        DuoSession::create([
            'code' => 'PIN123',
            'name_a' => 'Léa',
            'name_b' => 'Noé',
        ]);

        $this->postJson('/session/PIN123/identify', [
            'role' => 'b',
            'pin' => '654321',
            'pinConfirmation' => '111111',
        ])->assertUnprocessable();
        $this->assertNull(DuoSession::findOrFail('PIN123')->pin_b_hash);

        $this->postJson('/session/PIN123/identify', [
            'role' => 'b',
            'pin' => '654321',
            'pinConfirmation' => '654321',
        ])->assertOk()
            ->assertJson([
                'role' => 'b',
                'name' => 'Noé',
            ]);

        $session = DuoSession::findOrFail('PIN123');
        $this->assertNotSame('654321', $session->pin_b_hash);
        $this->assertTrue(password_verify('654321', $session->pin_b_hash));

        $this->postJson('/session/PIN123/identify', [
            'role' => 'b',
            'pin' => '654321',
        ])->assertOk()
            ->assertJsonPath('role', 'b');

        $this->postJson('/session/PIN123/identify', [
            'role' => 'b',
            'pin' => '111111',
        ])->assertUnprocessable();
    }

    public function test_creator_pin_must_be_confirmed_and_pseudos_must_be_distinct(): void
    {
        $this->postJson('/session', [
            'code' => 'PIN456',
            'nameA' => 'Léa',
            'nameB' => 'LÉA',
            'pinA' => '123456',
            'pinA_confirmation' => '123456',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('nameB');

        $this->postJson('/session', [
            'code' => 'PIN789',
            'nameA' => 'Léa',
            'nameB' => 'Noé',
            'pinA' => '123456',
            'pinA_confirmation' => '654321',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('pinA');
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

    public function test_ttt_punishment_pending_state_is_merged(): void
    {
        DuoSession::create([
            'code' => 'TTT123',
            'ttt' => [
                'seriesWinner' => 'a',
                'winnerChoiceDone' => false,
                'punishmentPending' => false,
            ],
        ]);

        $this->postJson('/session/TTT123/ttt', [
            'patch' => ['punishmentPending' => true],
        ])->assertOk()
            ->assertJsonPath('ttt.seriesWinner', 'a')
            ->assertJsonPath('ttt.punishmentPending', true);

        $this->postJson('/session/TTT123/ttt', [
            'patch' => [
                'winnerChoiceDone' => true,
                'punishmentPending' => false,
            ],
        ])->assertOk()
            ->assertJsonPath('ttt.seriesWinner', 'a')
            ->assertJsonPath('ttt.winnerChoiceDone', true)
            ->assertJsonPath('ttt.punishmentPending', false);
    }
}
