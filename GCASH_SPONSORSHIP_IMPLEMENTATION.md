# GCash Sponsorship Feature Implementation

## Overview
This document outlines the complete implementation of the GCash sponsorship feature with a comprehensive review workflow across Alumni, Sub-Admin, and Admin modules.

## Implementation Summary

### 1. Database Changes
**File:** `database/migrations/2025_11_23_081100_create_event_sponsorships_table.php`

**Changes:**
- Added `proof_of_payment` field (string, nullable) - stores path to uploaded payment proof
- Added `review_notes` field (text, nullable) - stores admin/sub-admin review comments
- Added `reviewed_by` field (foreign key to users) - tracks who reviewed the sponsorship
- Added `reviewed_at` field (timestamp, nullable) - tracks when review was done
- Updated `status` enum to include 'rejected' status: `['pending', 'confirmed', 'cancelled', 'rejected']`

### 2. Model Updates
**File:** `app/Models/EventSponsorship.php`

**Changes:**
- Added new fields to `$fillable` array: `proof_of_payment`, `review_notes`, `reviewed_by`, `reviewed_at`
- Added `reviewed_at` to `$casts` as datetime
- Added `reviewer()` relationship method to link to User model
- Added helper methods:
  - `isPending()` - checks if status is pending
  - `isRejected()` - checks if status is rejected
  - `hasProofOfPayment()` - checks if proof of payment exists

### 3. Alumni Module Updates

#### Controller Changes
**File:** `app/Http/Controllers/AlumniController.php`

**Changes in `sponsorships()` method:**
- Now fetches actual user donations from database with relationships
- Displays donation history with status and review information

**Changes in `storeSponsorship()` method:**
- Saves sponsorship to database with all details
- Handles proof of payment file upload to `storage/sponsorship_proofs`
- Automatically determines type based on proof upload (qr_code if proof exists, cash otherwise)
- Sets status to 'pending' for review
- Logs activity for tracking

#### View Updates
**File:** `resources/views/alumni/sponsorships.blade.php`

**Changes:**
- Updated donation history display to show:
  - Pending Review status
  - Approved status with approval date
  - Rejected status with rejection reason
  - Cancelled status
- Added alert boxes for rejected sponsorships showing review notes
- Added success alert for approved sponsorships showing approval date

### 4. Sub-Admin Module Updates

#### Controller Changes
**File:** `app/Http/Controllers/SubAdminController.php`

**Updated Methods:**
- `confirmSponsorship()` - Now accepts review notes and tracks reviewer
- `rejectSponsorship()` - NEW method to reject sponsorships with required reason
- Both methods now update `reviewed_by`, `reviewed_at`, and `review_notes` fields

#### Route Updates
**File:** `routes/web.php`

**Added Route:**
```php
Route::post('/sponsorships/{id}/reject', [SubAdminController::class, 'rejectSponsorship'])->name('sponsorships.reject');
```

#### View Updates
**File:** `resources/views/subadmin/event_sponsorships.blade.php`

**Major Changes:**
- Changed "Reference" column to "Proof" column
- Added "View Proof" button for sponsorships with uploaded proof
- Updated Actions column to show approve/reject buttons for pending sponsorships
- Shows reviewer name for confirmed sponsorships
- Shows "View Reason" button for rejected sponsorships

**Added Modals:**
1. **Proof of Payment Modal** - Displays uploaded payment proof image
2. **Approve Modal** - Confirmation dialog with optional review notes
3. **Reject Modal** - Requires mandatory rejection reason
4. **Review Notes Modal** - Shows rejection reason for rejected sponsorships

**File:** `resources/views/subadmin/sponsorships.blade.php`

**Changes:**
- Updated status badges to include rejected status
- Changed actions to "View Details" link for all sponsorships
- Simplified the interface to direct users to event-specific sponsorship page

### 5. Admin Module Updates

#### Controller Changes
**File:** `app/Http/Controllers/AdminController.php`

**New Methods:**
- `sponsorships()` - Lists all sponsorships with filtering options
  - Filter by status (pending, confirmed, rejected, cancelled)
  - Filter by type (qr_code, cash, in_kind)
  - Filter by organization
  - Filter by date range
  - Shows comprehensive statistics
- `viewSponsorship()` - View detailed information about a specific sponsorship

#### Route Updates
**File:** `routes/web.php`

**Added Routes:**
```php
Route::get('/sponsorships', [AdminController::class, 'sponsorships'])->name('sponsorships');
Route::get('/sponsorships/{id}', [AdminController::class, 'viewSponsorship'])->name('sponsorships.view');
```

#### New View
**File:** `resources/views/admin/sponsorships.blade.php`

**Features:**
- Statistics dashboard showing:
  - Total confirmed amount
  - Pending amount
  - GCash/QR donations
  - Cash donations
- Advanced filtering system
- Comprehensive sponsorship table with all details
- Proof of payment viewing modal
- Links to event and organization details

## Workflow Process

### 1. Alumni Submits Sponsorship
1. Alumni browses available events on sponsorships page
2. Clicks "Sponsor This Event" button
3. Optionally scans GCash QR code if available
4. Enters donation amount and optional message
5. **Uploads proof of payment (screenshot of GCash transaction)**
6. Submits sponsorship
7. Sponsorship is saved with status = 'pending'

### 2. Sub-Admin Reviews Sponsorship
1. Sub-Admin navigates to Sponsorships page
2. Clicks on specific event to view sponsorships
3. Sees pending sponsorships with "View Proof" button
4. Clicks "View Proof" to see uploaded payment screenshot
5. **Reviews the proof of payment**
6. Two options:
   - **Approve:** Clicks approve button, optionally adds review notes
   - **Reject:** Clicks reject button, MUST provide rejection reason
7. Sponsorship status updates to 'confirmed' or 'rejected'
8. Review is tracked with reviewer name and timestamp

### 3. Alumni Sees Review Result
1. Alumni checks "My Donations" tab
2. Sees updated status:
   - **Approved:** Green success alert with approval date
   - **Rejected:** Red alert with rejection reason
   - **Pending:** Yellow badge showing "Pending Review"

### 4. Admin Monitors All Sponsorships
1. Admin navigates to Sponsorships page
2. Views all sponsorships across all organizations
3. Can filter by status, type, organization, date range
4. Sees comprehensive statistics
5. Can view proof of payment for any sponsorship
6. Can drill down to specific sponsorship details

## Key Features

### Security & Validation
- Proof of payment files validated (image only, max 2MB)
- Files stored securely in `storage/sponsorship_proofs`
- Only organization sub-admins can review their own event sponsorships
- Rejection requires mandatory reason (max 500 characters)

### User Experience
- Clear status indicators with icons and colors
- Modal-based workflows for clean interface
- Proof of payment displayed in large, zoomable modal
- Rejection reasons clearly communicated to alumni
- Review tracking shows who approved/rejected and when

### Admin Oversight
- Complete visibility of all sponsorships
- Advanced filtering and search capabilities
- Statistics dashboard for quick insights
- Audit trail through activity logs

## Database Migration Required

To apply these changes, run:
```bash
php artisan migrate:fresh --seed
```

**Note:** This will reset the database. If you have existing data, create a new migration to add the columns instead.

## Testing Checklist

### Alumni Testing
- [ ] Submit sponsorship without proof of payment
- [ ] Submit sponsorship with proof of payment
- [ ] View donation history
- [ ] See pending status
- [ ] See approved status with date
- [ ] See rejected status with reason

### Sub-Admin Testing
- [ ] View event sponsorships
- [ ] View proof of payment
- [ ] Approve sponsorship with notes
- [ ] Approve sponsorship without notes
- [ ] Reject sponsorship with reason
- [ ] View rejection reason for rejected sponsorships
- [ ] Verify reviewer name appears

### Admin Testing
- [ ] View all sponsorships
- [ ] Filter by status
- [ ] Filter by type
- [ ] Filter by organization
- [ ] Filter by date range
- [ ] View proof of payment
- [ ] View statistics
- [ ] Navigate to event details

## Files Modified/Created

### Modified Files:
1. `database/migrations/2025_11_23_081100_create_event_sponsorships_table.php`
2. `app/Models/EventSponsorship.php`
3. `app/Http/Controllers/AlumniController.php`
4. `app/Http/Controllers/SubAdminController.php`
5. `app/Http/Controllers/AdminController.php`
6. `routes/web.php`
7. `resources/views/alumni/sponsorships.blade.php`
8. `resources/views/subadmin/event_sponsorships.blade.php`
9. `resources/views/subadmin/sponsorships.blade.php`

### Created Files:
1. `resources/views/admin/sponsorships.blade.php`
2. `GCASH_SPONSORSHIP_IMPLEMENTATION.md` (this file)

## Support & Maintenance

### Common Issues
1. **419 Page Expired Error:** CSRF token refresh is implemented in alumni view
2. **File Upload Errors:** Check storage permissions and max upload size
3. **Missing Proof Images:** Verify storage symlink is created (`php artisan storage:link`)

### Future Enhancements
- Email notifications for approval/rejection
- Bulk approval for sub-admins
- Export sponsorship reports
- Integration with actual GCash API
- Automatic proof verification using OCR

## Conclusion

The GCash sponsorship feature is now fully functional with a complete review workflow. Alumni can submit sponsorships with proof of payment, Sub-Admins can review and approve/reject them, and Admins have full oversight of all sponsorships across the platform.
