<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Bedspace;
use App\Models\OwnerVerification;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Role;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminGovernanceController extends Controller
{
    public function rentals()
    {
        $applications = RentalApplication::with(['tenant', 'property', 'room', 'bedspace'])->latest()->take(25)->get();
        $reservations = Reservation::with(['tenant', 'property', 'room', 'bedspace'])->latest()->take(25)->get();
        $contracts = RentalContract::with(['tenant', 'owner', 'property', 'room', 'bedspace'])->latest()->take(25)->get();

        return view('admin.rentals', compact('applications', 'reservations', 'contracts'));
    }

    public function payments()
    {
        $payments = Payment::with(['tenant', 'owner', 'property', 'invoice'])->latest()->take(40)->get();
        $invoices = RentInvoice::with(['tenant', 'owner', 'property'])->orderByDesc('due_date')->take(40)->get();

        $totals = [
            'verified' => Payment::where('status', 'verified')->sum('amount'),
            'pending' => Payment::where('status', 'pending')->sum('amount'),
            'overdue' => RentInvoice::where('status', 'overdue')->get()->sum->remainingBalance(),
        ];

        return view('admin.payments', compact('payments', 'invoices', 'totals'));
    }

    public function complaints(Request $request)
    {
        $status = $request->string('status', 'all')->toString();
        $tickets = SupportTicket::with(['user', 'property', 'assignee'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $admins = User::whereIn('role', ['admin', 'super_admin'])->orderBy('name')->get(['id', 'name']);

        return view('admin.complaints', compact('tickets', 'status', 'admins'));
    }

    public function updateTicket(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', 'in:open,investigating,resolved,closed'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'resolution_notes' => ['nullable', 'string', 'max:1500'],
        ]);

        $ticket->update([
            'status' => $data['status'],
            'assigned_to' => $data['assigned_to'] ?? $ticket->assigned_to,
            'resolution_notes' => $data['resolution_notes'] ?? $ticket->resolution_notes,
            'resolved_at' => in_array($data['status'], ['resolved', 'closed'], true) ? now() : null,
        ]);

        NotificationService::notify(
            $ticket->user_id,
            'support',
            'Support Ticket Update: ' . $ticket->ticket_number,
            'Status updated to ' . ucfirst($data['status']) . '.',
            '/tenant/support'
        );

        AuditLogService::record(auth()->user(), 'support.ticket_updated', 'SupportTicket', $ticket->id, [
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Ticket ' . $ticket->ticket_number . ' updated.');
    }

    public function analytics()
    {
        $byProvince = Property::selectRaw("COALESCE(province, 'Oriental Mindoro') as province, COUNT(*) as total, SUM(available_rooms) as available_slots")
            ->groupBy('province')
            ->get();

        $byMunicipality = Property::selectRaw('city, province, COUNT(*) as houses, SUM(available_rooms) as open_beds')
            ->groupBy('city', 'province')
            ->orderByDesc('houses')
            ->get();

        $metrics = [
            'users' => User::count(),
            'tenants' => User::whereIn('role', ['renter', 'tenant'])->count(),
            'owners' => User::where('role', 'owner')->count(),
            'publishedHouses' => Property::published()->count(),
            'totalBedspaces' => Bedspace::count(),
            'occupiedBedspaces' => Bedspace::where('status', 'occupied')->count(),
            'reservedBedspaces' => Bedspace::where('status', 'reserved')->count(),
            'activeContracts' => RentalContract::where('status', 'active')->count(),
        ];

        return view('admin.analytics', compact('byProvince', 'byMunicipality', 'metrics'));
    }

    public function suspendUser(Request $request, $id)
    {
        $actor = auth()->user();
        $target = User::findOrFail($id);

        if ($target->id === $actor->id) {
            return back()->withErrors(['user' => 'You cannot suspend your own account.']);
        }
        if ($target->role === 'super_admin' && !$actor->isSuperAdmin()) {
            abort(403, 'Only a Super Administrator can modify a Super Administrator account.');
        }

        $reason = $request->string('reason', 'Policy compliance review')->trim()->toString();
        $target->update([
            'account_status' => 'suspended',
            'suspended_at' => now(),
            'suspended_reason' => $reason,
        ]);

        AuditLogService::record($actor, 'user.suspended', 'User', $target->id, ['reason' => $reason]);

        return back()->with('success', $target->name . ' account suspended.');
    }

    public function restoreUser($id)
    {
        $actor = auth()->user();
        $target = User::findOrFail($id);
        if ($target->role === 'super_admin' && !$actor->isSuperAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $target->update([
            'account_status' => 'active',
            'suspended_at' => null,
            'suspended_reason' => null,
        ]);

        AuditLogService::record($actor, 'user.restored', 'User', $target->id);

        return back()->with('success', $target->name . ' account restored.');
    }

    public function moderateReview(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', 'in:published,flagged,hidden'],
            'moderation_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $review->update([
            'status' => $data['status'],
            'moderation_notes' => $data['moderation_notes'] ?? null,
            'moderated_by' => auth()->id(),
        ]);

        AuditLogService::record(auth()->user(), 'review.moderated', 'Review', $review->id, ['status' => $data['status']]);

        return back()->with('success', 'Review status updated to ' . $data['status'] . '.');
    }

    public function auditLogs(Request $request)
    {
        if (!auth()->user()->hasPermission('audit.view') && !auth()->user()->isSuperAdmin()) {
            abort(403, 'Audit Logs are restricted to authorized Super Administrators.');
        }

        $actionFilter = $request->string('action')->trim()->toString();
        $logs = AuditLog::with('actor:id,name,email,role')
            ->when($actionFilter !== '', fn ($q) => $q->where('action', 'like', "%{$actionFilter}%"))
            ->orderByDesc('created_at')
            ->paginate(40)
            ->withQueryString();

        return view('admin.audit_logs', compact('logs', 'actionFilter'));
    }

    public function rolesAndAdmins()
    {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('roles.manage')) {
            abort(403, 'Roles & Admin management is restricted to Super Administrators.');
        }

        $roles = Role::with('permissions')->get();
        $permissions = Permission::orderBy('module')->orderBy('name')->get();
        $admins = User::whereIn('role', ['admin', 'super_admin'])->with('rbacRoles')->orderBy('name')->get();

        return view('admin.roles', compact('roles', 'permissions', 'admins'));
    }

    public function updateRolePermissions(Request $request, $roleId)
    {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('roles.manage')) {
            abort(403, 'Only Super Administrators may modify role permissions.');
        }

        $role = Role::findOrFail($roleId);
        if ($role->slug === 'super_admin') {
            return back()->withErrors(['role' => 'Super Administrator retains full immutable permissions.']);
        }

        $permIds = $request->input('permissions', []);
        $role->permissions()->sync($permIds);

        AuditLogService::record(auth()->user(), 'rbac.permissions_updated', 'Role', $role->id, [
            'role_slug' => $role->slug,
            'permission_count' => count($permIds),
        ]);

        return back()->with('success', 'Updated permissions for ' . $role->name . '.');
    }

    public function storeAdmin(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Only Super Administrators may create administrator accounts.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,super_admin'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_verified' => true,
            'account_status' => 'active',
            'email_verified_at' => now(),
        ]);

        $rbacRole = Role::where('slug', $data['role'])->first();
        if ($rbacRole) {
            $user->rbacRoles()->syncWithoutDetaching([$rbacRole->id]);
        }

        AuditLogService::record(auth()->user(), 'admin.created', 'User', $user->id, ['role' => $data['role']]);

        return back()->with('success', 'Administrator ' . $user->name . ' provisioned cleanly.');
    }

    public function decideVerification(Request $request, $verificationId)
    {
        $verification = OwnerVerification::with('user')->findOrFail($verificationId);
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $verification->update([
            'status' => $data['decision'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $data['decision'] === 'rejected' ? ($data['rejection_reason'] ?? 'Document needs correction.') : null,
        ]);

        if ($verification->user) {
            $verification->user->update([
                'is_verified' => $data['decision'] === 'approved',
            ]);

            NotificationService::notify(
                $verification->user->id,
                'verification',
                $data['decision'] === 'approved' ? 'Owner Verification Approved' : 'Owner Verification Update',
                $data['decision'] === 'approved'
                    ? 'Your boarding house owner credentials are verified! Listings approved by admins can now publish.'
                    : 'Your verification needs attention: ' . ($data['rejection_reason'] ?? 'Please upload a clearer government ID.'),
                '/owner/verification'
            );
        }

        AuditLogService::record(auth()->user(), 'owner.verification_' . $data['decision'], 'OwnerVerification', $verification->id);

        return back()->with('success', 'Owner verification marked ' . $data['decision'] . '.');
    }
}
