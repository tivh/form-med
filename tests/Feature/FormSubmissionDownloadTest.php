<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\FormSubmissionController;
use App\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class FormSubmissionDownloadTest extends TestCase
{
    public function test_download_selects_required_and_regular_documents(): void
    {
        Storage::fake('private_uploads');
        Storage::disk('private_uploads')->put('alvara.pdf', 'pdf content');
        Storage::disk('private_uploads')->put('outro.pdf', 'other pdf content');
        Storage::disk('private_uploads')->put('representante.jpg', 'image content');

        $submission = new FormSubmission;
        $submission->documents = [
            ['path' => 'alvara.pdf', 'original_name' => 'alvara.pdf'],
            ['path' => 'outro.pdf', 'original_name' => 'outro.pdf'],
        ];
        $submission->required_documents = [
            'legal_representative_document' => ['path' => 'representante.jpg', 'original_name' => 'representante.jpg'],
        ];

        $controller = $this->getMockBuilder(FormSubmissionController::class)
            ->onlyMethods(['downloadPrivateFile'])
            ->getMock();
        $controller->expects($this->exactly(4))
            ->method('downloadPrivateFile')
            ->willReturnCallback(fn (string $path, ?string $name) => response()->download(
                Storage::disk('private_uploads')->path($path),
                $name
            ));
        $required = $controller->download(Request::create('/?required_doc=legal_representative_document'), $submission);
        $regular = $controller->download(Request::create('/?doc=0'), $submission);
        $second = $controller->download(Request::create('/?doc=1'), $submission);
        $default = $controller->download(Request::create('/'), $submission);

        $this->assertSame('image content', $required->getFile()->getContent());
        $this->assertStringContainsString('representante.jpg', $required->headers->get('Content-Disposition'));
        $this->assertSame('pdf content', $regular->getFile()->getContent());
        $this->assertSame('other pdf content', $second->getFile()->getContent());
        $this->assertSame('pdf content', $default->getFile()->getContent());
    }

    public function test_missing_required_document_does_not_fall_back_to_regular_document(): void
    {
        Storage::fake('private_uploads');
        Storage::disk('private_uploads')->put('alvara.pdf', 'pdf content');
        $submission = new FormSubmission;
        $submission->documents = [['path' => 'alvara.pdf', 'original_name' => 'alvara.pdf']];
        $submission->required_documents = [];

        $this->expectException(NotFoundHttpException::class);
        (new FormSubmissionController)->download(Request::create('/?required_doc=missing&doc=0'), $submission);
    }

    public function test_invalid_regular_document_index_does_not_select_first_document(): void
    {
        Storage::fake('private_uploads');
        Storage::disk('private_uploads')->put('alvara.pdf', 'pdf content');
        $submission = new FormSubmission;
        $submission->documents = [['path' => 'alvara.pdf', 'original_name' => 'alvara.pdf']];

        $this->expectException(NotFoundHttpException::class);
        (new FormSubmissionController)->download(Request::create('/?doc=invalid'), $submission);
    }
}
