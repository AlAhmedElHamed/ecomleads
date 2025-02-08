# EcomLead Project Guide

## Project Overview
EcomLead is a modern Laravel application built on the TALL stack (Tailwind, Alpine.js, Laravel, Livewire) with a comprehensive feature set for ecommerce lead management.

## Core Technical Requirements
- **Stack**: Full TALL stack implementation required
- **Views**: All views must be Livewire components (no traditional Blade views)
- **Interactivity**: Alpine.js integration mandatory for client-side functionality
- **Styling**: Tailwind CSS for all styling
- **Mobile**: Mobile-first approach with dedicated components

## Project Structure

### App Core (/app)
```
app/
├── Console/Commands/          # Scheduled tasks and CLI commands
│   ├── AssignUserRole.php
│   ├── CalculateSupportPerformance.php
│   ├── CheckAbTestCompletion.php
│   ├── ProcessAutoRecharges.php
│   └── ProcessNotifications.php
├── Events/                   # Event classes
│   ├── MetricsUpdated.php
│   ├── NewLeadReceived.php
│   └── NotificationEvents.php
├── Http/
│   ├── Controllers/         # Domain-organized controllers
│   │   ├── Admin/
│   │   ├── Marketing/
│   │   ├── Support/
│   │   └── Team/
│   └── Livewire/           # Livewire components
│       ├── Admin/
│       └── Traits/
└── Services/               # Business logic services
```

### Frontend Structure (/resources)
```
resources/
├── css/
│   ├── app.css
│   ├── mobile.css
│   └── rtl.css
├── js/
│   ├── app.js
│   ├── components/
│   └── services/
└── views/
    ├── admin/
    ├── components/
    └── layouts/
```

## Key Features

### Admin Features
- Dashboard analytics
- Lead management
- Team administration
- System health monitoring
- Security settings

### Marketing Features
- A/B testing
- Campaign management
- Asset management
  - Image editor
  - Video editor
  - Asset localization
  - Brand guidelines

### Support System
- Ticket management
- Performance metrics
- Response automation

### Payment Processing
- Multiple payment gateways
- Refund handling
- Payment verification
- Webhook processing

### Team Management
- Role-based access
- Member management
- Performance tracking
- Team dashboards

### Technical Features
- Offline support
- Real-time updates via WebSocket
- Social authentication
- Mobile-optimized components
- Service workers
- Report generation
- Metric tracking

## Development Guidelines

### Component Creation
1. All new features must be Livewire components
2. Include Alpine.js for client-side interactivity
3. Follow mobile-first approach
4. Implement proper loading states
5. Handle errors gracefully

### Code Organization
1. Domain-driven structure
2. Service-based approach
3. Event-driven architecture
4. RESTful API patterns

### Mobile Components
- Dedicated mobile views
- Touch-optimized interfaces
- Responsive design patterns
- Offline capabilities

### Performance Considerations
1. Lazy loading implementation
2. Asset optimization
3. Cache strategies
4. Database query optimization

## Current Implementation Status

### Implemented Features
- Admin dashboard
- Mobile-specific components
- Security settings
- Lead management
- Basic reporting

### Core Components
1. Mobile Dashboard
2. Campaigns Table
3. Leads Table
4. Security Settings
5. Error Handling Traits

### Active Integrations
- WebSocket for real-time updates
- Service workers for offline support
- Social authentication providers
- Payment processing systems

## Best Practices

### TALL Stack Usage
1. Use Livewire for server-side state management
2. Implement Alpine.js for client-side interactions
3. Style with Tailwind utility classes
4. Leverage Laravel's built-in features

### Mobile Development
1. Test on multiple devices
2. Implement touch-friendly interfaces
3. Optimize for different screen sizes
4. Consider offline capabilities

### Security
1. Implement proper authentication
2. Use CSRF protection
3. Validate all inputs
4. Follow security best practices

### Performance
1. Optimize database queries
2. Implement caching where appropriate
3. Lazy load components and assets
4. Monitor performance metrics
