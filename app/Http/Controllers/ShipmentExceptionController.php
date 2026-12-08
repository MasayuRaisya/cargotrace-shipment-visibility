<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentExceptionController extends Controller
{
    public function store(Request $request, Shipment $shipment)
    {
        if (Auth::user()->role === 'customer') {
            abort(403);
        }

        $validated = $request->validate([
            'type'        => 'required|string|max:100',
            'severity'    => 'required|in:LOW,MEDIUM,HIGH',
            'description' => 'required|string',
        ]);

        $exception = ShipmentException::create([
            'shipment_id' => $shipment->id,
            'reported_by' => Auth::id(),
            'type'        => $validated['type'],
            'severity'    => $validated['severity'],
            'description' => $validated['description'],
            'status'      => 'OPEN',
            'detected_at' => now(),
        ]);

        Notification::create([
            'user_id'     => $shipment->customer_id,
            'shipment_id' => $shipment->id,
            'title'       => "Kendala Pengiriman {$shipment->shipment_number}",
            'message'     => "Terjadi kendala ({$validated['type']} - {$validated['severity']}): {$validated['description']}",
        ]);

        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'REPORT_EXCEPTION',
            'entity_type' => 'ShipmentException',
            'entity_id'   => $exception->id,
            'details'     => ['shipment_number' => $shipment->shipment_number, 'type' => $validated['type']],
        ]);

        return back()->with('success', 'Laporan kendala (Exception) berhasil ditambahkan.');
    }

    public function resolve(ShipmentException $exception)
    {
        if (Auth::user()->role === 'customer') {
            abort(403);
        }

        $exception->update([
            'status'      => 'RESOLVED',
            'resolved_at' => now(),
        ]);

        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'RESOLVE_EXCEPTION',
            'entity_type' => 'ShipmentException',
            'entity_id'   => $exception->id,
            'details'     => ['shipment_id' => $exception->shipment_id],
        ]);

        return back()->with('success', 'Kendala (Exception) telah ditandai selesai (RESOLVED).');
    }
}