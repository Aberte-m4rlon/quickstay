@props(['type' => 'available'])

@php
    $map = [
        'available' => [
            'label' => 'Available',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'dot' => 'bg-success-600',
        ],
        'partial' => [
            'label' => 'Partial Slots',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-200',
            'dot' => 'bg-gold-500',
        ],
        'full' => [
            'label' => 'Full',
            'classes' => 'bg-danger-50 text-danger-700 border-danger-200',
            'dot' => 'bg-danger-600',
        ],
        'verified' => [
            'label' => 'Verified',
            'classes' => 'bg-gold-400 text-charcoal-900 border-gold-500/40',
            'icon' => 'shield-check',
        ],
        'pending' => [
            'label' => 'Pending Review',
            'classes' => 'bg-cream-100 text-charcoal-800 border-beige-200',
            'dot' => 'bg-gold-500',
        ],
        'new' => [
            'label' => 'New',
            'classes' => 'bg-gold-100 text-charcoal-900 border-gold-300',
            'dot' => 'bg-gold-600',
        ],
        'read' => [
            'label' => 'Viewed',
            'classes' => 'bg-cream-100 text-taupe-600 border-beige-200',
            'dot' => 'bg-taupe-400',
        ],
        'responded' => [
            'label' => 'Responded',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'dot' => 'bg-success-600',
        ],
        'approved' => [
            'label' => 'Visit Approved',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'icon' => 'check-circle-2',
        ],
        'declined' => [
            'label' => 'Declined',
            'classes' => 'bg-danger-50 text-danger-700 border-danger-200',
            'dot' => 'bg-danger-600',
        ],
        'cancelled' => [
            'label' => 'Cancelled',
            'classes' => 'bg-cream-100 text-taupe-500 border-beige-200',
            'dot' => 'bg-taupe-400',
        ],
        'featured' => [
            'label' => 'Featured',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-300',
            'icon' => 'star',
        ],
        'occupied' => [
            'label' => 'Occupied',
            'classes' => 'bg-charcoal-900 text-ivory-100 border-charcoal-800',
            'dot' => 'bg-gold-400',
        ],
        'reserved' => [
            'label' => 'Reserved',
            'classes' => 'bg-gold-100 text-charcoal-900 border-gold-300',
            'dot' => 'bg-gold-600',
        ],
        'maintenance' => [
            'label' => 'Maintenance',
            'classes' => 'bg-cream-200 text-charcoal-800 border-beige-300',
            'dot' => 'bg-taupe-600',
        ],
        'draft' => [
            'label' => 'Draft',
            'classes' => 'bg-cream-100 text-taupe-600 border-beige-200',
            'dot' => 'bg-taupe-400',
        ],
        'pending_verification' => [
            'label' => 'Pending Verification',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-200',
            'dot' => 'bg-gold-500',
        ],
        'published' => [
            'label' => 'Published',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'icon' => 'check-circle-2',
        ],
        'rejected' => [
            'label' => 'Rejected',
            'classes' => 'bg-danger-50 text-danger-700 border-danger-200',
            'dot' => 'bg-danger-600',
        ],
        'withdrawn' => [
            'label' => 'Withdrawn',
            'classes' => 'bg-cream-100 text-taupe-600 border-beige-200',
            'dot' => 'bg-taupe-400',
        ],
        'converted' => [
            'label' => 'Active Stay',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'icon' => 'check-circle-2',
        ],
        'active' => [
            'label' => 'Active',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'dot' => 'bg-success-600',
        ],
        'pending_renewal' => [
            'label' => 'Renewal Requested',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-300',
            'dot' => 'bg-gold-500',
        ],
        'ended' => [
            'label' => 'Ended',
            'classes' => 'bg-cream-100 text-taupe-600 border-beige-200',
            'dot' => 'bg-taupe-500',
        ],
        'notice_given' => [
            'label' => 'Move-Out Notice',
            'classes' => 'bg-gold-100 text-charcoal-900 border-gold-300',
            'dot' => 'bg-gold-600',
        ],
        'moved_out' => [
            'label' => 'Moved Out',
            'classes' => 'bg-cream-100 text-taupe-600 border-beige-200',
            'dot' => 'bg-taupe-400',
        ],
        'paid' => [
            'label' => 'Paid',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'icon' => 'check-circle-2',
        ],
        'unpaid' => [
            'label' => 'Unpaid',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-200',
            'dot' => 'bg-gold-600',
        ],
        'overdue' => [
            'label' => 'Overdue',
            'classes' => 'bg-danger-50 text-danger-700 border-danger-200',
            'dot' => 'bg-danger-600',
        ],
        'confirmed' => [
            'label' => 'Confirmed',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'icon' => 'check-circle-2',
        ],
        'pending_payment' => [
            'label' => 'Awaiting Payment',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-300',
            'dot' => 'bg-gold-500',
        ],
        'under_review' => [
            'label' => 'Under Review',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-300',
            'dot' => 'bg-gold-500',
        ],
        'open' => [
            'label' => 'Open',
            'classes' => 'bg-gold-100 text-charcoal-900 border-gold-300',
            'dot' => 'bg-gold-600',
        ],
        'in_progress' => [
            'label' => 'In Progress',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-300',
            'dot' => 'bg-gold-500',
        ],
        'investigating' => [
            'label' => 'Investigating',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-300',
            'dot' => 'bg-gold-600',
        ],
        'resolved' => [
            'label' => 'Resolved',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'icon' => 'check-circle-2',
        ],
        'closed' => [
            'label' => 'Closed',
            'classes' => 'bg-cream-100 text-taupe-600 border-beige-200',
            'dot' => 'bg-taupe-400',
        ],
        'suspended' => [
            'label' => 'Suspended',
            'classes' => 'bg-danger-50 text-danger-700 border-danger-200',
            'dot' => 'bg-danger-600',
        ],
        'super_admin' => [
            'label' => 'Super Admin',
            'classes' => 'bg-charcoal-900 text-gold-400 border-gold-500/40',
            'icon' => 'shield',
        ],
        'partially_paid' => [
            'label' => 'Partially Paid',
            'classes' => 'bg-gold-100 text-charcoal-900 border-gold-400',
            'dot' => 'bg-gold-600',
        ],
        'refunded' => [
            'label' => 'Refunded / Reversed',
            'classes' => 'bg-cream-200 text-charcoal-800 border-beige-300',
            'dot' => 'bg-taupe-600',
        ],
        'pending_signature' => [
            'label' => 'Pending Signature',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-300',
            'dot' => 'bg-gold-500',
        ],
        'expiring_soon' => [
            'label' => 'Expiring Soon',
            'classes' => 'bg-gold-100 text-charcoal-900 border-gold-300',
            'dot' => 'bg-gold-600',
        ],
        'expired' => [
            'label' => 'Expired',
            'classes' => 'bg-danger-50 text-danger-700 border-danger-200',
            'dot' => 'bg-danger-600',
        ],
        'terminated' => [
            'label' => 'Terminated',
            'classes' => 'bg-danger-50 text-danger-700 border-danger-200',
            'dot' => 'bg-danger-600',
        ],
        'inactive' => [
            'label' => 'Inactive',
            'classes' => 'bg-cream-100 text-taupe-600 border-beige-200',
            'dot' => 'bg-taupe-400',
        ],
        'completed' => [
            'label' => 'Completed',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'icon' => 'check-circle-2',
        ],
    ];
    $typeKey = strtolower((string) $type);
    $cfg = $map[$typeKey] ?? [
        'label' => ucfirst(str_replace('_', ' ', (string) $type)),
        'classes' => 'bg-cream-100 text-charcoal-800 border-beige-200',
        'dot' => 'bg-taupe-500',
    ];
    $livePulse = in_array($typeKey, ['available', 'partial', 'pending', 'pending_verification', 'reserved', 'new', 'overdue', 'in_progress', 'open', 'expiring_soon', 'pending_signature'], true);
@endphp

<span {{ $attributes->merge(['class' => "qs-status-badge inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border whitespace-nowrap {$cfg['classes']}"]) }}>
    @if(!empty($cfg['icon']))
        <x-icon :name="$cfg['icon']" class="w-3.5 h-3.5 text-charcoal-900" />
    @else
        <span class="relative inline-flex items-center justify-center w-1.5 h-1.5 shrink-0" aria-hidden="true">
            @if($livePulse)
                <span class="qs-dot-live {{ $cfg['dot'] }}"></span>
            @endif
            <span class="relative w-1.5 h-1.5 rounded-full {{ $cfg['dot'] }}"></span>
        </span>
    @endif
    <span>{{ $cfg['label'] }}</span>
</span>
