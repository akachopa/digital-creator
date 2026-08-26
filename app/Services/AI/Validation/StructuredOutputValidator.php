<?php

namespace App\Services\AI\Validation;

class StructuredOutputValidator
{
    public function validate(mixed $payload, ?array $schema): array
    {
        if (! $schema) {
            return ['valid' => true, 'errors' => [], 'completeness' => 1.0];
        }

        if (! is_array($payload)) {
            return ['valid' => false, 'errors' => ['Output must be a JSON object.'], 'completeness' => 0];
        }

        $errors = [];
        $required = $schema['required'] ?? array_keys($schema['properties'] ?? []);
        $properties = $schema['properties'] ?? [];
        $present = 0;

        foreach ($required as $field) {
            if (! array_key_exists($field, $payload) || $this->isEmpty($payload[$field])) {
                $errors[] = "Missing required field: {$field}";
            } else {
                $present++;
                if (isset($properties[$field]['type'])) {
                    $expected = $properties[$field]['type'];
                    if (! $this->typeMatches($payload[$field], $expected)) {
                        $errors[] = "Field {$field} must be {$expected}";
                    }
                }
            }
        }

        $total = max(count($required), 1);

        return [
            'valid' => $errors === [],
            'errors' => $errors,
            'completeness' => round($present / $total, 4),
        ];
    }

    public function researchSchema(): array
    {
        return [
            'required' => [
                'executive_summary', 'problem', 'market', 'target_users', 'competitors',
                'pain_points', 'opportunities', 'business_models', 'pricing_hypothesis',
                'risks', 'technical_feasibility', 'sources', 'recommendation', 'confidence',
            ],
            'properties' => [
                'executive_summary' => ['type' => 'string'],
                'problem' => ['type' => 'array'],
                'market' => ['type' => 'object'],
                'target_users' => ['type' => 'array'],
                'competitors' => ['type' => 'array'],
                'pain_points' => ['type' => 'array'],
                'opportunities' => ['type' => 'array'],
                'business_models' => ['type' => 'array'],
                'pricing_hypothesis' => ['type' => 'array'],
                'risks' => ['type' => 'array'],
                'technical_feasibility' => ['type' => 'object'],
                'sources' => ['type' => 'array'],
                'recommendation' => ['type' => 'string'],
                'confidence' => ['type' => 'number'],
            ],
        ];
    }

    public function codeReviewSchema(): array
    {
        return [
            'required' => ['decision', 'score', 'risk', 'acceptance_criteria', 'security', 'issues', 'recommendations'],
            'properties' => [
                'decision' => ['type' => 'string'],
                'score' => ['type' => 'number'],
                'risk' => ['type' => 'string'],
                'acceptance_criteria' => ['type' => 'array'],
                'security' => ['type' => 'array'],
                'issues' => ['type' => 'array'],
                'recommendations' => ['type' => 'array'],
            ],
        ];
    }

    protected function isEmpty(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [];
    }

    protected function typeMatches(mixed $value, string $type): bool
    {
        return match ($type) {
            'string' => is_string($value),
            'array' => is_array($value) && array_is_list($value),
            'object' => is_array($value) && ! array_is_list($value),
            'number' => is_numeric($value),
            'boolean' => is_bool($value),
            default => true,
        };
    }
}
