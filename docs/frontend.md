# Frontend Architecture Documentation

## TALL Stack Implementation
- **Tailwind CSS**: Utility-first CSS framework for styling
- **Alpine.js**: Lightweight JavaScript framework for interactivity
- **Laravel**: Backend framework and routing
- **Livewire**: Server-side components with reactive data binding

### Component Structure
All views in this project must be implemented as Livewire components with Alpine.js integration. No traditional Blade views are allowed.

```php
// Example Component Structure
app/Http/Livewire/
├── Admin/
│   ├── MobileDashboard.php
│   ├── MobileCampaignsTable.php
│   └── SecuritySettings.php
└── Traits/
    └── WithMobileErrorHandling.php
```

## Current Dashboard Structure

### Main Dashboard `/dashboard`
- Livewire Component: `Dashboard/MainDashboard`
- Features:
  - Real-time metrics
  - Performance indicators
  - Quick action buttons
  - Recent activity feed

### Admin Dashboard `/admin/dashboard`
- Livewire Component: `Admin/MobileDashboard`
- Features:
  - System health monitoring
  - User management
  - Configuration settings
  - Activity logs

### Mobile-Specific Components
- `MobileCampaignsTable`: Optimized campaign management for mobile
- `MobileLeadsTable`: Touch-friendly lead management interface
- `SecuritySettings`: Mobile-responsive security configuration
- Error handling with `WithMobileErrorHandling` trait

## Component Libraries

### UI Components
```php
resources/views/components/
├── application-logo.blade.php
├── application-mark.blade.php
├── button.blade.php
├── dropdown.blade.php
├── input.blade.php
└── modal/
    ├── base-modal.blade.php
    ├── confirmation-modal.blade.php
    └── dialog-modal.blade.php
```

### Interactive Components
- All interactive components use Alpine.js for client-side functionality
- State management through Livewire
- Real-time updates via WebSocket integration
- Offline support with service workers

### Dashboard Components
```php
resources/views/components/dashboard/
├── chart.blade.php
├── metric-card.blade.php
├── metrics.blade.php
├── nav-item.blade.php
└── navigation.blade.php
```

## Best Practices
1. Always use Livewire for server-side state management
2. Implement Alpine.js for client-side interactivity
3. Follow mobile-first approach
4. Optimize for performance
5. Implement proper loading states
6. Handle errors gracefully

## Performance Optimization
- Lazy loading of components
- Proper use of wire:model.defer
- Efficient Alpine.js event handling
- Asset optimization
- Cache implementation
