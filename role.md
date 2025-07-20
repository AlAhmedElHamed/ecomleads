# Role-Based Access Control (RBAC) Issue Analysis

## Current Issue: 403 Errors for Team Owners

### Problem Description
Team owners are receiving 403 (Unauthorized) errors when attempting to access campaign management features. This is occurring due to a mismatch between the permission names being checked in the code and the actual defined permissions in the system.

### Detailed Analysis

#### 1. Current Permission Checks in Campaigns Component
```php
// In app/Livewire/Team/Campaigns.php
public function mount(Team $team)
{
    if (!Auth::user()->can('manageCampaigns', $team)) {  // Incorrect
        abort(403);
    }
}

public function createCampaign()
{
    if (!Auth::user()->can('createCampaign', $this->team)) {  // Incorrect
        abort(403);
    }
}

public function updateCampaign()
{
    if (!Auth::user()->can('updateCampaign', $this->team)) {  // Incorrect
        abort(403);
    }
}

public function deleteCampaign(Campaign $campaign)
{
    if (!Auth::user()->can('deleteCampaign', $this->team)) {  // Incorrect
        abort(403);
    }
}
```

#### 2. Actual Defined Permissions
```php
// In app/Models/Role.php
public static function getAllPermissions(): array
{
    return [
        'campaigns' => [
            'view_campaigns' => 'View Campaigns',
            'create_campaigns' => 'Create Campaigns',
            'manage_campaigns' => 'Manage Campaigns',
            'delete_campaigns' => 'Delete Campaigns',
        ],
        // ... other permissions
    ];
}
```

### Permission Name Mismatches

| Current Check | Correct Permission | Status |
|--------------|-------------------|---------|
| manageCampaigns | manage_campaigns | ❌ Mismatch |
| createCampaign | create_campaigns | ❌ Mismatch |
| updateCampaign | manage_campaigns | ❌ Missing |
| deleteCampaign | delete_campaigns | ❌ Mismatch |

## Solution

### 1. Update Permission Checks
Modify the Campaigns component to use the correct permission names:

```php
// In app/Livewire/Team/Campaigns.php
public function mount(Team $team)
{
    if (!Auth::user()->can('manage_campaigns', $team)) {
        abort(403);
    }
}

public function createCampaign()
{
    if (!Auth::user()->can('create_campaigns', $this->team)) {
        abort(403);
    }
}

public function updateCampaign()
{
    if (!Auth::user()->can('manage_campaigns', $this->team)) {
        abort(403);
    }
}

public function deleteCampaign(Campaign $campaign)
{
    if (!Auth::user()->can('delete_campaigns', $this->team)) {
        abort(403);
    }
}
```

### 2. Verify Role Permissions
Ensure that the team owner role has the necessary permissions assigned:

```php
$teamOwnerPermissions = [
    'view_campaigns',
    'create_campaigns',
    'manage_campaigns',
    'delete_campaigns'
];
```

### 3. Implementation Steps

1. Update the permission checks in `app/Livewire/Team/Campaigns.php`
2. Verify team owner role permissions in the database
3. Clear the application cache:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```
4. Test the campaign management features with a team owner account

### Best Practices Moving Forward

1. **Consistent Naming**: Use snake_case for all permission names throughout the system
2. **Permission Constants**: Consider defining permission names as constants to prevent typos
3. **Documentation**: Keep an up-to-date list of all permissions and their purposes
4. **Testing**: Add authorization tests to verify permission checks work correctly

## Additional Notes

- The permission system uses Laravel's Gate facade for authorization
- Permissions are stored as JSON arrays in the roles table
- The team owner role is a system-defined constant (`Role::TEAM_OWNER`)
- Permissions can be team-specific or global
- The AuthServiceProvider handles the permission checks through Gate::before middleware

## Related Files

- `app/Livewire/Team/Campaigns.php`
- `app/Models/Role.php`
- `app/Providers/AuthServiceProvider.php`
- `database/migrations/*_create_roles_table.php`
