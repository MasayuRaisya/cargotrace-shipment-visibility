<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class ShipmentController extends Controller
{
    public function __construct(protected ShipmentService $shipmentService)
    {
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination']);

        if ($user->role === 'customer') {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->where('shipment_number', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->paginate(10);

        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        if (Auth::user()->role === 'customer') {
            abort(403, 'Akses ditolak. Hanya Admin atau Operator yang dapat membuat pengiriman.');
        }

        $customers = User::where('role', 'customer')->get();
        $carriers  = Carrier::where('is_active', true)->get();
        $locations = Location::all();

        return view('shipments.create', compact('customers', 'carriers', 'locations'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role === 'customer') {
            abort(403);
        }

        $validated = $request->validate([
            'customer_id'        => 'required|exists:users,id',
            'carrier_id'         => 'required|exists:carriers,id',
            'origin_id'          => 'required|exists:locations,id|different:destination_id',
            'destination_id'     => 'required|exists:locations,id',
            'cargo_type'         => 'required|string|max:255',
            'weight_kg'          => 'required|numeric|min:0.1',
            'volume_cbm'         => 'nullable|numeric|min:0',
            'expected_departure' => 'required|date',
            'expected_arrival'   => 'required|date|after:expected_departure',
        ]);

        $shipment = $this->shipmentService->createShipment($validated, Auth::id());

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Pengiriman {$shipment->shipment_number} berhasil dibuat!");
    }

    public function show(Shipment $shipment)
    {
        $user = Auth::user();
        if ($user->role === 'customer' && $shipment->customer_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke pengiriman ini.');
        }

        $shipment->load(['customer', 'carrier', 'origin', 'destination', 'trackingEvents.creator', 'exceptions']);

        return view('shipments.show', compact('shipment'));
    }

    public function storeTracking(Request $request, Shipment $shipment)
    {
        if (Auth::user()->role === 'customer') {
            abort(403);
        }

        $validated = $request->validate([
            'status'            => 'required|in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
            'location_name'     => 'required|string|max:255',
            'latitude'          => 'nullable|numeric|between:-90,90',
            'longitude'         => 'nullable|numeric|between:-180,180',
            'description'       => 'required|string',
            'estimated_arrival' => 'nullable|date',
            'delay_reason'      => 'nullable|string',
        ]);

        try {
            $this->shipmentService->addTrackingUpdate($shipment, $validated, Auth::id());
            return back()->with('success', 'Riwayat tracking berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}