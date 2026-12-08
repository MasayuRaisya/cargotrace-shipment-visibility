<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class ShipmentService
{
    /**
     * Urutan status pengiriman yang valid (tidak boleh mundur atau lompat sembarangan)
     */
    protected array $statusFlow = [
        'CREATED'    => ['BOOKED'],
        'BOOKED'     => ['PICKED_UP'],
        'PICKED_UP'  => ['IN_TRANSIT'],
        'IN_TRANSIT' => ['DELIVERED'],
        'DELIVERED'  => [],
    ];

    /**
     * Membuat pengiriman baru beserta event awal
     */
    public function createShipment(array $data, int $userId): Shipment
    {
        return DB::transaction(function () use ($data, $userId) {
            $data['shipment_number'] = 'SHP-' . date('Y') . '-' . str_pad(rand(10000, 99999), 5, '0', STR_PAD_LEFT);
            $data['status'] = 'CREATED';
            $data['estimated_arrival'] = $data['expected_arrival'];

            $shipment = Shipment::create($data);

            TrackingEvent::create([
                'shipment_id'   => $shipment->id,
                'created_by'    => $userId,
                'status'        => 'CREATED',
                'location_name' => $shipment->origin->name,
                'latitude'      => $shipment->origin->latitude,
                'longitude'     => $shipment->origin->longitude,
                'description'   => 'Shipment order registered in system.',
                'event_time'    => now(),
            ]);

            $this->logAudit($userId, 'CREATE_SHIPMENT', 'Shipment', $shipment->id, [
                'shipment_number' => $shipment->shipment_number,
            ]);

            return $shipment;
        });
    }

    /**
     * Menambahkan riwayat tracking baru & menghitung status keterlambatan otomatis
     */
    public function addTrackingUpdate(Shipment $shipment, array $data, int $userId): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $userId) {
            $newStatus = $data['status'];

            // Validasi transisi status (boleh tetap di status yang sama jika hanya update lokasi, atau maju 1 tahap)
            if ($newStatus !== $shipment->status) {
                $allowedNext = $this->statusFlow[$shipment->status] ?? [];
                if (!in_array($newStatus, $allowedNext)) {
                    throw new Exception("Perubahan status tidak valid dari {$shipment->status} ke {$newStatus}.");
                }
            }

            $event = TrackingEvent::create([
                'shipment_id'   => $shipment->id,
                'created_by'    => $userId,
                'status'        => $newStatus,
                'location_name' => $data['location_name'],
                'latitude'      => $data['latitude'] ?? null,
                'longitude'     => $data['longitude'] ?? null,
                'description'   => $data['description'],
                'event_time'    => $data['event_time'] ?? now(),
            ]);

            $shipment->status = $newStatus;

            // Update estimasi tiba (ETA) jika diisi operator
            if (!empty($data['estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['estimated_arrival']);
            }

            // Hitung keterlambatan (Delay Detection)
            $this->recalculateDelay($shipment, $data['delay_reason'] ?? null);

            $shipment->save();

            // Kirim notifikasi ke Customer
            Notification::create([
                'user_id'     => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title'       => "Update Pengiriman {$shipment->shipment_number}",
                'message'     => "Status terbaru: {$newStatus} di {$data['location_name']}.",
            ]);

            $this->logAudit($userId, 'ADD_TRACKING_EVENT', 'Shipment', $shipment->id, [
                'status'   => $newStatus,
                'location' => $data['location_name'],
            ]);

            return $event;
        });
    }

    /**
     * Kalkulasi otomatis jam keterlambatan dan level keparahan (LOW, MEDIUM, HIGH)
     */
    public function recalculateDelay(Shipment $shipment, ?string $reason = null): void
    {
        $eta = $shipment->estimated_arrival ?? $shipment->expected_arrival;
        $expected = $shipment->expected_arrival;

        if ($eta && $expected && $eta->greaterThan($expected)) {
            $delayHours = (int) $expected->diffInHours($eta);
            $shipment->is_delayed = true;
            $shipment->delay_hours = $delayHours;

            if ($delayHours >= 24) {
                $shipment->delay_severity = 'HIGH';
            } elseif ($delayHours >= 6) {
                $shipment->delay_severity = 'MEDIUM';
            } else {
                $shipment->delay_severity = 'LOW';
            }

            if ($reason) {
                $shipment->delay_reason = $reason;
            }
        } else {
            $shipment->is_delayed = false;
            $shipment->delay_hours = 0;
            $shipment->delay_severity = 'NONE';
            $shipment->delay_reason = null;
        }
    }

    protected function logAudit(?int $userId, string $action, string $entityType, int $entityId, array $details = []): void
    {
        AuditLog::create([
            'user_id'     => $userId,
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'details'     => $details,
        ]);
    }
}