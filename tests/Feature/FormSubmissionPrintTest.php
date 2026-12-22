<?php

namespace Tests\Feature;

use Illuminate\Auth\GenericUser;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FormSubmissionPrintTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::hasTable('settings') || Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
        Schema::hasTable('legal_documents') || Schema::create('legal_documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_key');
            $table->string('person_type');
            $table->string('title');
            $table->string('version')->nullable();
            $table->text('text')->nullable();
            $table->timestamps();
        });

        foreach (['pf', 'pj'] as $index => $type) {
            DB::table('form_submissions')->insert([
                'id' => $index + 1,
                'registration_type' => $type,
                'nome' => 'Pessoa de teste',
                'razao_social' => $type === 'pj' ? 'Empresa de teste' : null,
                'endereco' => 'Endereco',
                'email' => 'pessoa@example.com',
                'nacionalidade' => 'Brasileira',
                'profissao' => 'Profissional',
            ]);
            DB::table('settings')->insert([
                'key' => "terms_{$type}",
                'value' => "Termos {$type}",
            ]);
            DB::table('legal_documents')->insert([
                'document_key' => 'code_of_conduct',
                'person_type' => $type,
                'title' => 'Código de conduta',
                'version' => 'v2',
                'text' => "Documento {$type}",
            ]);
        }

        DB::table('legal_documents')->insert([
            'document_key' => 'data_protection',
            'person_type' => 'pj',
            'title' => 'Proteção de dados',
            'version' => 'v3',
            'text' => 'Documento compartilhado',
        ]);
    }

    public function test_authorized_user_can_print_each_person_type(): void
    {
        $this->actingAs(new PrintTestUser(['id' => 1, 'can_access_compliance' => true]));

        foreach (['pf', 'pj'] as $index => $type) {
            $this->get(route('admin.submissions.print', $index + 1))
                ->assertOk()
                ->assertSee($type === 'pj' ? 'Empresa de teste' : 'Pessoa de teste')
                ->assertSee("Termos {$type}")
                ->assertSee("Documento {$type}")
                ->assertSee('Documento compartilhado')
                ->assertSee('versões atualmente configuradas')
                ->assertSee('window.print()', false);
        }
    }

    public function test_public_form_still_loads_configured_documents(): void
    {
        $this->withoutVite()
            ->get(route('forms.show', 'form-med'))
            ->assertOk()
            ->assertSee('Documento pf')
            ->assertSee('Documento pj')
            ->assertSee('Documento compartilhado');
    }

    public function test_user_without_compliance_access_cannot_print(): void
    {
        $this->actingAs(new PrintTestUser(['id' => 2, 'can_access_compliance' => false]))
            ->get(route('admin.submissions.print', 1))
            ->assertForbidden();
    }
}

class PrintTestUser extends GenericUser
{
    public function canAccess(string $formSlug): bool
    {
        return $formSlug === 'form-med' && $this->can_access_compliance;
    }
}
