# GCash Sponsorship Feature - Quick Reference Guide

## 🚀 Quick Start

### Step 1: Run Database Migration
```bash
php artisan migrate:fresh --seed
```

### Step 2: Create Storage Symlink (if not exists)
```bash
php artisan storage:link
```

### Step 3: Test the Feature
Access the following URLs based on your role:
- **Alumni:** `/alumni/sponsorships`
- **Sub-Admin:** `/subadmin/sponsorships`
- **Admin:** `/admin/sponsorships`

---

## 📋 Feature Overview

### For Alumni
**Submit a Sponsorship:**
1. Go to Sponsorships page
2. Browse available events
3. Click "Sponsor This Event"
4. Scan GCash QR code (if available)
5. Enter amount and message
6. **Upload proof of payment** (screenshot)
7. Submit

**Check Status:**
- View "My Donations" tab
- See status: Pending Review, Approved, or Rejected
- If rejected, see the reason why

### For Sub-Admins
**Review Sponsorships:**
1. Go to Sponsorships → Select Event
2. See pending sponsorships
3. Click "View Proof" to see payment screenshot
4. Click ✓ to Approve (optional notes)
5. Click ✗ to Reject (reason required)

**Key Points:**
- You can only review sponsorships for YOUR organization's events
- Rejection requires a reason (helps alumni understand)
- Your name is recorded as the reviewer

### For Admins
**Monitor All Sponsorships:**
1. Go to Sponsorships page
2. View all sponsorships across all organizations
3. Use filters: Status, Type, Organization, Date
4. View statistics dashboard
5. Click "Details" to see full information

---

## 🔄 Workflow Diagram

```
Alumni Submits Sponsorship (with proof)
           ↓
    Status: PENDING
           ↓
Sub-Admin Reviews Proof
           ↓
    ┌──────┴──────┐
    ↓             ↓
APPROVE        REJECT
(optional      (reason
 notes)        required)
    ↓             ↓
Status:       Status:
CONFIRMED     REJECTED
    ↓             ↓
Alumni sees   Alumni sees
success +     rejection
approval      reason
date
```

---

## 📊 Status Types

| Status | Description | Who Can Set |
|--------|-------------|-------------|
| **Pending** | Awaiting review | System (on submit) |
| **Confirmed** | Approved by sub-admin | Sub-Admin |
| **Rejected** | Denied with reason | Sub-Admin |
| **Cancelled** | Cancelled by sub-admin | Sub-Admin |

---

## 🎯 Key Features

### ✅ What's Working
- ✓ Alumni can upload proof of payment
- ✓ Sub-admins can view proof images
- ✓ Approve/Reject workflow with tracking
- ✓ Rejection reasons shown to alumni
- ✓ Reviewer tracking (who approved/rejected)
- ✓ Admin oversight of all sponsorships
- ✓ Advanced filtering and statistics
- ✓ Activity logging for audit trail

### 🔒 Security Features
- File validation (images only, max 2MB)
- Secure file storage
- Role-based access control
- CSRF protection
- SQL injection prevention

---

## 🗂️ Database Fields

### event_sponsorships table
```
- proof_of_payment (string) - File path to uploaded proof
- review_notes (text) - Admin/sub-admin comments
- reviewed_by (foreign key) - User who reviewed
- reviewed_at (timestamp) - When reviewed
- status (enum) - pending, confirmed, rejected, cancelled
```

---

## 🔗 Important Routes

### Alumni Routes
- `GET /alumni/sponsorships` - View events and donations
- `POST /alumni/sponsorships/{event}` - Submit sponsorship

### Sub-Admin Routes
- `GET /subadmin/sponsorships` - List all sponsorships
- `GET /subadmin/events/{id}/sponsorships` - Event-specific sponsorships
- `POST /subadmin/sponsorships/{id}/confirm` - Approve sponsorship
- `POST /subadmin/sponsorships/{id}/reject` - Reject sponsorship

### Admin Routes
- `GET /admin/sponsorships` - View all sponsorships
- `GET /admin/sponsorships/{id}` - View sponsorship details

---

## 🐛 Troubleshooting

### Issue: Can't upload proof of payment
**Solution:** 
- Check file size (max 2MB)
- Ensure file is an image (jpg, png, jpeg)
- Verify storage folder has write permissions

### Issue: Proof image not displaying
**Solution:**
```bash
php artisan storage:link
```

### Issue: 419 Page Expired Error
**Solution:** Already handled with CSRF token refresh in alumni view

### Issue: Sub-admin can't see sponsorships
**Solution:** Verify sub-admin is assigned to an organization

---

## 📝 Testing Scenarios

### Test Case 1: Happy Path
1. Alumni submits sponsorship with proof ✓
2. Sub-admin views proof ✓
3. Sub-admin approves ✓
4. Alumni sees approved status ✓

### Test Case 2: Rejection Path
1. Alumni submits sponsorship with proof ✓
2. Sub-admin views proof ✓
3. Sub-admin rejects with reason ✓
4. Alumni sees rejection reason ✓

### Test Case 3: No Proof Path
1. Alumni submits sponsorship without proof ✓
2. Type automatically set to "cash" ✓
3. Sub-admin sees "No proof" ✓
4. Sub-admin can still approve/reject ✓

---

## 💡 Tips & Best Practices

### For Alumni
- Always upload clear proof of payment screenshots
- Include transaction reference number in message
- Check status regularly in "My Donations" tab

### For Sub-Admins
- Review proof carefully before approving
- Provide clear rejection reasons
- Add notes for internal tracking
- Process pending sponsorships promptly

### For Admins
- Monitor pending sponsorships across organizations
- Use filters to identify issues
- Export reports for financial tracking
- Review rejection patterns

---

## 📞 Support

For issues or questions:
1. Check this guide first
2. Review `GCASH_SPONSORSHIP_IMPLEMENTATION.md` for technical details
3. Check activity logs for audit trail
4. Contact system administrator

---

## 🎉 Success Indicators

Your implementation is working correctly if:
- ✓ Alumni can submit sponsorships with proof
- ✓ Proof images display in modals
- ✓ Sub-admins can approve/reject
- ✓ Alumni see updated status and reasons
- ✓ Admin sees all sponsorships with filters
- ✓ Statistics show correct amounts
- ✓ Activity logs record all actions

---

**Last Updated:** November 2025
**Version:** 1.0
