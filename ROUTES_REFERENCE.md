# 🗺️ Complete Route Reference Guide

## Authentication Routes (Public)
```
GET  /login                    - Show login form
POST /login                    - Process login
GET  /register                 - Show registration form
POST /register                 - Process registration
POST /logout                   - Logout user
```

---

## 🟩 Admin Routes (Prefix: /admin)
**Middleware**: `role:admin`

### Dashboard
```
GET /admin/dashboard           - Admin dashboard with stats
```

### User Management
```
GET    /admin/users                      - List all alumni
POST   /admin/users/{id}/approve         - Approve pending alumni
POST   /admin/users/{id}/activate        - Activate deactivated user
POST   /admin/users/{id}/deactivate      - Deactivate user
DELETE /admin/users/{id}                 - Delete user permanently
POST   /admin/users/{id}/reset-password  - Reset user password
POST   /admin/users/{id}/update-role     - Change user role
```

### Sub-Admin Management
```
GET    /admin/subadmins         - List all sub-admins
POST   /admin/subadmins         - Create new sub-admin
PUT    /admin/subadmins/{id}    - Update sub-admin details
DELETE /admin/subadmins/{id}    - Delete sub-admin
```

### Organization Management
```
GET  /admin/organizations                  - List all organizations
POST /admin/organizations/{id}/approve     - Approve organization
POST /admin/organizations/{id}/reject      - Reject organization
POST /admin/organizations/{id}/suspend     - Suspend organization
POST /admin/organizations/{id}/deactivate  - Deactivate organization
PUT  /admin/organizations/{id}             - Edit organization details
```

### Event Management
```
GET    /admin/events                      - List all events
POST   /admin/events                      - Create university event
PUT    /admin/events/{id}                 - Edit event
DELETE /admin/events/{id}                 - Delete event
POST   /admin/events/{id}/approve         - Approve event proposal
POST   /admin/events/{id}/reject          - Reject event proposal
GET    /admin/events/{id}/participants    - View event participants
```

### Announcements
```
GET    /admin/announcements      - List all announcements
POST   /admin/announcements      - Create announcement
PUT    /admin/announcements/{id} - Edit announcement
DELETE /admin/announcements/{id} - Delete announcement
```

### Reports & Analytics
```
GET  /admin/reports        - View analytics dashboard
POST /admin/reports/export - Export reports (CSV/PDF)
```

### Security & Settings
```
GET  /admin/activity-logs   - View audit logs
GET  /admin/settings        - System settings
POST /admin/change-password - Change own password
```

---

## 🟦 Sub-Admin Routes (Prefix: /subadmin)
**Middleware**: `role:sub_admin`

### Dashboard
```
GET /subadmin/dashboard - Sub-admin dashboard
```

### Organization Profile
```
GET  /subadmin/profile - View organization profile
POST /subadmin/profile - Update organization profile
```

### Member Management
```
GET /subadmin/members - List organization members
```

### Organization Events
```
GET    /subadmin/events              - List organization events
POST   /subadmin/events              - Create organization event
PUT    /subadmin/events/{id}         - Edit organization event
DELETE /subadmin/events/{id}         - Delete organization event
GET    /subadmin/events/{id}/registrants - View event registrants
```

### University Event Proposals
```
GET /subadmin/university-events     - List submitted proposals
POST /subadmin/university-events    - Submit university event proposal
PUT /subadmin/university-events/{id} - Edit pending proposal
```

### Attendance Management
```
GET  /subadmin/attendance                        - View attendance dashboard
POST /subadmin/attendance/{event}/{participant}  - Mark attendance
```

### Organization Announcements
```
GET    /subadmin/announcements      - List organization announcements
POST   /subadmin/announcements      - Create announcement
PUT    /subadmin/announcements/{id} - Edit announcement
DELETE /subadmin/announcements/{id} - Delete announcement
```

### Reports
```
GET  /subadmin/reports        - Organization reports
POST /subadmin/reports/export - Export organization reports
```

### Security
```
POST /subadmin/change-password - Change own password
```

---

## 🟧 Alumni Routes (Prefix: /alumni)
**Middleware**: `role:alumni`

### Dashboard
```
GET /alumni/dashboard - Alumni dashboard
```

### Profile Management
```
GET  /alumni/profile - View profile
POST /alumni/profile - Update profile
```

### Event Participation
```
GET  /alumni/my-events              - View registered events
GET  /alumni/event-history          - View past events
GET  /alumni/browse-events          - Browse available events
POST /alumni/events/{id}/register   - Register for event
POST /alumni/events/{id}/cancel     - Cancel registration
```

### Announcements
```
GET /alumni/announcements - View announcements
```

### Security
```
POST /alumni/change-password - Change own password
```

---

## 📋 Request/Response Examples

### Login Request
```json
POST /login
{
  "email": "admin@example.com",
  "password": "password123"
}
```

### Alumni Registration
```json
POST /register
{
  "first_name": "John",
  "middle_name": "M",
  "last_name": "Doe",
  "email": "john@example.com",
  "student_number": "2020-001",
  "contact_number": "123-456-7890",
  "course": "Computer Science",
  "batch_year": "2024",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### Create Event (Admin)
```json
POST /admin/events
{
  "title": "Annual Alumni Gathering",
  "description": "Join us for our annual gathering",
  "venue": "Main Auditorium",
  "event_date": "2024-12-15 14:00:00",
  "target_audience": "All Alumni"
}
```

### Create Announcement (Admin)
```json
POST /admin/announcements
{
  "title": "System Maintenance Notice",
  "content": "The system will be down for maintenance...",
  "target_audience": "all",
  "send_notification": true
}
```

### Reset Password (Admin)
```json
POST /admin/users/5/reset-password
{
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

### Change Password (Any User)
```json
POST /{role}/change-password
{
  "current_password": "oldpassword",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

### Export Report
```json
POST /admin/reports/export
{
  "type": "alumni",    // or "events"
  "format": "csv"      // or "pdf"
}
```

---

## 🔐 Middleware Protection

### CheckRole Middleware
All protected routes verify:
1. ✅ User is authenticated
2. ✅ User status is 'active'
3. ✅ User has correct role
4. ✅ (Sub-Admin) Actions scoped to own organization

### Auto-Redirect
- Not authenticated → `/login`
- Wrong role → 403 Forbidden
- Inactive status → Logout + error message
- Pending approval → Cannot login

---

## 🎯 Target Audience Options (Announcements)

```php
'target_audience' => [
  'all',                    // All users
  'alumni',                 // Alumni only
  'sub_admins',            // Sub-admins only
  'specific_organization'  // Requires organization_id
]
```

---

## 📊 Export Types

### Admin Exports
- `alumni` - All alumni with course, batch, employment
- `events` - All events with type, date, participants

### Sub-Admin Exports
- `members` - Organization members
- `events` - Organization events with attendance

---

## ⚡ Quick Command Reference

```bash
# Run migrations
php artisan migrate

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# View all routes
php artisan route:list

# Create admin user (via tinker)
php artisan tinker
>>> User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'status' => 'active'
]);
```

---

## 🚨 Common HTTP Status Codes

- `200` - Success
- `302` - Redirect (after successful action)
- `401` - Unauthorized (not logged in)
- `403` - Forbidden (wrong role)
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

---

## 💡 Tips

1. **Always use CSRF token** in forms
2. **Check user role** before showing UI elements
3. **Validate on both frontend and backend**
4. **Log all critical actions** (already implemented)
5. **Use route names** instead of hardcoded URLs
6. **Scope queries** for sub-admins (via organization_id)

---

This guide covers all available endpoints in your Laravel Alumni Portal System!
