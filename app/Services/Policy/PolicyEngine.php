<?php

namespace App\Services\Policy;

use App\Enums\Environment;
use App\Enums\PolicyEffect;
use App\Enums\RiskLevel;
use App\Models\Policy;
use App\Models\User;

class PolicyEngine
{
    public const DESTRUCTIVE_ACTIONS = [
        'production.database.drop',
        'production.database.truncate',
        'repository.delete',
        'vps.delete',
        'dns.zone.delete',
        'backup.delete',
        'funds.transfer',
        'root.credential.change',
    ];

    public function evaluate(array $request): PolicyEffect
    {
        $action = $request['action'] ?? '';
        $environment = $request['environment'] ?? null;
        $risk = $request['risk'] ?? RiskLevel::LOW;

        if (in_array($action, self::DESTRUCTIVE_ACTIONS, true)) {
            return PolicyEffect::DENY;
        }

        if ($environment === Environment::PRODUCTION->value && str_contains($action, 'deploy')) {
            if (config('factory.production_approval_required', true)) {
                return PolicyEffect::REQUIRE_APPROVAL;
            }
        }

        $policies = Policy::query()
            ->where('enabled', true)
            ->when($request['company_id'] ?? null, fn ($q, $id) => $q->where(function ($inner) use ($id) {
                $inner->whereNull('company_id')->orWhere('company_id', $id);
            }))
            ->orderByDesc('priority')
            ->get();

        foreach ($policies as $policy) {
            if ($this->matches($policy, $request, $action, $environment, $risk)) {
                return $policy->effect;
            }
        }

        if (str_contains($action, 'credential.read') || str_contains($action, 'production.write')) {
            return PolicyEffect::DENY;
        }

        return PolicyEffect::ALLOW;
    }

    public function authorize(User $user, string $ability): bool
    {
        return match ($ability) {
            'viewHorizon', 'manageSettings', 'manageResources' => $user->isAdmin(),
            'retry', 'acknowledgeIncident', 'operate' => $user->canOperate(),
            'approveProduction' => $user->isAdmin(),
            'createObjective' => $user->isAdmin(),
            default => true,
        };
    }

    protected function matches(Policy $policy, array $request, string $action, mixed $environment, mixed $risk): bool
    {
        $actions = $policy->actions ?? [];
        $conditions = $policy->conditions ?? [];

        if ($actions && ! in_array($action, $actions, true) && ! in_array('*', $actions, true)) {
            $matched = false;
            foreach ($actions as $pattern) {
                if (str_ends_with($pattern, '.*') && str_starts_with($action, substr($pattern, 0, -2))) {
                    $matched = true;
                    break;
                }
            }
            if (! $matched) {
                return false;
            }
        }

        if (isset($conditions['environment']) && $environment && $conditions['environment'] !== $environment) {
            return false;
        }

        if (isset($conditions['actor']) && ($request['actor'] ?? null) !== $conditions['actor']) {
            return false;
        }

        if (isset($conditions['min_risk'])) {
            $order = ['LOW' => 1, 'MEDIUM' => 2, 'HIGH' => 3, 'CRITICAL' => 4];
            $need = $order[$conditions['min_risk']] ?? 0;
            $have = $order[$risk instanceof RiskLevel ? $risk->value : (string) $risk] ?? 0;
            if ($have < $need) {
                return false;
            }
        }

        return true;
    }
}
