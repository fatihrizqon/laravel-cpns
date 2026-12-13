<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_filters_preserve_zero_and_combine_with_other_fields(): void
    {
        $this->seed();
        $this->actingAs(User::whereUsername('administrator')->firstOrFail());
        $root = Category::create(['name' => 'Tes', 'code' => 'TWK', 'is_scored_root' => true]);
        foreach (['mudah', 'sulit'] as $level) {
            $question = Question::create([
                'q_key' => $level, 'category_id' => $root->id, 'scored_root_id' => $root->id,
                'body' => $level, 'difficulty' => $level,
            ]);
        }
        $question->options()->create(['label' => 'F', 'body' => 'Enam', 'score' => 0]);
        $question->options()->create(['label' => 'A', 'body' => 'Satu', 'score' => 5]);

        $this->get(route('questions.index', ['filters' => [
            'scored_root_id' => $root->id, 'difficulty' => 'sulit', 'stimulus_id' => 'false',
        ]]))->assertOk()->assertViewHas('models', fn ($rows) => $rows->total() === 1 && $rows->first()->is($question));

        $this->get(route('question-options.index', ['filters' => ['score' => '0']]))
            ->assertOk()->assertSee('value="0" selected', false)
            ->assertViewHas('models', fn ($rows) => $rows->total() === 1 && $rows->first()->label === 'F');

        foreach (['users' => 'email_verified_at', 'categories' => 'parent_id', 'stimuli' => 'image', 'packages' => 'shuffle_options'] as $name => $field) {
            $this->get(route($name.'.index', ['per-page' => 20, 'page' => 2]))
                ->assertOk()->assertSee("filters[$field]")->assertSee(route($name.'.index', ['per-page' => 20]));
        }
    }
}
