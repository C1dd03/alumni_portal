@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'ALUMNI PORTAL'])

@section('title', 'Sponsorships & Donations')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-house-door"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person"></i>
        <span>My Profile</span>
    </a>
    <a href="{{ route('alumni.browse_events') }}" class="nav-item">
        <i class="bi bi-calendar-event"></i>
        <span>Browse Events</span>
    </a>
    <a href="{{ route('alumni.my_events') }}" class="nav-item">
        <i class="bi bi-calendar-check"></i>
        <span>My Events</span>
    </a>
    <a href="{{ route('alumni.event_history') }}" class="nav-item">
        <i class="bi bi-clock-history"></i>
        <span>Event History</span>
    </a>
    <a href="{{ route('alumni.sponsorships') }}" class="nav-item active">
        <i class="bi bi-gift"></i>
        <span>Sponsorships</span>
    </a>
    <a href="{{ route('alumni.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <div class="nav-divider"></div>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="alumni-page-header">
        <div class="page-header-content">
            <h1 class="page-title">
                <i class="bi bi-gift"></i>
                Sponsorships & Donations
            </h1>
            <p class="page-subtitle">Support university and organization events through sponsorships</p>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="alumni-tabs">
        <button class="tab-btn active" data-tab="available-events">
            <i class="bi bi-calendar-heart"></i>
            Available Events
        </button>
        <button class="tab-btn" data-tab="my-donations">
            <i class="bi bi-heart-fill"></i>
            My Donations
        </button>
    </div>

    <!-- Available Events Tab -->
    <div class="tab-content active" id="available-events">
        <!-- Filters -->
        <form method="GET" action="{{ route('alumni.sponsorships') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label for="type" class="form-label">Event Type</label>
                <select id="type" name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="university" {{ request('type') == 'university' ? 'selected' : '' }}>University</option>
                    <option value="organization" {{ request('type') == 'organization' ? 'selected' : '' }}>Organization</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="organization_id" class="form-label">Organization</label>
                <select id="organization_id" name="organization_id" class="form-select">
                    <option value="">All Organizations</option>
                    @foreach(($organizations ?? []) as $org)
                        <option value="{{ $org->id }}" {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                            {{ $org->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>

        <div class="alumni-sponsorship-grid">
            @forelse($events ?? [] as $event)
                @php
                    $eventHasQr = !empty($event->gcash_qr_code);
                    $organizationHasQr = $event->organization && !empty($event->organization->gcash_qr_code);
                    $gcashQrPath = $eventHasQr ? $event->gcash_qr_code : ($organizationHasQr ? $event->organization->gcash_qr_code : null);
                @endphp
                <div class="sponsorship-event-card">
                    <div class="sponsorship-card-header">
                        <div class="event-date-badge-small">
                            <span class="date-day">{{ $event->event_date->format('d') }}</span>
                            <span class="date-month">{{ $event->event_date->format('M') }}</span>
                        </div>
                        @if($event->organization)
                            <span class="event-org-badge">{{ $event->organization->name }}</span>
                        @else
                            <span class="event-org-badge badge-university">University</span>
                        @endif
                    </div>
                    
                    <div class="sponsorship-card-body">
                        <h3 class="sponsorship-event-title">{{ $event->title }}</h3>
                        <p class="sponsorship-event-venue">
                            <i class="bi bi-geo-alt"></i> {{ $event->venue }}
                        </p>
                        <p class="sponsorship-event-desc">{{ Str::limit($event->description, 100) }}</p>
                        
                        @if($gcashQrPath)
                            <div class="gcash-indicator">
                                <i class="bi bi-qr-code"></i>
                                <span>GCash QR Available</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="sponsorship-card-footer">
                        <button class="btn-sponsor-event" data-bs-toggle="modal" data-bs-target="#sponsorModal{{ $event->id }}">
                            <i class="bi bi-heart"></i> Sponsor This Event
                        </button>
                    </div>
                </div>

                <!-- Sponsor Modal -->
                <div class="modal fade" id="sponsorModal{{ $event->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content alumni-modal">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="bi bi-gift"></i>
                                    Sponsor: {{ $event->title }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('alumni.sponsorships.store', $event->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <!-- Event Info -->
                                    <div class="sponsor-event-info">
                                        <p><strong>Event:</strong> {{ $event->title }}</p>
                                        <p><strong>Date:</strong> {{ $event->event_date->format('F d, Y') }}</p>
                                        <p><strong>Organizer:</strong> 
                                            @if($event->organization)
                                                {{ $event->organization->name }}
                                            @else
                                                University
                                            @endif
                                        </p>
                                    </div>

                                    <!-- Payment Method Section -->
                                    @if($gcashQrPath)
                                        <!-- GCash QR Available -->
                                        <div class="gcash-payment-section">
                                            <div class="payment-method-header">
                                                <i class="bi bi-qr-code-scan"></i>
                                                <h6>GCash Payment Available</h6>
                                            </div>
                                            <p class="payment-instruction">Click the button below to view and scan the GCash QR code</p>
                                            <button type="button" class="btn-scan-qr" data-bs-toggle="modal" data-bs-target="#qrModal{{ $event->id }}">
                                                <i class="bi bi-qr-code"></i>
                                                Scan QR Code
                                            </button>
                                        </div>
                                    @else
                                        @if($event->organization)
                                            <!-- No QR Code Yet -->
                                            <div class="payment-info-box">
                                                <i class="bi bi-info-circle"></i>
                                                <p><strong>{{ $event->organization->name }}</strong> hasn't uploaded a GCash QR code yet. Please contact them directly for payment details or proceed with your donation and they will confirm payment manually.</p>
                                            </div>
                                        @else
                                            <!-- University Event -->
                                            <div class="payment-info-box">
                                                <i class="bi bi-info-circle"></i>
                                                <p>This is a university-wide event. Please contact the university administration for payment details or proceed with your donation pledge.</p>
                                            </div>
                                        @endif
                                    @endif

                                    <!-- Donation Amount -->
                                    <div class="form-group">
                                        <label for="amount{{ $event->id }}" class="form-label">
                                            Donation Amount (₱) <span class="required">*</span>
                                        </label>
                                        <input type="number" class="form-input" id="amount{{ $event->id }}" name="amount" min="1" step="0.01" required>
                                    </div>

                                    <!-- Message/Note -->
                                    <div class="form-group">
                                        <label for="message{{ $event->id }}" class="form-label">
                                            Message/Note (Optional)
                                        </label>
                                        <textarea class="form-input" id="message{{ $event->id }}" name="message" rows="3" placeholder="Add a message with your donation..."></textarea>
                                    </div>

                                    <!-- Proof of Payment -->
                                    <div class="form-group">
                                        <label for="proof{{ $event->id }}" class="form-label">
                                            Proof of Payment (Optional)
                                        </label>
                                        <input type="file" class="form-input" id="proof{{ $event->id }}" name="proof_of_payment" accept="image/*">
                                        <small class="form-help">Upload a screenshot of your payment confirmation</small>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="modal-footer">
                                        <button type="button" class="btn-secondary-action" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn-primary-action">
                                            <i class="bi bi-check-circle"></i> Submit Donation
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QR Code Modal -->
                @if($gcashQrPath)
                    <div class="modal fade" id="qrModal{{ $event->id }}" tabindex="-1" aria-labelledby="qrModalLabel{{ $event->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content qr-modal">
                                <div class="modal-header qr-modal-header">
                                    <h5 class="modal-title" id="qrModalLabel{{ $event->id }}">
                                        <i class="bi bi-qr-code-scan"></i>
                                        Scan GCash QR Code
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body qr-modal-body">
                                    <div class="qr-event-info">
                                        <h6>{{ $event->title }}</h6>
                                        <p>
                                            <i class="bi bi-building"></i>
                                            @if($event->organization)
                                                {{ $event->organization->name }}
                                            @else
                                                University
                                            @endif
                                        </p>
                                    </div>
                                    
                                    <div class="qr-code-container">
                                        <div class="qr-code-wrapper">
                                            <img src="{{ asset('storage/' . $gcashQrPath) }}" 
                                                 alt="GCash QR Code" 
                                                 class="qr-code-image"
                                                 id="qrImage{{ $event->id }}">
                                        </div>
                                    </div>

                                    <div class="qr-instructions">
                                        <h6><i class="bi bi-info-circle"></i> How to Pay:</h6>
                                        <ol>
                                            <li>Open your GCash app</li>
                                            <li>Tap "Scan QR" on the home screen</li>
                                            <li>Point your camera at the QR code above</li>
                                            <li>Enter your donation amount</li>
                                            <li>Complete the payment</li>
                                            <li>Take a screenshot of the confirmation</li>
                                            <li>Upload it as proof of payment in the form</li>
                                        </ol>
                                    </div>

                                    <div class="qr-actions">
                                        <button type="button" class="btn-download-qr" onclick="downloadQR('qrImage{{ $event->id }}', '{{ $event->title }}')">
                                            <i class="bi bi-download"></i>
                                            Download QR Code
                                        </button>
                                        <button type="button" class="btn-close-qr" data-bs-dismiss="modal">
                                            <i class="bi bi-check-circle"></i>
                                            Done Scanning
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="empty-state-full">
                    <i class="bi bi-calendar-x"></i>
                    <h3>No Events Available</h3>
                    <p>There are no events available for sponsorship at this time</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- My Donations Tab -->
    <div class="tab-content" id="my-donations">
        <div class="alumni-donations-list">
            @forelse($donations ?? [] as $donation)
                @if($donation->event)
                <div class="donation-history-card">
                    <div class="donation-card-header">
                        <div class="donation-event-info">
                            <h4 class="donation-event-name">{{ $donation->event->title }}</h4>
                            <p class="donation-event-date">
                                <i class="bi bi-calendar3"></i>
                                {{ $donation->event->event_date->format('F d, Y') }}
                            </p>
                        </div>
                        <div class="donation-amount-display">
                            <span class="amount-label">Donation</span>
                            <span class="amount-value">₱{{ number_format($donation->amount, 2) }}</span>
                        </div>
                    </div>
                    
                    <div class="donation-card-body">
                        @if($donation->message)
                            <div class="donation-message">
                                <i class="bi bi-chat-quote"></i>
                                <p>{{ $donation->message }}</p>
                            </div>
                        @endif
                        
                        <div class="donation-meta">
                            <span class="donation-date">
                                <i class="bi bi-clock"></i>
                                Submitted: {{ $donation->created_at->format('M d, Y h:i A') }}
                            </span>
                            <span class="donation-status status-{{ strtolower($donation->status) }}">
                                @if($donation->status === 'pending')
                                    <i class="bi bi-clock-history"></i> Pending Review
                                @elseif($donation->status === 'confirmed')
                                    <i class="bi bi-check-circle"></i> Approved
                                @elseif($donation->status === 'rejected')
                                    <i class="bi bi-x-circle"></i> Rejected
                                @elseif($donation->status === 'cancelled')
                                    <i class="bi bi-dash-circle"></i> Cancelled
                                @else
                                    {{ ucfirst($donation->status) }}
                                @endif
                            </span>
                        </div>
                        @if($donation->status === 'rejected' && $donation->review_notes)
                            <div class="alert alert-danger mt-2 mb-0">
                                <strong>Rejection Reason:</strong> {{ $donation->review_notes }}
                            </div>
                        @endif
                        @if($donation->status === 'confirmed' && $donation->reviewed_at)
                            <div class="alert alert-success mt-2 mb-0">
                                <i class="bi bi-check-circle"></i> Approved on {{ $donation->reviewed_at->format('M d, Y') }}
                            </div>
                        @endif
                    </div>
                </div>
                @endif
            @empty
                <div class="empty-state-full">
                    <i class="bi bi-heart"></i>
                    <h3>No Donations Yet</h3>
                    <p>You haven't made any donations yet. Support an event to get started!</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all tabs and contents
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab and corresponding content
                this.classList.add('active');
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Download QR Code function
        function downloadQR(imageId, eventTitle) {
            const qrImage = document.getElementById(imageId);
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            
            // Set canvas size to match image
            canvas.width = qrImage.naturalWidth;
            canvas.height = qrImage.naturalHeight;
            
            // Draw image on canvas
            ctx.drawImage(qrImage, 0, 0);
            
            // Convert to blob and download
            canvas.toBlob(function(blob) {
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'GCash-QR-' + eventTitle.replace(/[^a-z0-9]/gi, '-') + '.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            });
        }

        // Refresh CSRF token periodically to prevent 419 errors
        function refreshCSRFToken() {
            fetch('{{ route("alumni.dashboard") }}', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newToken = doc.querySelector('meta[name="csrf-token"]');
                if (newToken) {
                    const token = newToken.getAttribute('content');
                    // Update all CSRF token inputs
                    document.querySelectorAll('input[name="_token"]').forEach(input => {
                        input.value = token;
                    });
                    // Update meta tag
                    document.querySelector('meta[name="csrf-token"]').setAttribute('content', token);
                }
            })
            .catch(error => console.log('CSRF refresh failed:', error));
        }

        // Refresh CSRF token every 10 minutes
        setInterval(refreshCSRFToken, 600000);

        // Form submission handling with validation
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form[action*="sponsorships"]');
            
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const amountInput = this.querySelector('input[name="amount"]');
                    const amount = parseFloat(amountInput.value);
                    
                    // Validate amount
                    if (!amount || amount <= 0) {
                        e.preventDefault();
                        alert('Please enter a valid donation amount.');
                        amountInput.focus();
                        return false;
                    }

                    // Confirm submission
                    const confirmed = confirm(`Confirm donation of ₱${amount.toFixed(2)}?`);
                    if (!confirmed) {
                        e.preventDefault();
                        return false;
                    }

                    // Show loading state
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting...';
                    }
                });
            });
        });

        // Handle modal close events to reset forms
        document.addEventListener('DOMContentLoaded', function() {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.addEventListener('hidden.bs.modal', function() {
                    const form = this.querySelector('form');
                    if (form && !form.classList.contains('submitted')) {
                        // Reset form if not submitted
                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Submit Donation';
                        }
                    }
                });
            });
        });
    </script>
@endsection
