<?php

namespace App\Services\AI\Providers;

use App\Enums\JobType;
use App\Models\WorkJob;

class DemoOutputFactory
{
    public static function forJob(WorkJob $job): array
    {
        return match ($job->type) {
            JobType::RESEARCH => self::research($job),
            JobType::RESEARCH_REVIEW => self::review($job),
            JobType::PRODUCT_SPEC => ['document' => 'prd', 'confidence' => 0.9],
            JobType::TECHNICAL_SPEC => ['document' => 'tech_spec', 'confidence' => 0.88],
            JobType::DEVELOPMENT_PLAN => ['epics' => 4, 'features' => 12, 'tasks' => 18, 'confidence' => 0.87],
            JobType::CODE_REVIEW => [
                'decision' => 'PASS',
                'score' => 92,
                'risk' => 'LOW',
                'acceptance_criteria' => [['item' => 'Login flow', 'status' => 'PASS']],
                'security' => [],
                'performance' => [],
                'maintainability' => [],
                'database' => [],
                'issues' => [],
                'recommendations' => ['Add rate limiting on upload endpoint'],
                'confidence' => 0.92,
            ],
            JobType::QA, JobType::BROWSER_QA => [
                'result' => 'PASS',
                'scenarios' => 8,
                'passed' => 8,
                'failed' => 0,
                'confidence' => 0.91,
            ],
            default => [
                'summary' => 'Completed '.$job->title,
                'confidence' => 0.84,
            ],
        };
    }

    public static function research(WorkJob $job): array
    {
        $title = $job->objective?->title ?? $job->title;

        return [
            'executive_summary' => "Pasar untuk {$title} cukup menarik di Indonesia dengan kebutuhan otomasi dokumen yang meningkat. MVP layak diluncurkan dengan fokus ekstraksi, review manusia, dan export.",
            'problem' => [
                'Proses pencatatan nota masih manual dan lambat',
                'Kesalahan input tinggi pada UMKM dan finance ops',
                'Sulit merekonsiliasi pengeluaran ke Excel/accounting',
            ],
            'market' => [
                'geography' => 'Indonesia + SEA',
                'segment' => 'UMKM, finance ops, F&B, grosir',
                'tam_note' => 'Pengeluaran operasional UKM tumbuh; digitalisasi nota masih rendah',
            ],
            'target_users' => [
                ['persona' => 'Finance staff', 'job' => 'Rekap nota harian'],
                ['persona' => 'Owner UMKM', 'job' => 'Kontrol pengeluaran'],
            ],
            'competitors' => [
                ['name' => 'Expensify', 'note' => 'Kuat di global, kurang lokal'],
                ['name' => 'Veryfi', 'note' => 'API extraction, bukan workflow lengkap'],
            ],
            'pain_points' => ['Foto buram', 'Pajak/PPN tidak konsisten', 'Duplikat upload'],
            'opportunities' => ['Bahasa Indonesia + format struk lokal', 'Export Excel akuntansi'],
            'business_models' => ['SaaS per workspace', 'Usage-based extraction'],
            'pricing_hypothesis' => ['Free 50 nota/bulan', 'Pro 149rb/bulan'],
            'risks' => ['Akurasi OCR', 'Data keuangan sensitif'],
            'technical_feasibility' => [
                'stack' => 'Laravel + queue + AI extraction',
                'feasible' => true,
            ],
            'sources' => [
                ['title' => 'UMKM digitalization reports', 'url' => 'https://example.com/umkm'],
                ['title' => 'Receipt OCR benchmarks', 'url' => 'https://example.com/ocr'],
            ],
            'recommendation' => 'Lanjut ke PRD. Fokus MVP: auth, upload, async extract, review, approve, export Excel.',
            'confidence' => 0.86,
        ];
    }

    public static function review(WorkJob $job): array
    {
        return [
            'decision' => 'ACCEPT',
            'agreement' => 0.88,
            'issues' => [],
            'source_validation' => 'PASS',
            'recommendation' => 'Research cukup kuat untuk lanjut ke product specification.',
            'confidence' => 0.88,
        ];
    }
}
