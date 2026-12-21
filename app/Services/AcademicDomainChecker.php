<?php

namespace App\Services;

use Illuminate\Support\Str;

class AcademicDomainChecker
{
    /**
     * Suffixes treated as instant-eligible academic domains.
     *
     * @var list<string>
     */
    private const ACADEMIC_SUFFIXES = [
        '.edu',
        '.edu.bd',
        '.ac.uk',
        '.ac.in',
        '.ac.bd',
        '.ac.jp',
        '.ac.nz',
        '.edu.au',
        '.edu.sg',
        '.edu.cn',
        '.edu.pk',
        '.edu.my',
        '.edu.eg',
        '.edu.br',
        '.uni-',
    ];

    public function extractDomain(string $email): string
    {
        return Str::lower(trim((string) Str::after($email, '@')));
    }

    public function isAcademicEmail(string $email): bool
    {
        $domain = $this->extractDomain($email);
        if ($domain === '' || ! str_contains($domain, '.')) {
            return false;
        }

        foreach (self::ACADEMIC_SUFFIXES as $suffix) {
            if (str_ends_with($domain, $suffix) || ($suffix === '.uni-' && str_contains($domain, '.uni-'))) {
                return true;
            }
        }

        return false;
    }

    public function classifyEmail(string $email): array
    {
        $domain = $this->extractDomain($email);
        $eligible = $this->isAcademicEmail($email);

        return [
            'domain' => $domain,
            'instant_eligible' => $eligible,
            'method' => $eligible ? 'instant_domain' : 'document_upload',
            'message' => $eligible
                ? "Academic domain ({$domain}) recognized for instant verification."
                : 'Non-academic email detected — attach a PDF, JPG, or PNG enrollment proof for 24–48h review.',
        ];
    }
}
