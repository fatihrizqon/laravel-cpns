<?php

use App\Models\Attempt;
use App\Models\Category;
use App\Models\Package;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_to_logout(): void
    {
        $this->get('/exam')->assertRedirect(route('login'));
        $this->post('/register', ['username' => 'uat', 'email' => 'uat@example.com', 'name' => 'UAT', 'password' => 'Password123', 'password_confirmation' => 'Password123'])->assertRedirect(route('login'));
        $this->post('/login', ['login' => 'uat', 'password' => 'Password123'])->assertRedirect();
        $this->get('/dashboard')->assertOk();
        $this->get('/profile')->assertOk();
        $this->withSession(['question_import_demo' => 'demo'])->post('/logout')->assertSessionMissing('question_import_demo');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_lock(): void
    {
        $u = User::factory()->create(['status' => 0]);
        $this->post('/login', ['login' => $u->username, 'password' => 'password']);
        $this->assertGuest();
    }

    public function test_role(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard/users')->assertForbidden();
    }

    public function test_limit(): void
    {
        $u = User::factory()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['login' => 'other', 'password' => 'wrong'])->assertSessionHasErrors('login');
        }
        $this->post('/login', ['login' => $u->email, 'password' => 'password']);
        $this->assertAuthenticatedAs($u);
    }

    private function prepareExam(): Attempt
    {
        $this->seed();
        $this->actingAs(User::whereUsername('administrator')->firstOrFail());
        foreach (['TWK', 'TIU', 'TKP'] as $code) {
            $c = Category::create(['code' => $code, 'name' => $code, 'is_scored_root' => true, 'passing_grade' => 4]);
            $targets[$c->id] = 1;
            $q = Question::create(['q_key' => $code.'-01', 'body' => 'Soal '.$code, 'category_id' => $c->id, 'scored_root_id' => $c->id, 'status' => 'published']);
            foreach (['A' => 5, 'B' => 0, 'C' => 0, 'D' => 0] as $label => $score) {
                $q->options()->create(['label' => $label, 'score' => $score, 'body' => 'Jawaban '.$label]);
            }
        }
        $this->post(route('packages.store'), ['title' => 'UAT', 'duration_minutes' => 1, 'targets' => $targets])->assertSessionHasNoErrors()->assertRedirect();
        $p = Package::sole();
        $this->get(route('packages.show', $p))->assertOk();
        $this->post(route('packages.publish', $p))->assertRedirect();
        $this->assertSame('published', $p->refresh()->status);
        $this->actingAs(User::factory()->create())->get('/exam')->assertOk()->assertSee('UAT');
        $this->post(route('exam.start', $p))->assertRedirect();

        return Attempt::sole();
    }

    public function test_exam(): void
    {
        $a = $this->prepareExam();
        $this->post(route('exam.start', $a->package))->assertRedirect(route('exam.take', $a));
        $this->assertSame(1, Attempt::count());
        $page = $this->get(route('exam.take', $a))->assertOk();
        if ($fixture = getenv('QA_EXAM_HTML')) {
            file_put_contents($fixture, $page->getContent());
        }
        foreach ($a->answers as $row) {
            $data = ['question_id' => $row->question_id, 'option_id' => $row->question->options()->where('score', 5)->first()->id, 'is_flagged' => true];
            $this->postJson(route('exam.answer', $a), $data)->assertOk();
            $this->assertTrue((bool) $row->refresh()->is_flagged);
        }
        $this->post(route('exam.submit', $a))->assertRedirect(route('exam.result', $a));
        $this->assertSame(15, (int) $a->refresh()->score_total);
        $this->assertTrue($a->is_passed);
        $this->postJson(route('exam.answer', $a), $data)->assertStatus(409);
        $this->post(route('exam.submit', $a))->assertRedirect();
        $this->assertCount(3, $a->scores);
        $this->get(route('exam.result', $a))->assertOk();
        $this->get(route('exam.download', $a))->assertOk()->assertDownload();
        $this->get(route('exam.download.pdf', $a))->assertOk();
    }

    public function test_owner(): void
    {
        $a = $this->prepareExam();
        $this->actingAs(User::factory()->create());
        foreach (['take', 'result', 'download', 'download.pdf'] as $r) {
            $this->get(route('exam.'.$r, $a))->assertForbidden();
        }
        foreach (['answer', 'submit'] as $r) {
            $this->postJson(route('exam.'.$r, $a))->assertForbidden();
        }
    }

    public function test_timeout(): void
    {
        $a = $this->prepareExam();
        $this->travel(2)->minutes();
        $this->postJson(route('exam.answer', $a), ['question_id' => $a->answers->first()->question_id])->assertStatus(409);
        $this->assertSame('expired', $a->refresh()->status);
    }

    public function test_expiry_job(): void
    {
        $a = $this->prepareExam();
        $this->travel(2)->minutes();
        $this->artisan('exam:finalize-expired')->assertSuccessful();
        $this->assertSame('expired', $a->refresh()->status);
    }

    public function test_options(): void
    {
        $this->prepareExam();
        $this->actingAs(User::whereUsername('administrator')->firstOrFail());
        $q = Question::latest('id')->first();
        $rows = $q->options()->orderBy('id')->get()->toArray();
        $rows[0]['label'] = 'B';
        $rows[1]['label'] = 'A';
        $this->post(route('questions.options.save', $q), ['options' => $rows])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('question_options', ['id' => $rows[1]['id'], 'label' => 'A']);
    }

    public function test_draft(): void
    {
        $this->seed();
        $this->actingAs(User::whereUsername('administrator')->firstOrFail());
        foreach (['TWK', 'TIU', 'TKP'] as $code) {
            Category::create(['code' => $code, 'name' => $code, 'is_scored_root' => true]);
        }
        $this->post(route('packages.store'), ['title' => 'Empty', 'duration_minutes' => 5])->assertSessionHas('warning');
        $p = Package::sole();
        $this->post(route('packages.publish', $p))->assertRedirect();
        $this->assertSame('draft', $p->refresh()->status);
        $this->actingAs(User::factory()->create())->post(route('exam.start', $p))->assertRedirect();
        $this->assertSame(0, Attempt::count());
    }

    public function test_clear_and_resume(): void
    {
        $a = $this->prepareExam();
        $url = route('exam.answer', $a);
        $row = $a->answers->first();
        $data = ['question_id' => $row->question_id];
        $this->postJson($url, $data + ['option_id' => $row->option_order[0]])->assertOk();
        $this->postJson($url, $data + ['is_flagged' => true])->assertOk();
        $this->assertSame($row->option_order[0], $row->refresh()->option_id);
        $this->postJson($url, $data + ['option_id' => null])->assertOk();
        $this->assertNull($row->refresh()->option_id);
        $this->assertTrue((bool) $row->is_flagged);
        $this->get(route('exam.take', $a))->assertOk();
    }

    public function test_active_lock(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->get('/exam')->assertOk();
        $u->update(['status' => 0]);
        $this->get('/exam')->assertRedirect(route('login'));
    }

    public function test_mixed_scores(): void
    {
        $a = $this->prepareExam();
        $row = $a->answers->first();
        $this->postJson(route('exam.answer', $a), ['question_id' => $row->question_id, 'option_id' => $row->question->options()->where('score', 5)->first()->id])->assertOk();
        $this->post(route('exam.submit', $a))->assertRedirect();
        $this->assertSame(5, (int) $a->refresh()->score_total);
        $this->assertFalse($a->is_passed);
        $this->get(route('exam.result',$a).'?section=TWK')->assertOk()->assertSee('Soal TWK')->assertDontSee('Soal TKP');
    }
}
