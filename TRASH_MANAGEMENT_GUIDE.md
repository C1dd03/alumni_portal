# Trash Management System - User Guide

## Overview

The Trash Management System allows administrators to view, restore, and permanently delete soft-deleted records in the Alumni Portal System.

---

## 📍 Access URLs

### Deleted Users
```
http://localhost/admin/trash/users
```

### Deleted Organizations
```
http://localhost/admin/trash/organizations
```

### Deleted Events
```
http://localhost/admin/trash/events
```

---

## 🎯 Features

### 1. **View Deleted Records**
Each trash page shows:
- Complete list of soft-deleted records
- When each record was deleted
- Associated data (e.g., participants, events, sponsorships)
- Statistics about deleted records

### 2. **Restore Records**
- Click "Restore" button to recover a deleted record
- Record returns to active state
- All associated data remains intact
- Activity is logged for audit trail

### 3. **Permanent Delete**
- Click "Delete Forever" to permanently remove a record
- **WARNING:** This action cannot be undone!
- Associated files are deleted from storage
- Related records are handled appropriately

---

## 📊 Available Trash Pages

### **Deleted Users Page**
**URL:** `/admin/trash/users`

**Displays:**
- User name and email
- Role (Admin, Sub-Admin, Alumni)
- Status at time of deletion
- Associated organization
- Deletion timestamp

**Statistics:**
- Total deleted users
- Deleted alumni count
- Deleted sub-admins count

**Actions:**
- **Restore:** Brings user back to active state
- **Delete Forever:** Permanently removes user and profile picture

---

### **Deleted Organizations Page**
**URL:** `/admin/trash/organizations`

**Displays:**
- Organization name and logo
- Assigned admin
- Number of events
- Number of announcements
- Deletion timestamp

**Statistics:**
- Total deleted organizations
- Associated events count

**Actions:**
- **Restore:** Brings organization back
- **Delete Forever:** Permanently removes organization, logo, QR code, and soft-deletes all associated events/announcements

---

### **Deleted Events Page**
**URL:** `/admin/trash/events`

**Displays:**
- Event title and description
- Event type (University/Organization)
- Associated organization
- Event date
- Number of participants
- Number of sponsorships
- Deletion timestamp

**Statistics:**
- Total deleted events
- Total participants affected
- Total sponsorship amounts

**Actions:**
- **Restore:** Brings event back
- **Delete Forever:** Permanently removes event, QR code, and soft-deletes all participants/sponsorships

---

## 🔐 Security & Permissions

- **Access:** Admin role only
- **Activity Logging:** All restore and force-delete actions are logged
- **Confirmation Required:** Both restore and permanent delete require confirmation
- **Data Integrity:** Force delete handles cascading deletions properly

---

## ⚠️ Important Notes

### When Restoring Records:

1. **Users:**
   - Status remains as it was when deleted
   - Organization assignment is preserved
   - May need to re-activate account if status was deactivated

2. **Organizations:**
   - Admin assignment is preserved
   - Associated events remain soft-deleted (must be restored separately)
   - Status needs to be checked and updated if needed

3. **Events:**
   - Participants and sponsorships remain soft-deleted
   - May need to restore associated records separately
   - Status is preserved from deletion time

### When Permanently Deleting:

1. **Users:**
   - Profile picture is permanently deleted from storage
   - All activity logs remain (record still referenced)
   - Cannot be recovered

2. **Organizations:**
   - Logo and QR code permanently deleted
   - Associated events and announcements are soft-deleted (not force-deleted)
   - Sub-admin assignment is cleared
   - Cannot be recovered

3. **Events:**
   - Event QR code permanently deleted
   - Participants are soft-deleted
   - Sponsorship proof files are permanently deleted
   - Sponsorships are soft-deleted
   - Cannot be recovered

---

## 📋 Common Workflows

### Recover an Accidentally Deleted User
1. Go to `/admin/trash/users`
2. Find the user in the list
3. Click "Restore" button
4. Confirm the action
5. User is restored with original data
6. Check user status and re-activate if needed

### Clean Up Old Deleted Records
1. Review deleted records in trash pages
2. Identify records that are no longer needed
3. Click "Delete Forever" on each record
4. Confirm permanent deletion
5. Records and associated files are permanently removed

### Restore Organization with Events
1. Go to `/admin/trash/organizations`
2. Restore the organization
3. Go to `/admin/trash/events`
4. Find and restore events belonging to that organization
5. Check event statuses and update if needed

---

## 🔍 Filtering and Pagination

- **Pagination:** 20 records per page
- **Sorting:** Most recently deleted shown first
- **Search:** Not yet implemented (coming soon)
- **Filters:** Not yet implemented (coming soon)

---

## 💡 Best Practices

1. **Regular Review:** Check trash pages weekly to recover accidental deletions
2. **Cleanup Schedule:** Permanently delete old records (30+ days) monthly
3. **Backup First:** Create database backup before mass permanent deletions
4. **Verify Before Delete:** Always double-check before permanently deleting
5. **Document Decisions:** Note reasons for permanent deletions in separate log

---

## 🛠️ For Developers

### Routes Available

```php
// View trash
Route::get('/admin/trash/users', [AdminController::class, 'trashedUsers']);
Route::get('/admin/trash/organizations', [AdminController::class, 'trashedOrganizations']);
Route::get('/admin/trash/events', [AdminController::class, 'trashedEvents']);

// Restore
Route::post('/admin/trash/users/{id}/restore', [AdminController::class, 'restoreUser']);
Route::post('/admin/trash/organizations/{id}/restore', [AdminController::class, 'restoreOrganization']);
Route::post('/admin/trash/events/{id}/restore', [AdminController::class, 'restoreEvent']);

// Force delete
Route::delete('/admin/trash/users/{id}/force', [AdminController::class, 'forceDeleteUser']);
Route::delete('/admin/trash/organizations/{id}/force', [AdminController::class, 'forceDeleteOrganization']);
Route::delete('/admin/trash/events/{id}/force', [AdminController::class, 'forceDeleteEvent']);
```

### Query Soft-Deleted Records in Code

```php
// Get only trashed
$users = User::onlyTrashed()->get();

// Include trashed with active
$allUsers = User::withTrashed()->get();

// Restore
$user = User::onlyTrashed()->find($id);
$user->restore();

// Force delete
$user = User::onlyTrashed()->find($id);
$user->forceDelete();

// Check if trashed
if ($user->trashed()) {
    // User is soft-deleted
}
```

---

## 📈 Future Enhancements

Planned features for future versions:

1. **Search Functionality:** Search deleted records by name, email, etc.
2. **Advanced Filters:** Filter by date range, role, status, etc.
3. **Bulk Operations:** Restore or delete multiple records at once
4. **Auto-Cleanup:** Automatically purge records deleted >90 days ago
5. **Trash for Announcements:** Separate page for deleted announcements
6. **Trash for Sponsorships:** Separate page for deleted sponsorships
7. **Export Trash Data:** Export list of deleted records to CSV
8. **Restore with History:** View what changed when restoring

---

## ❓ FAQ

**Q: Can I recover a permanently deleted record?**
A: No, once a record is force-deleted, it cannot be recovered unless you have a database backup.

**Q: How long are deleted records kept?**
A: Indefinitely, until manually permanently deleted by an admin.

**Q: What happens to related data when I restore?**
A: The main record is restored, but related soft-deleted records must be restored separately.

**Q: Will restored users be able to log in immediately?**
A: Depends on their status. If status is 'active', yes. If 'deactivated', admin needs to activate them first.

**Q: Are trash operations logged?**
A: Yes, all restore and force-delete actions are logged in the Activity Logs.

**Q: Can sub-admins access the trash?**
A: No, trash management is only available to system administrators.

---

## 📞 Support

For issues or questions about the Trash Management System:
- Check the Activity Logs for recent deletion activities
- Review this guide for proper procedures
- Contact system administrator for assistance

---

**Last Updated:** November 25, 2025
**Version:** 1.0
