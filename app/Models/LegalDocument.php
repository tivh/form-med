<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalDocument extends Model
{
    protected $fillable = [
        'document_key',
        'person_type',
        'title',
        'version',
        'text',
    ];

    public static function loadTermsDocuments(): array
    {
        $definitions = [
            'code_of_conduct' => 'Código de conduta',
            'integrity_policy' => 'Política de integridade',
            'data_protection' => 'Termo de proteção de dados pessoais - LGPD',
        ];

        $documents = ['pf' => [], 'pj' => []];

        foreach (['pf', 'pj'] as $personType) {
            $fallbackType = $personType === 'pf' ? 'pj' : 'pf';

            foreach ($definitions as $documentKey => $title) {
                $fallbackText = (string) Setting::get("{$documentKey}_{$personType}", '');
                $fallbackVersion = (string) Setting::get("{$documentKey}_version_{$personType}", 'v1.0');

                if (trim($fallbackText) === '') {
                    $fallbackText = (string) Setting::get("{$documentKey}_{$fallbackType}", '');
                    $fallbackVersion = (string) Setting::get("{$documentKey}_version_{$fallbackType}", $fallbackVersion);
                }

                $document = static::getDocument($documentKey, $personType, $title, $fallbackText, $fallbackVersion);

                if (trim((string) ($document['text'] ?? '')) === '') {
                    $fallbackDocument = static::getDocument($documentKey, $fallbackType, $title, $fallbackText, $fallbackVersion);
                    if (trim((string) ($fallbackDocument['text'] ?? '')) !== '') {
                        $document = $fallbackDocument;
                    }
                }

                if (trim((string) ($document['text'] ?? '')) === '') {
                    $document['text'] = 'Conteúdo indisponível no momento. O aceite deste documento continua obrigatório para concluir o envio.';
                }

                $documents[$personType][$documentKey] = $document;
            }
        }

        return $documents;
    }

    public static function getDocument(string $documentKey, string $personType, string $title, string $fallbackText = '', string $fallbackVersion = 'v1.0'): array
    {
        $document = static::query()
            ->where('document_key', $documentKey)
            ->where('person_type', $personType)
            ->first();

        if ($document) {
            return [
                'key' => $document->document_key,
                'title' => $document->title ?: $title,
                'text' => $document->text ?? $fallbackText,
                'version' => $document->version ?: $fallbackVersion,
                'updated_at' => $document->updated_at,
            ];
        }

        return [
            'key' => $documentKey,
            'title' => $title,
            'text' => $fallbackText,
            'version' => $fallbackVersion,
            'updated_at' => null,
        ];
    }

    public static function saveDocument(string $documentKey, string $personType, string $title, ?string $text, ?string $version): self
    {
        return static::updateOrCreate(
            [
                'document_key' => $documentKey,
                'person_type' => $personType,
            ],
            [
                'title' => $title,
                'text' => $text ?? '',
                'version' => $version ?: 'v1.0',
            ]
        );
    }
}
