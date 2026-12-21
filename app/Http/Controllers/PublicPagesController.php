<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Review;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use App\Support\Mindoro;
use Illuminate\Http\Request;

class PublicPagesController extends Controller
{
    public function browse(Request $request)
    {
        $province = $request->string('province')->trim()->toString();
        $city = $request->string('city')->trim()->toString();
        $barangay = $request->string('barangay')->trim()->toString();
        $search = $request->string('q')->trim()->toString();
        $roomType = $request->string('property_type')->trim()->toString();
        $gender = $request->string('gender_policy')->trim()->toString();
        $minPrice = $request->filled('min_price') ? (float) $request->input('min_price') : null;
        $maxPrice = $request->filled('max_price') ? (float) $request->input('max_price') : null;
        $moveIn = $request->string('move_in')->trim()->toString();
        $curfew = $request->string('curfew')->trim()->toString();
        $sort = $request->string('sort', 'recommended')->toString();

        $query = Property::published()
            ->with(['owner:id,name,is_verified'])
            ->withCount('feedbacks')
            ->withAvg('feedbacks', 'rating');

        if ($province !== '' && $province !== 'All Mindoro') {
            $query->where('province', $province);
        }
        if ($city !== '') {
            $query->where('city', $city);
        }
        if ($barangay !== '') {
            $query->where('barangay', 'like', '%' . $barangay . '%');
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('address', 'like', '%' . $search . '%')
                    ->orWhere('city', 'like', '%' . $search . '%')
                    ->orWhere('barangay', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        if ($roomType !== '') {
            $query->where('property_type', $roomType);
        }
        if ($gender !== '') {
            $query->where('gender_policy', $gender);
        }
        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }
        if ($request->boolean('wifi')) {
            $query->where('has_wifi', true);
        }
        if ($request->boolean('electricity_included')) {
            $query->where('electricity_included', true);
        }
        if ($request->boolean('water_included')) {
            $query->where('water_included', true);
        }
        if ($request->boolean('aircon')) {
            $query->where('has_ac', true);
        }
        if ($request->boolean('furnished')) {
            $query->where('furnished', true);
        }
        if ($request->boolean('available_only')) {
            $query->whereIn('status', ['available', 'partial'])->where('available_rooms', '>', 0);
        }
        if ($curfew === 'flexible') {
            $query->where(function ($q) {
                $q->where('curfew_time', 'like', '%Flexible%')
                    ->orWhere('curfew_time', 'like', '%No Curfew%')
                    ->orWhereNull('curfew_time');
            });
        } elseif ($curfew === 'with_curfew') {
            $query->whereNotNull('curfew_time')->where('curfew_time', 'not like', '%Flexible%');
        }
        if ($moveIn !== '') {
            $query->where('status', '!=', 'maintenance');
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'recent' => $query->latest(),
            default => $query->orderByDesc('is_featured')->orderByDesc('available_rooms')->latest(),
        };

        $properties = $query->paginate(12)->withQueryString();
        $municipalities = Mindoro::municipalities($province ?: null);
        $provinces = Mindoro::provinceNames();
        $favoriteIds = auth()->check() ? auth()->user()->favoriteIds() : [];

        return view('public.browse', compact(
            'properties',
            'municipalities',
            'provinces',
            'favoriteIds',
            'province',
            'city',
            'barangay',
            'search',
            'roomType',
            'gender',
            'minPrice',
            'maxPrice',
            'moveIn',
            'curfew',
            'sort'
        ));
    }

    public function about()
    {
        $compute = static function (): array {
            $t = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite' ? '1' : 'true';
            $row = \Illuminate\Support\Facades\DB::selectOne("
                SELECT
                    (SELECT COUNT(*) FROM properties WHERE is_verified = {$t} AND (publication_status = 'published' OR publication_status IS NULL)) AS verified_houses,
                    (SELECT COUNT(*) FROM users WHERE role = 'owner' AND is_verified = {$t}) AS verified_owners,
                    (SELECT COUNT(DISTINCT city) FROM properties WHERE is_verified = {$t} AND (publication_status = 'published' OR publication_status IS NULL) AND city IS NOT NULL) AS municipalities_covered,
                    (SELECT COUNT(*) FROM bedspaces) AS total_bedspaces
            ");

            return [
                'verifiedHouses' => (int) ($row->verified_houses ?? 0),
                'verifiedOwners' => (int) ($row->verified_owners ?? 0),
                'municipalitiesCovered' => (int) ($row->municipalities_covered ?? 0),
                'totalBedspaces' => (int) ($row->total_bedspaces ?? 0),
            ];
        };

        $stats = app()->runningUnitTests()
            ? $compute()
            : \Illuminate\Support\Facades\Cache::remember('qs_about_stats_v1', 45, $compute);

        return view('public.about', compact('stats'));
    }

    public function faq()
    {
        return view('public.faq');
    }

    public function contact()
    {
        $supportEmail = SystemSetting::getValue('support_email', 'hello@quickstay.ph');
        $supportPhone = SystemSetting::getValue('support_phone', '+63 43 288 4500');
        $userProperties = Property::published()->orderBy('title')->get(['id', 'title', 'city']);

        return view('public.contact', compact('supportEmail', 'supportPhone', 'userProperties'));
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'category' => ['required', 'in:general,listing_report,complaint,payment_issue,safety,account'],
            'property_id' => ['nullable', 'exists:properties,id'],
            'description' => ['required', 'string', 'max:2000'],
            'contact_email' => ['nullable', 'email', 'max:160'],
        ]);

        $ticketNumber = 'TKT-' . now()->format('Ym') . '-' . str_pad((string) (SupportTicket::max('id') + 1), 4, '0', STR_PAD_LEFT);
        $reporter = auth()->user();

        if ($reporter) {
            $ticket = SupportTicket::create([
                'ticket_number' => $ticketNumber,
                'user_id' => $reporter->id,
                'property_id' => $data['property_id'] ?? null,
                'category' => $data['category'],
                'subject' => $data['subject'],
                'description' => $data['description'],
                'priority' => $data['category'] === 'safety' ? 'high' : 'medium',
                'status' => 'open',
            ]);

            $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
            foreach ($admins as $adm) {
                NotificationService::notify(
                    $adm,
                    'support',
                    'New Support / Report Ticket (' . $ticketNumber . ')',
                    $reporter->name . ' submitted: ' . $data['subject'],
                    '/admin/complaints'
                );
            }

            AuditLogService::record($reporter, 'support.ticket_created', 'SupportTicket', $ticket->id);
        }

        return back()->with('success', 'Message received (' . $ticketNumber . '). Our Mindoro QuickStay support team will respond shortly.');
    }

    public function terms()
    {
        return view('public.terms');
    }

    public function privacy()
    {
        return view('public.privacy');
    }
}
