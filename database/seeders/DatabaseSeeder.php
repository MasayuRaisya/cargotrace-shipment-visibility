<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Demo (Admin, Operator, Customer)
        $admin = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'admin@cargotrace.test',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $operator = User::create([
            'name' => 'Budi Santoso (Operator)',
            'email' => 'operator@cargotrace.test',
            'role' => 'operator',
            'password' => Hash::make('password'),
        ]);

        $customer1 = User::create([
            'name' => 'Global Industries',
            'email' => 'customer@cargotrace.test',
            'role' => 'customer',
            'password' => Hash::make('password'),
        ]);

        $customer2 = User::create([
            'name' => 'Tech Solutions',
            'email' => 'tech@cargotrace.test',
            'role' => 'customer',
            'password' => Hash::make('password'),
        ]);

        // 2. Buat Data Carriers (Sesuai gambar dashboard)
        $fedship = Carrier::create(['name' => 'FedShip', 'code' => 'FDS', 'contact_email' => 'ops@fedship.test']);
        $cargopro = Carrier::create(['name' => 'CargoPro', 'code' => 'CGP', 'contact_email' => 'support@cargopro.test']);
        $logpartners = Carrier::create(['name' => 'Logistics Partners', 'code' => 'LGP', 'contact_email' => 'info@logpartners.test']);

        // 3. Buat Data Locations (Dengan Koordinat Peta)
        $jkt = Location::create(['name' => 'Jakarta Port (Tanjung Priok)', 'code' => 'IDJKT', 'country' => 'Indonesia', 'latitude' => -6.1025, 'longitude' => 106.8833]);
        $sin = Location::create(['name' => 'Singapore Hub', 'code' => 'SGSIN', 'country' => 'Singapore', 'latitude' => 1.2644, 'longitude' => 103.8222]);
        $rtm = Location::create(['name' => 'Rotterdam Port', 'code' => 'NLRTM', 'country' => 'Netherlands', 'latitude' => 51.9496, 'longitude' => 4.1453]);
        $lax = Location::create(['name' => 'Los Angeles Port', 'code' => 'USLAX', 'country' => 'USA', 'latitude' => 33.7405, 'longitude' => -118.2719]);

        // 4. Buat Contoh Shipment 1 (DELAYED)
        $ship1 = Shipment::create([
            'shipment_number' => 'SHP-2026-00101',
            'customer_id' => $customer1->id,
            'carrier_id' => $fedship->id,
            'origin_id' => $jkt->id,
            'destination_id' => $rtm->id,
            'cargo_type' => 'Electronic Components',
            'weight_kg' => 1250.50,
            'volume_cbm' => 14.2,
            'expected_departure' => now()->subDays(5),
            'expected_arrival' => now()->addDays(2),
            'estimated_arrival' => now()->addDays(3)->addHours(6),
            'status' => 'IN_TRANSIT',
            'is_delayed' => true,
            'delay_hours' => 30,
            'delay_severity' => 'HIGH',
            'delay_reason' => 'Customs inspection delay at transit port',
        ]);

        TrackingEvent::create([
            'shipment_id' => $ship1->id,
            'created_by' => $operator->id,
            'status' => 'CREATED',
            'location_name' => 'Jakarta Port',
            'latitude' => -6.1025,
            'longitude' => 106.8833,
            'description' => 'Shipment order created and registered.',
            'event_time' => now()->subDays(5),
        ]);

        TrackingEvent::create([
            'shipment_id' => $ship1->id,
            'created_by' => $operator->id,
            'status' => 'IN_TRANSIT',
            'location_name' => 'Singapore Hub',
            'latitude' => 1.2644,
            'longitude' => 103.8222,
            'description' => 'Container arrived at Singapore transshipment hub.',
            'event_time' => now()->subDays(2),
        ]);

        ShipmentException::create([
            'shipment_id' => $ship1->id,
            'reported_by' => $operator->id,
            'type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'status' => 'OPEN',
            'description' => 'Additional export manifest verification required.',
            'detected_at' => now()->subDay(),
        ]);

        // 5. Buat Contoh Shipment 2 (IN_TRANSIT - On Time)
        $ship2 = Shipment::create([
            'shipment_number' => 'SHP-2026-00102',
            'customer_id' => $customer2->id,
            'carrier_id' => $cargopro->id,
            'origin_id' => $sin->id,
            'destination_id' => $lax->id,
            'cargo_type' => 'Industrial Machinery',
            'weight_kg' => 4500.00,
            'volume_cbm' => 28.0,
            'expected_departure' => now()->subDays(3),
            'expected_arrival' => now()->addDays(7),
            'estimated_arrival' => now()->addDays(7),
            'status' => 'IN_TRANSIT',
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
        ]);

        // 6. Buat Contoh Shipment 3 (DELIVERED)
        Shipment::create([
            'shipment_number' => 'SHP-2026-00103',
            'customer_id' => $customer1->id,
            'carrier_id' => $logpartners->id,
            'origin_id' => $jkt->id,
            'destination_id' => $sin->id,
            'cargo_type' => 'Textile Goods',
            'weight_kg' => 800.00,
            'volume_cbm' => 8.5,
            'expected_departure' => now()->subDays(10),
            'expected_arrival' => now()->subDays(7),
            'estimated_arrival' => now()->subDays(7),
            'status' => 'DELIVERED',
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
        ]);
    }
}