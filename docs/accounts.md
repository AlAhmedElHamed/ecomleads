# EcomLeads System Accounts

All accounts use the default password: `password`

## Administrator Account
| Name | Email | Role | Company |
|------|--------|------|---------|
| Admin User | admin@example.com | Administrator | EcomLeads Admin |

## Team Owners
| Name | Email | Role | Company |
|------|--------|------|---------|
| Team Owner | team@example.com | Team Owner | EcomLeads Team |

## Marketing Managers
| Name | Email | Role | Company |
|------|--------|------|---------|
| Marketing Manager | marketing@example.com | Marketing Manager | EcomLeads Marketing |

## Support Staff
| Name | Email | Role | Company |
|------|--------|------|---------|
| Support User | support@example.com | Support Staff | EcomLeads Support |

## Available Roles and Permissions

### Super Admin
- Full access to all features
- All permissions: `*`

### Admin
- Access to most features
- Permissions: `manage_users`, `manage_roles`, `manage_teams`

### Team Owner
- Can manage their team and campaigns
- Permissions: `manage_team`, `manage_campaigns`, `view_analytics`

### Marketing Manager
- Can manage campaigns and view analytics
- Permissions: `manage_campaigns`, `view_analytics`

### Support
- Can view and manage support tickets
- Permissions: `manage_tickets`, `view_knowledge_base`
