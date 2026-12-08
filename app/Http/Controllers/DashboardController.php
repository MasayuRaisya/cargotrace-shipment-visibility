<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Customer hanya melihat miliknya sendiri; Admin & Operator melihat semua
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'trackingEvents']);
        if ($user->role === 'customer') {
            $query->where('customer_id', $user->id);
        }

        $shipments = $query->latest()->get();

        // Statistik KPI Cards
        $totalShipments = $shipments->count();
        $inTransitCount = $shipments->whereIn('status', ['BOOKED', 'PICKED_UP', 'IN_TRANSIT'])->count();
        $delayedCount   = $shipments->where('is_delayed', true)->count();
        $deliveredCount = $shipments->where('status', 'DELIVERED')->count();

        // Data untuk grafik performa Carrier (Chart.js)
        $carriers = Carrier::withCount('shipments')->get();

        // Data Exception aktif
        $openExceptions = ShipmentException::with('shipment')
            ->whereIn('status', ['OPEN', 'INVESTIGATING'])
            ->when($user->role === 'customer', function ($q) use ($user) {
                $q->whereHas('shipment', fn($sq) => $sq->where('customer_id', $user->id));
            })
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'shipments',
            'totalShipments',
            'inTransitCount',
            'delayedCount',
            'deliveredCount',
            'carriers',
            'openExceptions'
        ));
    }
}