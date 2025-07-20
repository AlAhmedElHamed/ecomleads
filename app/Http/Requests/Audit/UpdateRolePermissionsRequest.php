<?php

declare(strict_types=1);

namespace App\Http\Requests\Audit;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRolePermissionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateRolePermissions', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'roles' => ['required', 'array'],
            'roles.*' => ['required', 'array'],
            'roles.*.name' => ['required', 'string', 'max:50'],
            'roles.*.description' => ['nullable', 'string', 'max:255'],
            'roles.*.permissions' => ['required', 'array'],
            'roles.*.permissions.*' => ['required', 'string', 'in:' . implode(',', $this->getAllowedPermissions())],
            'roles.*.level' => ['required', 'integer', 'min:0', 'max:100'],
            'roles.*.can_invite_members' => ['boolean'],
            'roles.*.can_manage_roles' => ['boolean'],
            'roles.*.can_delete_team' => ['boolean']
        ];
    }

    public function messages(): array
    {
        return [
            'roles.required' => 'At least one role must be defined.',
            'roles.*.name.required' => 'Role name is required.',
            'roles.*.name.max' => 'Role name cannot exceed 50 characters.',
            'roles.*.description.max' => 'Role description cannot exceed 255 characters.',
            'roles.*.permissions.required' => 'Role permissions are required.',
            'roles.*.permissions.*.in' => 'Invalid permission specified.',
            'roles.*.level.min' => 'Role level must be at least 0.',
            'roles.*.level.max' => 'Role level cannot exceed 100.'
        ];
    }

    private function getAllowedPermissions(): array
    {
        return [
            // Team Management
            'view_team_settings',
            'update_team_settings',
            'delete_team',
            'invite_members',
            'remove_members',
            
            // Role Management
            'view_roles',
            'create_roles',
            'update_roles',
            'delete_roles',
            'assign_roles',
            
            // Campaign Management
            'view_campaigns',
            'create_campaigns',
            'update_campaigns',
            'delete_campaigns',
            'manage_campaign_budget',
            
            // Lead Management
            'view_leads',
            'create_leads',
            'update_leads',
            'delete_leads',
            'assign_leads',
            'export_leads',
            
            // Report Management
            'view_reports',
            'create_reports',
            'update_reports',
            'delete_reports',
            'schedule_reports',
            'export_reports',
            
            // Billing & Subscription
            'view_billing',
            'update_billing',
            'manage_subscriptions',
            'view_invoices',
            
            // Performance Metrics
            'view_performance_metrics',
            'export_performance_data',
            
            // Audit & Security
            'view_audit_logs',
            'view_security_settings',
            'update_security_settings',
            'manage_api_tokens',
            
            // Integration Management
            'view_integrations',
            'create_integrations',
            'update_integrations',
            'delete_integrations',
            
            // Calendar Management
            'view_calendar',
            'create_events',
            'update_events',
            'delete_events'
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('roles')) {
            $roles = $this->roles;
            foreach ($roles as &$role) {
                if (isset($role['permissions']) && is_string($role['permissions'])) {
                    $role['permissions'] = explode(',', $role['permissions']);
                }
                
                if (isset($role['can_invite_members'])) {
                    $role['can_invite_members'] = filter_var($role['can_invite_members'], FILTER_VALIDATE_BOOLEAN);
                }
                
                if (isset($role['can_manage_roles'])) {
                    $role['can_manage_roles'] = filter_var($role['can_manage_roles'], FILTER_VALIDATE_BOOLEAN);
                }
                
                if (isset($role['can_delete_team'])) {
                    $role['can_delete_team'] = filter_var($role['can_delete_team'], FILTER_VALIDATE_BOOLEAN);
                }
            }
            $this->merge(['roles' => $roles]);
        }
    }
}
