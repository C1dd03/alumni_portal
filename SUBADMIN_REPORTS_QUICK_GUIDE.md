# Sub-Admin Reports & Analytics - Quick Reference Guide

## 📊 Overview
The Reports & Analytics module provides comprehensive insights into your organization's events, member participation, and sponsorships/donations.

## 🎯 Access Points

### Main Dashboard
**URL**: `/subadmin/reports`
- Click "Reports & Analytics" in the sidebar
- View quick overview statistics
- Choose from three report modules

## 📋 Report Modules

### 1️⃣ Event Attendance Reports
**URL**: `/subadmin/reports/attendance`

**What You Can Do:**
- Track attendance for all organization events
- View present, absent, and late statistics
- Filter by date range, event type, or specific event
- See attendance rates with visual progress bars
- Export data to PDF or CSV

**Key Metrics:**
- Total Events
- Total Registered
- Total Attended
- Average Attendance Rate

**Visualizations:**
- Pie chart: Attended vs Absent vs Late
- Progress bars for each metric
- Detailed table with all events

**Filters Available:**
- Start Date
- End Date
- Event Type (Organization/University)
- Specific Event

**Export Options:**
- PDF: Professional report with organization header
- CSV: Spreadsheet-compatible format

---

### 2️⃣ Participation Analytics
**URL**: `/subadmin/reports/participation`

**What You Can Do:**
- Analyze overall member engagement
- Compare event performance
- View monthly participation trends
- See batch-level participation rates
- Get AI-generated insights

**Key Metrics:**
- Total Members
- Active Participants
- Participation Rate (%)
- Total Events

**Visualizations:**
- Bar chart: Event comparison (Registered vs Attended)
- Line chart: Monthly trends (6 months)
- Batch participation table with progress bars

**AI Insights Include:**
- Overall participation assessment
- Best performing event
- Monthly trend analysis
- Top performing batch

**Filters Available:**
- Start Date (default: 6 months ago)
- End Date (default: today)

---

### 3️⃣ Sponsorship & Donation Reports
**URL**: `/subadmin/reports/sponsorships`

**What You Can Do:**
- Track all sponsorships and donations
- View QR code vs Cash breakdown
- Monitor pending confirmations
- Analyze donation trends
- Export financial reports

**Key Metrics:**
- Total Amount Collected
- Total Sponsors
- QR Donations
- Cash Donations
- Average Donation
- Pending Amount

**Visualizations:**
- Pie chart: QR vs Cash donations
- Doughnut chart: Status breakdown
- Line chart: Monthly donation trends
- Detailed sponsorship table

**Filters Available:**
- Start Date
- End Date
- Event
- Status (Confirmed/Pending/Cancelled)

**Export Options:**
- PDF: Financial report with breakdown
- CSV: Transaction-level data

---

## 🎨 Understanding the Color Codes

### Summary Cards
- **Blue Border**: General metrics (events, members)
- **Green Border**: Positive metrics (attended, confirmed)
- **Yellow Border**: Pending/warning metrics
- **Red Border**: Negative metrics (absent, cancelled)

### Status Badges
- **Green**: Attended, Confirmed, Active
- **Yellow**: Late, Pending
- **Red**: Absent, Cancelled
- **Blue**: Registered, Organization events
- **Cyan**: QR Code donations

### Progress Bars
- **Green (75%+)**: Excellent performance
- **Yellow (50-74%)**: Good performance
- **Red (<50%)**: Needs improvement

---

## 📤 Export Features

### PDF Exports Include:
- Organization name and logo area
- Report title and type
- Generation timestamp
- Applied filters summary
- Summary statistics
- Detailed tables
- Footer with generation info

### CSV Exports Include:
- All relevant columns
- Clean, spreadsheet-ready format
- Headers for easy sorting
- Filtered data only

---

## 💡 Tips for Best Results

### Event Attendance Reports
1. Use date filters to focus on specific periods
2. Compare attendance rates across event types
3. Export before/after event for tracking
4. Look for patterns in late arrivals

### Participation Analytics
1. Review insights for actionable recommendations
2. Check batch participation to target specific groups
3. Monitor monthly trends for engagement patterns
4. Use event comparison to replicate successful events

### Sponsorship Reports
1. Track QR vs Cash to optimize collection methods
2. Monitor pending donations for follow-up
3. Use monthly trends for budget planning
4. Export for financial record-keeping

---

## 🔍 Common Use Cases

### Monthly Reporting
1. Go to Reports & Analytics
2. Select each module
3. Set date filter to last month
4. Export all three reports as PDF
5. Compile for monthly summary

### Event Post-Analysis
1. Go to Event Attendance Reports
2. Filter by specific event
3. Review attendance rate
4. Export for records
5. Use insights for future planning

### Financial Tracking
1. Go to Sponsorship Reports
2. Set date range for fiscal period
3. Review total amounts
4. Check pending donations
5. Export for accounting

### Member Engagement Review
1. Go to Participation Analytics
2. Review participation rate
3. Check batch-level data
4. Read AI insights
5. Plan targeted engagement campaigns

---

## 📊 Data Refresh

- All data is **real-time**
- No manual refresh needed
- Filters apply instantly
- Charts update automatically

---

## ❓ Frequently Asked Questions

**Q: How often should I check reports?**
A: Weekly for active monitoring, monthly for comprehensive reviews.

**Q: Can I export filtered data?**
A: Yes! All exports include only the filtered data you're viewing.

**Q: What's the difference between registered and attended?**
A: Registered = signed up, Attended = actually showed up.

**Q: How are insights generated?**
A: Automatically based on your data patterns and performance thresholds.

**Q: Can I see historical data?**
A: Yes, use date filters to view any time period.

**Q: What if I have no data?**
A: Empty state messages will appear. Start by creating events and tracking attendance.

---

## 🎯 Quick Actions

| Task | Steps |
|------|-------|
| **Export All Reports** | Visit each module → Click Export PDF → Repeat for all three |
| **Check This Month** | Apply date filter: Start = 1st of month, End = Today |
| **Find Best Event** | Go to Participation Analytics → Check Event Comparison chart |
| **Track Donations** | Go to Sponsorship Reports → Review total amount card |
| **Batch Analysis** | Go to Participation Analytics → Scroll to Batch table |

---

## 📞 Need Help?

- Review this guide for common tasks
- Check the main implementation documentation
- Contact system administrator for technical issues

---

**Last Updated**: November 24, 2024  
**Module Version**: 1.0  
**Status**: Fully Operational
