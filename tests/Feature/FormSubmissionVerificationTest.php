<?php

namespace Tests\Feature;

use Illuminate\Auth\GenericUser;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FormSubmissionVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::hasColumn('form_submissions', 'verified') || Schema::table('form_submissions', function (Blueprint $table) {
            $table->boolean('verified')->default(false);
        });

        DB::table('form_submissions')->insert([
            'id' => 1,
            'registration_type' => 'pf',
            'nome' => 'Pessoa',
            'endereco' => 'Endereco',
            'email' => 'pessoa@example.com',
            'nacionalidade' => 'Brasileira',
            'profissao' => 'Profissional',
            'verified' => false,
        ]);
    }

    public function test_authorized_user_can_mark_and_unmark_a_submission(): void
    {
        $user = new VerificationTestUser(['id' => 1, 'can_access_compliance' => true]);
        $url = route('admin.submissions.toggle-verified', 1);
        $previousUrl = route('admin.submissions.index', ['name' => 'Pessoa']);

        $this->actingAs($user)->from($previousUrl)->post($url, ['verified' => '1'])
            ->assertRedirect($previousUrl);
        $this->assertDatabaseHas('form_submissions', ['id' => 1, 'verified' => true]);

        $this->from($previousUrl)->post($url)
            ->assertRedirect($previousUrl);
        $this->assertDatabaseHas('form_submissions', ['id' => 1, 'verified' => false]);
    }

    public function test_user_without_compliance_access_cannot_change_verification(): void
    {
        $user = new VerificationTestUser(['id' => 2, 'can_access_compliance' => false]);

        $this->actingAs($user)->post(route('admin.submissions.toggle-verified', 1), ['verified' => '1'])
            ->assertForbidden();

        $this->assertDatabaseHas('form_submissions', ['id' => 1, 'verified' => false]);
    }
}

class VerificationTestUser extends GenericUser
{
    public function canAccess(string $formSlug): bool
    {
        return $formSlug === 'form-med' && $this->can_access_compliance;
    }
}
