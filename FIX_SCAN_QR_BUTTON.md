# Fix: Scan QR Code Button Not Showing

## 🔍 Issue Identified:

The "Scan QR Code" button is not showing because:
1. ❌ The `gcash_qr_code` field doesn't exist in the organizations table
2. ❌ Organizations haven't uploaded QR codes yet

---

## ✅ Solution Applied:

### 1. Created Migration
**File:** `database/migrations/2025_11_24_133800_add_gcash_qr_code_to_organizations_table.php`

Adds `gcash_qr_code` column to organizations table.

### 2. Updated Model
**File:** `app/Models/Organization.php`

Added `'gcash_qr_code'` to the fillable array.

### 3. Improved Messaging
**File:** `resources/views/alumni/sponsorships.blade.php`

Better messages for different scenarios:
- ✅ QR code available → Shows "Scan QR Code" button
- ✅ No QR code → Shows helpful message with organization name
- ✅ University event → Shows university contact message

---

## 🚀 Steps to Fix:

### Step 1: Run Migration

Open terminal in your project directory and run:

```bash
cd c:\xampp\htdocs\alumni_portal_system

# Run the migration
php artisan migrate
```

Expected output:
```
Migrating: 2025_11_24_133800_add_gcash_qr_code_to_organizations_table
Migrated:  2025_11_24_133800_add_gcash_qr_code_to_organizations_table (XX.XXms)
```

### Step 2: Upload a Test QR Code

You have 2 options:

#### Option A: Via Database (Quick Test)

1. Create a test QR code image
2. Save it to: `storage/app/public/qr_codes/test-qr.png`
3. Run this SQL in phpMyAdmin:

```sql
UPDATE organizations 
SET gcash_qr_code = 'qr_codes/test-qr.png' 
WHERE name = 'University Student Government';
```

#### Option B: Via Admin Panel (Proper Way)

1. Login as admin
2. Go to Organizations management
3. Edit "University Student Government"
4. Upload GCash QR code image
5. Save changes

---

## 📝 Quick Test with Sample QR Code:

### Create a Test QR Code:

1. **Create directory:**
```bash
mkdir storage\app\public\qr_codes
```

2. **Download a sample GCash QR code** or create one from:
   - https://www.gcash.com (Generate QR)
   - Or use any QR code generator

3. **Save as:** `storage/app/public/qr_codes/test-gcash-qr.png`

4. **Create storage link** (if not exists):
```bash
php artisan storage:link
```

5. **Update database:**
```sql
UPDATE organizations 
SET gcash_qr_code = 'qr_codes/test-gcash-qr.png' 
WHERE name = 'University Student Government';
```

---

## 🧪 Testing:

After running migration and uploading QR code:

1. **Refresh the sponsorships page**
2. **Click "Sponsor This Event"** for Tree planting
3. **You should now see:**
   ```
   🔍 GCash Payment Available
   Click the button below to view and scan the GCash QR code
   [🔲 Scan QR Code]  ← This button should appear!
   ```

4. **Click the button**
5. **QR modal should popup** with the QR code

---

## 📊 What Changed:

### Database Structure:
```
organizations table
├── id
├── name
├── logo
├── gcash_qr_code  ← NEW FIELD
├── description
├── ...
```

### Logic Flow:
```
Event has organization?
    ├─ Yes → Organization has QR code?
    │         ├─ Yes → Show "Scan QR Code" button ✅
    │         └─ No  → Show "No QR code yet" message
    └─ No  → Show "University event" message
```

---

## 🎯 Expected Result:

### Before Fix:
```
⚠️ Contact the organizer for payment details
```

### After Fix (with QR uploaded):
```
🔍 GCash Payment Available
Click the button below to view and scan the GCash QR code
[🔲 Scan QR Code]  ← Green button appears!
```

### After Fix (no QR yet):
```
ℹ️ University Student Government hasn't uploaded a 
   GCash QR code yet. Please contact them directly...
```

---

## 🔧 Alternative: Enable for All Organizations

If you want to test immediately without uploading QR codes, you can temporarily modify the condition:

**File:** `resources/views/alumni/sponsorships.blade.php` (Line 134)

**Temporary test code:**
```php
@if($event->organization)
    <!-- Always show for testing -->
    <div class="gcash-payment-section">
        <div class="payment-method-header">
            <i class="bi bi-qr-code-scan"></i>
            <h6>GCash Payment Available (TEST MODE)</h6>
        </div>
        <p class="payment-instruction">Click the button below to view and scan the GCash QR code</p>
        <button type="button" class="btn-scan-qr" data-bs-toggle="modal" data-bs-target="#qrModal{{ $event->id }}">
            <i class="bi bi-qr-code"></i>
            Scan QR Code
        </button>
    </div>
@endif
```

**Note:** Remember to revert this after testing!

---

## 📋 Checklist:

- [ ] Run migration: `php artisan migrate`
- [ ] Create qr_codes directory in storage
- [ ] Upload test QR code image
- [ ] Create storage link: `php artisan storage:link`
- [ ] Update organization with QR code path
- [ ] Refresh browser (Ctrl + F5)
- [ ] Test sponsorship modal
- [ ] Verify "Scan QR Code" button appears
- [ ] Click button and verify QR modal opens

---

## 🎓 For Production:

### Admin Panel Integration:

Add QR code upload field to organization profile form:

**In organization edit form:**
```html
<div class="form-group">
    <label>GCash QR Code</label>
    <input type="file" name="gcash_qr_code" accept="image/*">
    @if($organization->gcash_qr_code)
        <img src="{{ asset('storage/' . $organization->gcash_qr_code) }}" 
             style="max-width: 200px; margin-top: 10px;">
    @endif
</div>
```

**In controller:**
```php
if ($request->hasFile('gcash_qr_code')) {
    $path = $request->file('gcash_qr_code')->store('qr_codes', 'public');
    $validated['gcash_qr_code'] = $path;
}
```

---

## ✅ Summary:

**Problem:** Button not showing because:
1. Database field missing
2. No QR codes uploaded

**Solution:**
1. ✅ Added migration for `gcash_qr_code` field
2. ✅ Updated Organization model
3. ✅ Improved error messages
4. ✅ Created test instructions

**Next Steps:**
1. Run `php artisan migrate`
2. Upload QR code for organization
3. Test the feature

---

**After completing these steps, the "Scan QR Code" button will appear!** 🎉
