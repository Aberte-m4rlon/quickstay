<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Message;
use App\Models\Property;
use App\Models\PropertyFeedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $verified = Property::where('is_verified', true)->count();
        $pending = Property::where('is_verified', false)->count();
        $owners = User::where('role', 'owner')->count();
        $renters = User::where('role', 'renter')->count();
        $pendingOwners = User::where('role', 'owner')->where('is_verified', false)->count();
        $averageRating = round((float) (PropertyFeedback::avg('rating') ?? 0), 1);
        $totalFeedbacks = PropertyFeedback::count();
        $totalInquiries = Inquiry::count();

        $query = Property::with(['owner', 'feedbacks']);

        if ($search = trim((string) $request->input('search', ''))) {
            $op = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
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
            'totalInquiries'
        ));
    }

    public function properties(Request $request)
    {
        return $this->dashboard($request);
    }

    public function approve($id)
    {
        $property = Property::findOrFail($id);
        $property->is_verified = true;
        $property->save();

        return redirect()->back()->with('success', "Property \"{$property->title}\" has been verified and published.");
    }

    public function reject($id)
    {
        $property = Property::findOrFail($id);
        $property->is_verified = false;
        $property->save();

        return redirect()->back()->with('success', "Verification revoked for \"{$property->title}\".");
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
            if (in_array($role, ['admin', 'owner', 'renter'], true)) {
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
            'admin' => User::where('role', 'admin')->count(),
            'owner' => User::where('role', 'owner')->count(),
            'renter' => User::where('role', 'renter')->count(),
        ];

        return view('admin.users', compact('users', 'roleCounts'));
    }

    public function verifyUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return redirect()->back()->withErrors(['user' => 'You cannot unverify your own active administrator account.']);
        }
        $user->is_verified = !$user->is_verified;
        $user->save();

        $state = $user->is_verified ? 'verified' : 'set to pending';
        return redirect()->back()->with('success', "Account for {$user->name} is now {$state}.");
    }

    public function feedbacks()
    {
        $feedbacks = PropertyFeedback::with(['user', 'property'])->latest()->paginate(12);
        $avgRating = round((float) (PropertyFeedback::avg('rating') ?? 0), 1);
        $totalFeedbacks = PropertyFeedback::count();

        return view('admin.feedbacks', compact('feedbacks', 'avgRating', 'totalFeedbacks'));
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

        $isSupabase = str_contains((string) config('database.connections.pgsql.url', ''), 'supabase')
            || str_contains((string) config('database.connections.pgsql.host', ''), 'supabase')
            || (bool) config('services.supabase.url');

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
            'isSupabase'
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
        return view('admin.settings', compact('user'));
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();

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

        return redirect()->route('admin.settings')->with('success', 'Admin settings updated successfully!');
    }
}
