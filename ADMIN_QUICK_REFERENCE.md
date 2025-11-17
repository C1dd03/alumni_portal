# Admin Quick Reference Guide

## 🚀 Quick Access URLs

```
Admin Dashboard:        /admin/dashboard
User Management:        /admin/users
Sub-Admin Management:   /admin/subadmins
Organizations:          /admin/organizations
Events:                 /admin/events
Announcements:          /admin/announcements
Reports:                /admin/reports
Activity Logs:          /admin/activity-logs
Settings:               /admin/settings
```

---

## 📋 Common Admin Tasks

### Approve New Alumni
1. Go to **User Accounts**
2. Find pending user
3. Click **Approve** button (green checkmark)
4. User can now login

### Create Sub-Admin
1. Go to **Sub-Admin Management**
2. Click **Add Sub-Admin** button
3. Fill form: Name, Email, Organization, Password
4. Click **Create**

### Approve Organization
1. Go to **Organization Management**
2. Find pending organization
3. Click **Approve** button
4. Organization becomes active

### Create University Event
1. Go to **Event Management**
2. Click **Create Event** button
3. Fill form: Title, Description, Venue, Date
4. Event is auto-approved

### Publish Announcement
1. Go to **Announcements**
2. Click **New Announcement** button
3. Fill form: Title, Content, Target Audience
4. Click **Publish**

### View User Activity
1. Go to **User Accounts**
2. Click **Activity** icon (clock) for any user
3. View complete activity history

### Export Report
1. Go to **System Reports**
2. Choose report type (Alumni/Events)
3. Click **Download CSV**

### View Activity Logs
1. Go to **Activity Logs**
2. Use filters: User, Action, Date Range
3. Click **Filter** button

---

## 🔑 Admin Permissions Summary

| Feature | Can Do | Cannot Do |
|---------|--------|-----------|
| **Users** | Approve, deactivate, delete, reset password, change role | Edit unverified profiles, approve active users |
| **Sub-Admins** | Create, edit, delete, assign organizations | Assign to inactive organizations |
| **Organizations** | Approve, reject, edit, suspend, deactivate | Approve already active orgs |
| **Events** | Create university events, approve/reject proposals, edit, delete | Bypass approval workflow |
| **Announcements** | Publish system-wide, send targeted, edit, delete | - |
| **Reports** | View all analytics, export CSV | - |
| **Logs** | View all activity logs, filter, search | - |
| **Settings** | View system info, perform backups, change password | - |

---

## ⚡ Keyboard Shortcuts & Tips

### Navigation Tips:
- Use sidebar menu for quick navigation
- Dashboard shows pending actions at a glance
- Activity Logs page has advanced filtering
- All tables are paginated (15-50 items per page)

### Best Practices:
- Always verify user information before approval
- Check organization status before assigning sub-admins
- Review event details before approval
- Use activity logs to track system usage
- Regularly export reports for backup
- Monitor pending actions on dashboard

---

## 🎯 Status Indicators

### User Status:
- 🟢 **Active** - Can login and use system
- 🟡 **Pending** - Awaiting admin approval
- 🔴 **Deactivated** - Cannot login

### Organization Status:
- 🟢 **Active** - Fully operational
- 🟡 **Pending** - Awaiting approval
- 🟠 **Suspended** - Temporarily disabled
- ⚫ **Inactive** - Deactivated

### Event Status:
- 🟢 **Approved** - Published and visible
- 🟡 **Pending** - Awaiting approval
- 🔴 **Rejected** - Not approved

---

## 📊 Dashboard Widgets

### Statistics Cards:
1. **Total Registered Alumni** - All alumni users
2. **Total Organizations** - Active & verified orgs
3. **Pending Verifications** - Users awaiting approval
4. **System Engagement Rate** - Activity percentage

### Pending Actions:
- New alumni registrations
- Organization applications
- Event proposals (if any)

---

## 🔍 Search & Filter Options

### User Management:
- Filter by status (pending, active, deactivated)
- Search by name, email
- Sort by registration date

### Activity Logs:
- Filter by user
- Filter by action type
- Filter by date range
- Filter by model type

### Organizations:
- Filter by status
- View member count
- View event count

### Events:
- Filter by status
- Filter by type (university/organization)
- View participant count

---

## 🛡️ Security Features

### Access Control:
- Role-based authentication
- Session management
- CSRF protection
- Password hashing

### Activity Tracking:
- All actions logged
- IP address recorded
- User agent tracked
- Timestamp for everything

### Password Requirements:
- Minimum 8 characters
- Must confirm password
- Current password required for changes

---

## 📱 Responsive Design

All admin pages are responsive and work on:
- Desktop computers
- Tablets
- Mobile devices (limited functionality)

---

## 🆘 Troubleshooting

### Common Issues:

**Cannot approve user:**
- Check if user is already active
- Verify user status is 'pending'

**Cannot create sub-admin:**
- Ensure organization is active
- Check email is unique
- Verify password meets requirements

**Cannot approve event:**
- Check if event is pending
- Verify event is not already approved

**Cannot see activity logs:**
- Ensure you're logged in as admin
- Check if filters are too restrictive

**Export not working:**
- Check if data exists
- Verify file permissions
- Try different format

---

## 📞 Quick Support

### For Technical Issues:
1. Check Activity Logs for errors
2. Verify user permissions
3. Review validation messages
4. Check database connectivity

### For User Issues:
1. View user activity logs
2. Check user status
3. Verify role assignment
4. Review recent actions

---

## 🎓 Training Resources

### New Admin Checklist:
- [ ] Login to admin dashboard
- [ ] Review pending users
- [ ] Check pending organizations
- [ ] Review system reports
- [ ] Familiarize with activity logs
- [ ] Test creating announcement
- [ ] Practice exporting reports
- [ ] Change your password

### Daily Tasks:
- [ ] Check pending verifications
- [ ] Review activity logs
- [ ] Monitor system health
- [ ] Respond to organization requests
- [ ] Approve/reject event proposals

### Weekly Tasks:
- [ ] Export system reports
- [ ] Review user activity
- [ ] Check organization performance
- [ ] Analyze event participation
- [ ] Perform system backup

---

## 🔗 Related Documentation

- `ADMIN_FEATURES_DOCUMENTATION.md` - Complete feature documentation
- `IMPLEMENTATION_SUMMARY.md` - Implementation details
- `ROUTES_REFERENCE.md` - All available routes
- `ROLE_BASED_FEATURES.md` - Role comparison

---

## ⚙️ System Information

### Current Version: 1.0.0
### Laravel Version: Check in Settings page
### Database: MySQL
### Environment: Check in Settings page

---

**Last Updated**: {{ now()->format('F d, Y') }}  
**Quick Reference Version**: 1.0  
**Status**: ✅ Active
