<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Message;
use App\Models\OwnerVerification;
use App\Models\Payment;
use App\Models\Property;
use App\Models\PropertyFeedback;
use App\Models\RentalContract;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $t = $isSqlite ? '1' : 'true';
        $f = $isSqlite ? '0' : 'false';

        $kpi = DB::selectOne("
            SELECT
                (SELECT COUNT(*) FROM properties WHERE is_verified = {$t}) AS verified_count,
                (SELECT COUNT(*) FROM properties WHERE is_verified = {$f}) AS pending_count,
                (SELECT COUNT(*) FROM users WHERE role = 'owner') AS owners_count,
                (SELECT COUNT(*) FROM users WHERE role IN ('renter', 'tenant')) AS renters_count,
                (SELECT COUNT(*) FROM users WHERE role = 'owner' AND is_verified = {$f}) AS pending_owners,
                (SELECT AVG(rating) FROM property_feedback) AS avg_rating,
                (SELECT COUNT(*) FROM property_feedback) AS total_feedbacks,
                (SELECT COUNT(*) FROM inquiries) AS total_inquiries,
                (SELECT COUNT(*) FROM rental_contracts WHERE status = 'active') AS active_contracts,
                (SELECT COUNT(*) FROM support_tickets WHERE status IN ('open', 'investigating')) AS open_tickets,
                (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'verified') AS collected_payments
        ");

        $verified = (int) ($kpi->verified_count ?? 0);
        $pending = (int) ($kpi->pending_count ?? 0);
        $owners = (int) ($kpi->owners_count ?? 0);
        $renters = (int) ($kpi->renters_count ?? 0);
        $pendingOwners = (int) ($kpi->pending_owners ?? 0);
        $averageRating = round((float) ($kpi->avg_rating ?? 0), 1);
        $totalFeedbacks = (int) ($kpi->total_feedbacks ?? 0);
        $totalInquiries = (int) ($kpi->total_inquiries ?? 0);
        $activeContracts = (int) ($kpi->active_contracts ?? 0);
        $openTickets = (int) ($kpi->open_tickets ?? 0);
        $collectedPayments = (float) ($kpi->collected_payments ?? 0);

        $query = Property::with(['owner:id,name,is_verified'])
            ->withCount('feedbacks')
            ->withAvg('feedbacks', 'rating');

        if ($search = trim((string) $request->input('search', ''))) {
            $op = $isSqlite ? 'like' : 'ilike';
            $query->where(function ($q) use ($search, $op) {
                $q->where('title', $op, "%{$search}%")
                  ->orWhere('address', $op, "%{$search}%")
                  ->orWhere('city', $op, "%{$search}%");
            });
        }

        if ($verification = $request->input('verification')) {
            if ($verification === 'verified') {
                $query->where('is_verified', true);
            } elseif ($verification === 'pending') {
                $query->where('is_verified', false);
            }
        }

        $properties = $query->orderBy('is_verified')->latest()->get();

        return view('admin.dashboard', compact(
            'verified',
            'pending',
            'owners',
            'renters',
            'pendingOwners',
            'properties',
            'averageRating',
            'totalFeedbacks',
            'totalInquiries',
            'activeContracts',
            'openTickets',
            'collectedPayments'
        ));
    }

    public function properties(Request $request)
    {
        return $this->dashboard($request);
    }

    public function approve($id)
    {
        $property = Property::findOrFail($id);
        $property->update([
            'is_verified' => true,
            'publication_status' => 'published',
            'rejection_reason' => null,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        NotificationService::notify(
            $property->owner_id,
            'verification',
            'Boarding House Approved & Published',
            "Your listing \"{$property->title}\" is now live on QuickStay Mindoro search.",
            '/owner/dashboard'
        );

        AuditLogService::record(auth()->user(), 'listing.approved', 'Property', $property->id, [
            'title' => $property->title,
        ]);

        return redirect()->back()->with('success', "Property \"{$property->title}\" has been verified and published.");
    }

    public function reject(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        $reason = $request->string('rejection_reason', 'Requires documentation or listing corrections.')->trim()->toString();
        $property->update([
            'is_verified' => false,
            'is_featured' => false,
            'publication_status' => 'rejected',
            'rejection_reason' => $reason,
        ]);

        NotificationService::notify(
            $property->owner_id,
            'verification',
            'Listing Needs Revision',
            "\"{$property->title}\" was returned: {$reason}",
            "/owner/properties/{$property->id}/edit"
        );

        AuditLogService::record(auth()->user(), 'listing.rejected', 'Property', $property->id, [
            'reason' => $reason,
        ]);

        return redirect()->back()->with('success', "Verification revoked for \"{$property->title}\".");
    }

    public function toggleFeatured($id)
    {
        $property = Property::findOrFail($id);
        if (!$property->is_verified) {
            return redirect()->back()->withErrors(['property' => 'Verify the listing before featuring it on the landing showcase.']);
        }
        $property->is_featured = !$property->is_featured;
        $property->save();

        $msg = $property->is_featured
            ? "\"{$property->title}\" is now featured on the landing showcase."
            : "Removed featured highlight from \"{$property->title}\".";

        return redirect()->back()->with('success', $msg);
    }

    public function destroyProperty($id)
    {
        $property = Property::findOrFail($id);
        $title = $property->title;
        $property->delete();

        return redirect()->back()->with('success', "Property \"{$title}\" removed.");
    }

    public function users(Request $request)
    {
        $query = User::withCount('properties');

        if ($role = $request->input('role')) {
            if ($role === 'pending_owners') {
                $query->where('role', 'owner')->where('is_verified', false);
            } elseif (in_array($role, ['admin', 'owner', 'renter'], true)) {
                $query->where('role', $role);
            }
        }

        if ($search = trim((string) $request->input('search', ''))) {
            $op = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $op) {
                $q->where('name', $op, "%{$search}%")
                  ->orWhere('email', $op, "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(12)->withQueryString();
        $roleCounts = [
            'all' => User::count(),
            'pending_owners' => User::where('role', 'owner')->where('is_verified', false)->count(),
            'owner' => User::where('role', 'owner')->count(),
            'renter' => User::where('role', 'renter')->count(),
            'admin' => User::where('role', 'admin')->count(),
        ];

        return view('admin.users', compact('users', 'roleCounts'));
    }

    public function viewUserIdDocument($id)
    {
        $user = User::findOrFail($id);
        $validId = $user->valid_id;
        abort_unless(!empty($validId), 404);

        if (str_starts_with($validId, 'http://') || str_starts_with($validId, 'https://')) {
            return redirect()->away($validId);
        }

        if (str_starts_with($validId, 'data:')) {
            if (preg_match('/^data:([^;]+);base64,(.+)$/s', $validId, $matches)) {
                $mime = $matches[1] ?: 'application/octet-stream';
                $binary = base64_decode($matches[2], true);
                abort_if($binary === false, 404);
                return response($binary, 200, [
                    'Content-Type' => $mime,
                    'Content-Disposition' => 'inline; filename="host-id-' . $user->id . '"',
                ]);
            }
            abort(404);
        }

        $relPath = ltrim(str_starts_with($validId, '/storage/') ? substr($validId, strlen('/storage/')) : $validId, '/');
        abort_unless(Storage::disk('public')->exists($relPath), 404);

        return Storage::disk('public')->response($relPath);
    }

    public function verifyUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return redirect()->back()->withErrors(['user' => 'You cannot unverify your own active administrator account.']);
        }
        $user->is_verified = !$user->is_verified;
        $user->save();

        if ($user->role === 'owner') {
            OwnerVerification::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'business_name' => $user->name . ' Boarding Residence',
                    'business_address' => $user->address ?: 'Mindoro, Philippines',
                    'status' => $user->is_verified ? 'approved' : 'pending',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                ]
            );
            NotificationService::notify(
                $user->id,
                'verification',
                $user->is_verified ? 'Owner Identity Verified' : 'Owner Verification Returned to Pending',
                $user->is_verified ? 'Your owner account is now verified on QuickStay.' : 'Your verification status requires follow-up.',
                '/owner/verification'
            );
        }

        AuditLogService::record(auth()->user(), $user->is_verified ? 'user.verified' : 'user.unverified', 'User', $user->id);

        $state = $user->is_verified ? 'verified' : 'set to pending';
        return redirect()->back()->with('success', "Account for {$user->name} is now {$state}.");
    }

    public function feedbacks()
    {
        $feedbacks = PropertyFeedback::with(['user', 'property'])->latest()->paginate(12);
        $avgRating = round((float) (PropertyFeedback::avg('rating') ?? 0), 1);
        $totalFeedbacks = PropertyFeedback::count();
        $tenantReviews = \App\Models\Review::with(['user:id,name,email', 'property:id,title,city'])
            ->latest()
            ->take(25)
            ->get();

        return view('admin.feedbacks', compact('feedbacks', 'avgRating', 'totalFeedbacks', 'tenantReviews'));
    }

    public function destroyFeedback($id)
    {
        $feedback = PropertyFeedback::findOrFail($id);
        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback entry deleted.');
    }

    public function info()
    {
        $totalUsers = User::count();
        $totalProperties = Property::count();
        $verifiedProperties = Property::where('is_verified', true)->count();
        $totalInquiries = Inquiry::count();
        $totalMessages = Message::count();
        $averageRating = round((float) (PropertyFeedback::avg('rating') ?? 0), 2);
        $users = User::latest()->paginate(10);

        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $dbVersion = 'Unknown';
        try {
            if ($driver === 'pgsql') {
                $row = $connection->selectOne('SELECT version() AS v');
                $dbVersion = $row->v ?? 'PostgreSQL';
            } else {
                $dbVersion = strtoupper($driver);
            }
        } catch (\Throwable $e) {
            $dbVersion = strtoupper($driver);
        }

        $isPgSqlConnected = $driver === 'pgsql';
        $isSupabase = $isPgSqlConnected && (
            str_contains((string) config('database.connections.pgsql.url', ''), 'supabase')
            || str_contains((string) config('database.connections.pgsql.host', ''), 'supabase')
        );

        $hasSupabaseStorage = (string) config('services.supabase.url') !== ''
            && (string) config('services.supabase.service_role_key') !== '';
        $mailDriver = (string) config('mail.default', 'log');
        $hasRealMailer = !in_array($mailDriver, ['log', 'array'], true);
        $fallbackKey = 'base64:' . base64_encode(hash('sha256', 'quickstay-vercel-app-key', true));
        $hasCustomAppKey = (string) config('app.key') !== '' && (string) config('app.key') !== $fallbackKey;

        return view('admin.info', compact(
            'totalUsers',
            'totalProperties',
            'verifiedProperties',
            'totalInquiries',
            'totalMessages',
            'averageRating',
            'users',
            'driver',
            'dbVersion',
            'isSupabase',
            'isPgSqlConnected',
            'hasSupabaseStorage',
            'mailDriver',
            'hasRealMailer',
            'hasCustomAppKey'
        ));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function settings()
    {
        $user = auth()->user();
        $platformSettings = SystemSetting::all()->pluck('value', 'key');
        return view('admin.settings', compact('user', 'platformSettings'));
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        if ($request->filled('settings_section') && $request->input('settings_section') === 'platform') {
            $platform = $request->validate([
                'support_email' => ['nullable', 'email', 'max:160'],
                'support_phone' => ['nullable', 'string', 'max:40'],
                'reservation_hold_hours' => ['nullable', 'integer', 'min:6', 'max:168'],
                'default_due_day' => ['nullable', 'integer', 'min:1', 'max:28'],
                'late_fee_percent' => ['nullable', 'numeric', 'min:0', 'max:30'],
            ]);

            foreach ($platform as $k => $v) {
                if ($v !== null) {
                    SystemSetting::setValue($k, (string) $v, 'platform', $user->id);
                }
            }

            AuditLogService::record($user, 'settings.platform_updated', 'SystemSetting', null, $platform);

            return redirect()->route('admin.settings')->with('success', 'Platform configuration saved cleanly.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (array_key_exists('phone', $validated)) {
            $user->phone = $validated['phone'];
            $user->contact_number = $validated['phone'];
        }
        if (array_key_exists('address', $validated)) {
            $user->address = $validated['address'];
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        AuditLogService::record($user, 'admin.profile_settings_updated', 'User', $user->id);

        return redirect()->route('admin.settings')->with('success', 'Admin settings updated successfully!');
    }
}
