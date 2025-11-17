# 🧪 Testing Guide for Role-Based Features

## 🎯 Quick Start Testing

### Prerequisites
```bash
# Ensure database is migrated
php artisan migrate

# Start development server
php artisan serve
# OR use your XAMPP setup
```

---

## 1️⃣ **Testing Admin Features**

### Step 1: Create Admin Account
```bash
php artisan tinker
```
```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Admin User',
    'first_name' => 'Admin',
    'last_name' => 'User',
    'email' => 'admin@test.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'status' => 'active'
]);
exit;
```

### Step 2: Login as Admin
1. Go to `http://localhost/login`
2. Email: `admin@test.com`
3. Password: `password`
4. Should redirect to `/admin/dashboard`

### Step 3: Test User Management
- ✅ Go to `/admin/users`
- ✅ View list of alumni (if any pending)
- ✅ Test approve button
- ✅ Test deactivate button
- ✅ Test delete button
- ✅ Test reset password modal
- ✅ Test change role functionality

### Step 4: Test Sub-Admin Management
- ✅ Go to `/admin/subadmins`
- ✅ Create new sub-admin
- ✅ Assign to organization
- ✅ Edit sub-admin details
- ✅ Delete sub-admin

### Step 5: Test Organization Management
- ✅ Go to `/admin/organizations`
- ✅ Approve pending organization
- ✅ Edit organization details
- ✅ Suspend organization
- ✅ Deactivate organization

### Step 6: Test Event Management
- ✅ Go to `/admin/events`
- ✅ Create university-wide event
- ✅ Edit event
- ✅ View participants
- ✅ Approve sub-admin proposals
- ✅ Delete event

### Step 7: Test Announcements
- ✅ Go to `/admin/announcements`
- ✅ Create global announcement
- ✅ Test targeted announcements:
  - All users
  - Alumni only
  - Sub-admins only
  - Specific organization
- ✅ Edit announcement
- ✅ Delete announcement

### Step 8: Test Reports
- ✅ Go to `/admin/reports`
- ✅ View alumni statistics
- ✅ View event analytics
- ✅ Export CSV report (alumni)
- ✅ Export CSV report (events)

### Step 9: Test Activity Logs
- ✅ Go to `/admin/activity-logs`
- ✅ Verify all actions are logged
- ✅ Check user, IP, timestamp, action type

### Step 10: Test Password Change
- ✅ Go to `/admin/settings` or profile
- ✅ Change own password
- ✅ Logout and login with new password

---

## 2️⃣ **Testing Sub-Admin Features**

### Step 1: Create Organization First (as Admin)
```bash
php artisan tinker
```
```php
use App\Models\Organization;

$org = Organization::create([
    'name' => 'Computer Science Alumni',
    'description' => 'CS Alumni Organization',
    'category' => 'Academic',
    'status' => 'active'
]);
exit;
```

### Step 2: Create Sub-Admin Account
**Option A: Via Admin Panel**
- Login as admin
- Go to `/admin/subadmins`
- Click "Create Sub-Admin"
- Fill form and assign organization

**Option B: Via Tinker**
```bash
php artisan tinker
```
```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Sub Admin User',
    'first_name' => 'Sub',
    'last_name' => 'Admin',
    'email' => 'subadmin@test.com',
    'password' => Hash::make('password'),
    'role' => 'sub_admin',
    'status' => 'active',
    'organization_id' => 1  // Use the org ID from above
]);
exit;
```

### Step 3: Login as Sub-Admin
1. Logout from admin
2. Go to `/login`
3. Email: `subadmin@test.com`
4. Password: `password`
5. Should redirect to `/subadmin/dashboard`

### Step 4: Test Organization Profile
- ✅ Go to `/subadmin/profile`
- ✅ Edit organization details
- ✅ Upload logo
- ✅ Update contact info

### Step 5: Test Member Management
- ✅ Go to `/subadmin/members`
- ✅ View only members of own organization
- ✅ Verify cannot see other org members

### Step 6: Test Event Management
- ✅ Go to `/subadmin/events`
- ✅ Create organization event (auto-approved)
- ✅ Edit own event
- ✅ Delete own event
- ✅ View event registrants
- ✅ Mark attendance

### Step 7: Test University Event Proposals
- ✅ Go to `/subadmin/university-events`
- ✅ Submit university event proposal
- ✅ Verify status is "pending"
- ✅ Edit pending proposal
- ✅ Cannot edit approved proposals

### Step 8: Test Announcements
- ✅ Go to `/subadmin/announcements`
- ✅ Create organization announcement
- ✅ Edit announcement
- ✅ Delete announcement
- ✅ Verify only own org announcements shown

### Step 9: Test Reports
- ✅ Go to `/subadmin/reports`
- ✅ View member statistics
- ✅ View event analytics
- ✅ Export organization report

### Step 10: Test Limitations
- ✅ Try accessing `/admin/dashboard` → Should get 403
- ✅ Try accessing other org events → Should not see
- ✅ Try creating sub-admin → No access
- ✅ Try viewing all alumni → No access

---

## 3️⃣ **Testing Alumni Features**

### Step 1: Register Alumni Account
1. Go to `/register`
2. Fill registration form:
   - First Name, Middle Name, Last Name
   - Email (unique)
   - Student Number
   - Course
   - Batch Year
   - Password + Confirmation
   - Optional: Employment info
3. Submit form
4. Should see "Registration successful! Please wait for admin approval."

### Step 2: Verify Pending Status
- ✅ Try logging in → Should show "Your account is pending approval"
- ✅ Login as admin
- ✅ Go to `/admin/users`
- ✅ See new alumni with "pending" status

### Step 3: Approve Alumni
- ✅ Click "Approve" button
- ✅ Logout from admin

### Step 4: Login as Alumni
1. Go to `/login`
2. Email: (your registered email)
3. Password: (your password)
4. Should redirect to `/alumni/dashboard`

### Step 5: Test Profile Management
- ✅ Go to `/alumni/profile`
- ✅ Update personal info
- ✅ Update contact details
- ✅ Update employment info
- ✅ Upload profile picture
- ✅ View profile completion percentage

### Step 6: Test Event Browsing
- ✅ Go to `/alumni/browse-events`
- ✅ View available events
- ✅ Register for event
- ✅ Verify registration success

### Step 7: Test My Events
- ✅ Go to `/alumni/my-events`
- ✅ See registered events
- ✅ Cancel registration
- ✅ Re-register if needed

### Step 8: Test Event History
- ✅ Go to `/alumni/event-history`
- ✅ View past events
- ✅ See attendance status

### Step 9: Test Announcements
- ✅ Go to `/alumni/announcements`
- ✅ See global announcements
- ✅ See organization announcements
- ✅ Verify announcements from own org only

### Step 10: Test Limitations
- ✅ Try accessing `/admin/dashboard` → Should get 403
- ✅ Try accessing `/subadmin/dashboard` → Should get 403
- ✅ No create event buttons shown
- ✅ No announcement create access
- ✅ Cannot deactivate own account

---

## 4️⃣ **Workflow Testing**

### Complete Registration → Approval → Event Workflow
1. **Alumni registers** → Status: pending
2. **Admin approves** → Status: active
3. **Alumni logs in** → Can access dashboard
4. **Alumni browses events** → Sees available events
5. **Alumni registers for event** → Registration recorded
6. **Sub-Admin views registrants** → Sees alumni
7. **Sub-Admin marks attendance** → Status updated
8. **Alumni views history** → Sees attended event

### Organization Creation Workflow
1. **Admin creates organization** → Status: active
2. **Admin creates sub-admin** → Assigns to org
3. **Sub-admin logs in** → Manages organization
4. **Sub-admin creates event** → Auto-approved
5. **Alumni registers for event** → Success
6. **Sub-admin exports report** → Downloads CSV

### Announcement Workflow
1. **Admin creates global announcement** → All see it
2. **Admin creates targeted announcement** → Only target sees it
3. **Sub-admin creates org announcement** → Only org members see it
4. **Alumni views dashboard** → Latest 5 shown
5. **Alumni views all announcements** → Full list

---

## 5️⃣ **Security Testing**

### Test Role Restrictions
```bash
# Test as Alumni
curl -X GET http://localhost/admin/dashboard \
  -H "Cookie: laravel_session=YOUR_SESSION" \
  -v
# Expected: 403 Forbidden

# Test as Sub-Admin
curl -X GET http://localhost/admin/users \
  -H "Cookie: laravel_session=YOUR_SESSION" \
  -v
# Expected: 403 Forbidden
```

### Test Status Restrictions
1. **Deactivate alumni** (as admin)
2. **Try logging in as alumni** → Should fail
3. **Activate alumni** → Should work again

### Test Organization Scoping
1. **Create 2 organizations**
2. **Create 2 sub-admins** (one for each org)
3. **Login as Sub-Admin 1** → Should only see Org 1 data
4. **Login as Sub-Admin 2** → Should only see Org 2 data

---

## 6️⃣ **Export Testing**

### Test Admin Exports
```bash
# Alumni Report
curl -X POST http://localhost/admin/reports/export \
  -H "Cookie: laravel_session=YOUR_SESSION" \
  -d "type=alumni&format=csv" \
  -o alumni_report.csv

# Event Report
curl -X POST http://localhost/admin/reports/export \
  -H "Cookie: laravel_session=YOUR_SESSION" \
  -d "type=events&format=csv" \
  -o events_report.csv
```

### Verify CSV Contents
- ✅ Open CSV file
- ✅ Check headers
- ✅ Verify data accuracy
- ✅ Check date formatting

---

## 7️⃣ **Activity Log Testing**

### Verify All Actions Logged
Login as admin → Go to `/admin/activity-logs`

Should see logs for:
- ✅ User login/logout
- ✅ Alumni approval
- ✅ User deactivation
- ✅ Sub-admin creation
- ✅ Organization approval
- ✅ Event creation
- ✅ Event approval/rejection
- ✅ Announcement creation
- ✅ Attendance marking
- ✅ Password changes
- ✅ Report exports

Each log should contain:
- ✅ User name
- ✅ Action type
- ✅ Description
- ✅ Timestamp
- ✅ IP address
- ✅ User agent

---

## 8️⃣ **Password Management Testing**

### Test Admin Reset User Password
1. Login as admin
2. Go to `/admin/users`
3. Click "Reset Password" for a user
4. Enter new password
5. Logout
6. Login as that user with new password

### Test User Change Own Password
1. Login as any user
2. Go to settings/profile
3. Enter current password
4. Enter new password + confirmation
5. Submit
6. Logout
7. Login with new password

### Test Password Validation
- ✅ Try password < 8 characters → Should fail
- ✅ Try password without confirmation → Should fail
- ✅ Try wrong current password → Should fail
- ✅ Try mismatched confirmation → Should fail

---

## 9️⃣ **Error Handling Testing**

### Test Validation Errors
- ✅ Submit empty form → Should show errors
- ✅ Duplicate email → Should show error
- ✅ Invalid email format → Should show error
- ✅ Invalid date → Should show error

### Test Authorization Errors
- ✅ Access admin route as alumni → 403
- ✅ Edit other org event as sub-admin → 404
- ✅ Access without login → Redirect to login

### Test Not Found Errors
- ✅ `/admin/events/999999` → 404
- ✅ `/admin/users/999999` → 404

---

## 🔟 **Performance Testing**

### Test with Multiple Records
```bash
php artisan tinker
```
```php
// Create 100 test alumni
use App\Models\User;
use Illuminate\Support\Facades\Hash;

for ($i = 1; $i <= 100; $i++) {
    User::create([
        'name' => "Alumni $i",
        'first_name' => "First$i",
        'last_name' => "Last$i",
        'email' => "alumni$i@test.com",
        'password' => Hash::make('password'),
        'role' => 'alumni',
        'status' => 'active',
        'course' => ['CS', 'IT', 'Engineering'][rand(0,2)],
        'batch_year' => rand(2015, 2024)
    ]);
}
```

Test:
- ✅ Pagination works
- ✅ Search/filter works
- ✅ Export handles large data
- ✅ Reports load quickly

---

## ✅ **Final Checklist**

### Admin Tests
- [ ] Dashboard loads with correct stats
- [ ] User management CRUD works
- [ ] Sub-admin management CRUD works
- [ ] Organization management CRUD works
- [ ] Event management CRUD works
- [ ] Announcement management CRUD works
- [ ] Reports show correct data
- [ ] Export downloads CSV
- [ ] Activity logs show all actions
- [ ] Password change works
- [ ] Cannot access sub-admin/alumni routes

### Sub-Admin Tests
- [ ] Dashboard shows organization stats
- [ ] Organization profile editable
- [ ] Members list shows only org members
- [ ] Can create organization events
- [ ] Can edit/delete own events
- [ ] Can submit university proposals
- [ ] Can edit pending proposals
- [ ] Can mark attendance
- [ ] Can create/edit/delete announcements
- [ ] Reports show org-specific data
- [ ] Export works for organization
- [ ] Password change works
- [ ] Cannot access admin/other org routes

### Alumni Tests
- [ ] Registration requires approval
- [ ] Cannot login while pending
- [ ] Can login after approval
- [ ] Profile fully editable
- [ ] Can browse all events
- [ ] Can register for events
- [ ] Can cancel registration
- [ ] Can view event history
- [ ] Can view announcements
- [ ] Password change works
- [ ] Cannot access admin/sub-admin routes

### Security Tests
- [ ] Middleware blocks unauthorized access
- [ ] Status check prevents inactive login
- [ ] CSRF protection works
- [ ] Password hashing works
- [ ] Activity logging works
- [ ] Organization scoping works

---

## 🚀 **Quick Test Script**

Save this as `test_roles.sh`:

```bash
#!/bin/bash

echo "🧪 Testing Alumni Portal RBAC..."

# Test Admin Access
echo "Testing Admin Routes..."
curl -s -o /dev/null -w "%{http_code}" http://localhost/admin/dashboard
echo " - Admin Dashboard"

# Test Sub-Admin Access
curl -s -o /dev/null -w "%{http_code}" http://localhost/subadmin/dashboard
echo " - Sub-Admin Dashboard"

# Test Alumni Access
curl -s -o /dev/null -w "%{http_code}" http://localhost/alumni/dashboard
echo " - Alumni Dashboard"

echo "✅ All tests completed!"
```

Run: `bash test_roles.sh`

---

## 📞 **Troubleshooting**

### Issue: Routes not found
**Solution**: 
```bash
php artisan route:clear
php artisan cache:clear
```

### Issue: Middleware not working
**Solution**: Check `bootstrap/app.php` for middleware registration

### Issue: Validation errors
**Solution**: Check console for detailed Laravel error messages

### Issue: Database errors
**Solution**: 
```bash
php artisan migrate:fresh --seed
```

---

**All features are fully implemented and ready for testing!** 🎉
