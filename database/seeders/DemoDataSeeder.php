<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Building;
use App\Models\Location;
use App\Models\MaintenanceLog;
use App\Models\MaintenanceRequest;
use App\Models\MaintenanceSchedule;
use App\Models\Role;
use App\Models\SparePart;
use App\Models\SparePartTransaction;
use App\Models\SparePartUsage;
use App\Models\Technician;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use LogicException;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Demo data can only be seeded in local or testing environments.');
        }

        $roles = Role::query()->get()->keyBy('slug');
        $this->demoUser($roles['admin'], 'FIXORA Administrator', 'admin@fixora.test');
        $manager = $this->demoUser($roles['facility-manager'], 'Facility Manager', 'manager@fixora.test');
        $technicianUser = $this->demoUser($roles['technician'], 'Budi Santoso', 'technician@fixora.test');
        $employee = $this->demoUser($roles['employee'], 'Rina Putri', 'employee@fixora.test');
        $sitiUser = $this->demoUser($roles['technician'], 'Siti Rahma', 'technician.siti@fixora.test');
        $andiUser = $this->demoUser($roles['technician'], 'Andi Wijaya', 'technician.andi@fixora.test');
        $employees = [
            $employee,
            $this->demoUser($roles['employee'], 'Dewi Anggraini', 'employee.dewi@fixora.test'),
            $this->demoUser($roles['employee'], 'Rizky Pratama', 'employee.rizky@fixora.test'),
            $this->demoUser($roles['employee'], 'Nadia Putri', 'employee.nadia@fixora.test'),
        ];

        $technicians = [];
        foreach ([
            [$technicianUser, 'DEMO-TECH-001', 'HVAC dan kelistrikan'],
            [$sitiUser, 'DEMO-TECH-002', 'Kelistrikan dan perangkat IT'],
            [$andiUser, 'DEMO-TECH-003', 'Plumbing dan keselamatan gedung'],
        ] as [$user, $code, $expertise]) {
            $technician = Technician::withTrashed()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_code' => $code,
                    'name' => $user->name,
                    'expertise' => $expertise,
                    'specialization' => $expertise,
                    'employment_status' => 'active',
                    'notes' => 'Akun teknisi demonstrasi FIXORA.',
                ]
            );
            if ($technician->trashed()) {
                $technician->restore();
            }
            $technicians[$code] = $technician;
        }
        $technician = $technicians['DEMO-TECH-001'];

        $headquarters = Building::withTrashed()->updateOrCreate(
            ['building_code' => 'DEMO-BLD-001'],
            [
                'name' => 'Kantor Pusat',
                'address' => 'Jl. Merdeka No. 10, Jakarta',
                'status' => 'active',
                'description' => 'Gedung kantor utama untuk data demonstrasi.',
            ]
        );
        if ($headquarters->trashed()) {
            $headquarters->restore();
        }

        $warehouse = Building::withTrashed()->updateOrCreate(
            ['building_code' => 'DEMO-BLD-002'],
            [
                'name' => 'Gedung Operasional',
                'address' => 'Jl. Industri No. 25, Jakarta',
                'status' => 'active',
                'description' => 'Gedung operasional dan gudang.',
            ]
        );
        if ($warehouse->trashed()) {
            $warehouse->restore();
        }

        $locations = [];
        foreach ([
            [$headquarters, 'HQ-L1-101', 'Ruang Server', '1'],
            [$headquarters, 'HQ-L1-102', 'Ruang Rapat Utama', '1'],
            [$headquarters, 'HQ-L2-201', 'Ruang Administrasi', '2'],
            [$headquarters, 'HQ-L1-103', 'Lobby Utama', '1'],
            [$headquarters, 'HQ-L2-202', 'Ruang Panel Listrik', '2'],
            [$warehouse, 'OP-L1-101', 'Area Gudang', '1'],
            [$warehouse, 'OP-L1-102', 'Area Utilitas', '1'],
        ] as [$building, $code, $name, $floor]) {
            $location = Location::withTrashed()->updateOrCreate(
                ['building_id' => $building->id, 'location_code' => $code],
                [
                    'name' => $name,
                    'floor' => $floor,
                    'description' => 'Lokasi demonstrasi FIXORA.',
                ]
            );
            if ($location->trashed()) {
                $location->restore();
            }
            $locations[$code] = $location;
        }

        $categories = [];
        foreach ([
            'HVAC' => 'Pendingin udara dan ventilasi.',
            'Electrical' => 'Peralatan dan instalasi listrik.',
            'IT Equipment' => 'Perangkat teknologi informasi.',
            'Plumbing' => 'Peralatan dan instalasi air.',
            'Fire Safety' => 'Peralatan keselamatan dan proteksi kebakaran.',
        ] as $name => $description) {
            $category = AssetCategory::withTrashed()->firstOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
            if ($category->trashed()) {
                $category->restore();
            }
            $categories[$name] = $category;
        }

        $assets = [];
        foreach ([
            [
                'DEMO-AST-001', 'AC Ruang Server', 'HVAC', 'HQ-L1-101',
                'Daikin', 'FTKM25', 'DEMO-SN-AC-001', 'good', 'active',
            ],
            [
                'DEMO-AST-002', 'UPS Server Rack', 'Electrical', 'HQ-L1-101',
                'APC', 'Smart-UPS 1500', 'DEMO-SN-UPS-002', 'good', 'active',
            ],
            [
                'DEMO-AST-003', 'Proyektor Ruang Rapat', 'IT Equipment', 'HQ-L1-102',
                'Epson', 'EB-X06', 'DEMO-SN-PRJ-003', 'fair', 'active',
            ],
            [
                'DEMO-AST-004', 'Pompa Air Gedung', 'Plumbing', 'OP-L1-101',
                'Grundfos', 'CM 3-4', 'DEMO-SN-PMP-004', 'good', 'active',
            ],
            [
                'DEMO-AST-005', 'AC Ruang Administrasi', 'HVAC', 'HQ-L2-201',
                'Panasonic', 'CS-PN9', 'DEMO-SN-AC-005', 'poor', 'maintenance',
            ],
            [
                'DEMO-AST-006', 'CCTV Lobby Utama', 'IT Equipment', 'HQ-L1-103',
                'Hikvision', 'DS-2CD', 'DEMO-SN-CCTV-006', 'good', 'active',
            ],
            [
                'DEMO-AST-007', 'Panel Listrik Lantai 2', 'Electrical', 'HQ-L2-202',
                'Schneider', 'PrismaSeT', 'DEMO-SN-PANEL-007', 'fair', 'active',
            ],
            [
                'DEMO-AST-008', 'Exhaust Fan Area Utilitas', 'HVAC', 'OP-L1-102',
                'KDK', '25TGQ', 'DEMO-SN-FAN-008', 'good', 'active',
            ],
            [
                'DEMO-AST-009', 'APAR Lobby Utama', 'Fire Safety', 'HQ-L1-103',
                'Servvo', 'SF-6KG', 'DEMO-SN-APAR-009', 'good', 'active',
            ],
            [
                'DEMO-AST-010', 'Lampu Darurat Gudang', 'Electrical', 'OP-L1-101',
                'Philips', 'EM120', 'DEMO-SN-LAMP-010', 'fair', 'active',
            ],
        ] as [$code, $name, $category, $location, $brand, $model, $serial, $condition, $status]) {
            $asset = Asset::withTrashed()->updateOrCreate(
                ['asset_code' => $code],
                [
                    'name' => $name,
                    'asset_category_id' => $categories[$category]->id,
                    'location_id' => $locations[$location]->id,
                    'brand' => $brand,
                    'model' => $model,
                    'serial_number' => $serial,
                    'purchase_date' => now()->subYears(2)->toDateString(),
                    'purchase_price' => 12500000,
                    'warranty_expires_at' => now()->addMonths(6)->toDateString(),
                    'condition' => $condition,
                    'status' => $status,
                    'description' => 'Aset contoh untuk demonstrasi modul FIXORA.',
                ]
            );
            if ($asset->trashed()) {
                $asset->restore();
            }
            $assets[$code] = $asset;
        }

        $parts = [];
        foreach ([
            ['DEMO-SP-001', 'Filter AC', 'HVAC', 'pcs', 18, 5, 85000, 'Rak A-01'],
            ['DEMO-SP-002', 'Kapasitor AC 35uF', 'HVAC', 'pcs', 12, 4, 125000, 'Rak A-02'],
            ['DEMO-SP-003', 'Lampu LED 12W', 'Electrical', 'pcs', 40, 10, 35000, 'Rak B-01'],
            ['DEMO-SP-004', 'Kabel NYM 2 x 1.5mm', 'Electrical', 'meter', 100, 25, 12000, 'Rak B-02'],
            ['DEMO-SP-005', 'Seal Pompa Air', 'Plumbing', 'pcs', 8, 3, 65000, 'Rak C-01'],
            ['DEMO-SP-006', 'Kamera CCTV Indoor', 'IT Equipment', 'pcs', 6, 2, 450000, 'Rak D-01'],
            ['DEMO-SP-007', 'MCB 1 Phase 16A', 'Electrical', 'pcs', 15, 5, 55000, 'Rak B-03'],
            ['DEMO-SP-008', 'Belt Exhaust Fan', 'HVAC', 'pcs', 9, 3, 95000, 'Rak A-03'],
            ['DEMO-SP-009', 'Isi Ulang APAR 6kg', 'Fire Safety', 'pcs', 4, 2, 275000, 'Rak E-01'],
            ['DEMO-SP-010', 'Lampu Emergency LED', 'Electrical', 'pcs', 11, 4, 180000, 'Rak B-04'],
        ] as [$code, $name, $category, $unit, $stock, $minimum, $cost, $storage]) {
            $part = SparePart::withTrashed()->updateOrCreate(
                ['part_code' => $code],
                [
                    'name' => $name,
                    'category' => $category,
                    'unit' => $unit,
                    'stock_quantity' => $stock,
                    'minimum_stock' => $minimum,
                    'unit_cost' => $cost,
                    'storage_location' => $storage,
                    'description' => 'Stok contoh untuk demonstrasi FIXORA.',
                    'is_active' => true,
                ]
            );
            if ($part->trashed()) {
                $part->restore();
            }
            $parts[$code] = $part;
        }

        $requestData = [
            [
                'request_code' => 'DEMO-REQ-001',
                'asset_id' => $assets['DEMO-AST-001']->id,
                'location_id' => $locations['HQ-L1-101']->id,
                'reported_by' => $employee->id,
                'reviewed_by' => $manager->id,
                'title' => 'AC ruang server mengeluarkan suara',
                'description' => 'Unit pendingin mengeluarkan suara berisik dan perlu diperiksa.',
                'priority' => 'high',
                'status' => 'approved',
                'reviewed_at' => now()->subDays(2),
                'created_days_ago' => 2,
            ],
            [
                'request_code' => 'DEMO-REQ-002',
                'asset_id' => $assets['DEMO-AST-003']->id,
                'location_id' => $locations['HQ-L1-102']->id,
                'reported_by' => $employee->id,
                'reviewed_by' => null,
                'title' => 'Proyektor tidak menampilkan gambar',
                'description' => 'Proyektor menyala tetapi layar tetap kosong saat digunakan.',
                'priority' => 'medium',
                'status' => 'pending',
                'reviewed_at' => null,
                'created_days_ago' => 0,
            ],
            [
                'request_code' => 'DEMO-REQ-003',
                'asset_id' => $assets['DEMO-AST-004']->id,
                'location_id' => $locations['OP-L1-101']->id,
                'reported_by' => $employee->id,
                'reviewed_by' => $manager->id,
                'title' => 'Pompa air bergetar saat beroperasi',
                'description' => 'Pompa bergetar lebih kuat dari biasanya dan perlu inspeksi.',
                'priority' => 'urgent',
                'status' => 'completed',
                'reviewed_at' => now()->subDays(5),
                'created_days_ago' => 5,
            ],
            [
                'request_code' => 'DEMO-REQ-004',
                'asset_id' => $assets['DEMO-AST-002']->id,
                'location_id' => $locations['HQ-L1-101']->id,
                'reported_by' => $employees[1]->id,
                'reviewed_by' => $manager->id,
                'title' => 'UPS mengeluarkan bunyi peringatan',
                'description' => 'UPS berbunyi berulang meski beban listrik normal.',
                'priority' => 'high',
                'status' => 'approved',
                'reviewed_at' => now()->subDay(),
                'created_days_ago' => 3,
            ],
            [
                'request_code' => 'DEMO-REQ-005',
                'asset_id' => $assets['DEMO-AST-006']->id,
                'location_id' => $locations['HQ-L1-103']->id,
                'reported_by' => $employees[2]->id,
                'reviewed_by' => $manager->id,
                'title' => 'Tampilan kamera CCTV terputus',
                'description' => 'Gambar kamera Lobby Utama beberapa kali terputus.',
                'priority' => 'medium',
                'status' => 'in_progress',
                'reviewed_at' => now()->subDays(3),
                'created_days_ago' => 4,
            ],
            [
                'request_code' => 'DEMO-REQ-006',
                'asset_id' => $assets['DEMO-AST-007']->id,
                'location_id' => $locations['HQ-L2-202']->id,
                'reported_by' => $employees[3]->id,
                'reviewed_by' => $manager->id,
                'title' => 'Pemeriksaan panel listrik berkala',
                'description' => 'Pemeriksaan suhu dan sambungan panel listrik lantai 2.',
                'priority' => 'medium',
                'status' => 'completed',
                'reviewed_at' => now()->subDays(9),
                'created_days_ago' => 10,
            ],
            [
                'request_code' => 'DEMO-REQ-007',
                'asset_id' => $assets['DEMO-AST-008']->id,
                'location_id' => $locations['OP-L1-102']->id,
                'reported_by' => $employees[0]->id,
                'reviewed_by' => null,
                'title' => 'Exhaust fan berputar lambat',
                'description' => 'Sirkulasi udara di area utilitas menurun.',
                'priority' => 'low',
                'status' => 'pending',
                'reviewed_at' => null,
                'created_days_ago' => 12,
            ],
            [
                'request_code' => 'DEMO-REQ-008',
                'asset_id' => $assets['DEMO-AST-009']->id,
                'location_id' => $locations['HQ-L1-103']->id,
                'reported_by' => $employees[1]->id,
                'reviewed_by' => $manager->id,
                'title' => 'Pemeriksaan masa berlaku APAR',
                'description' => 'Mohon periksa tekanan dan masa berlaku APAR Lobby.',
                'priority' => 'urgent',
                'status' => 'approved',
                'reviewed_at' => now()->subDays(15),
                'created_days_ago' => 16,
            ],
            [
                'request_code' => 'DEMO-REQ-009',
                'asset_id' => $assets['DEMO-AST-005']->id,
                'location_id' => $locations['HQ-L2-201']->id,
                'reported_by' => $employees[2]->id,
                'reviewed_by' => $manager->id,
                'title' => 'AC ruang administrasi kurang dingin',
                'description' => 'Suhu ruangan tetap panas setelah AC dinyalakan.',
                'priority' => 'high',
                'status' => 'completed',
                'reviewed_at' => now()->subDays(19),
                'created_days_ago' => 20,
            ],
            [
                'request_code' => 'DEMO-REQ-010',
                'asset_id' => $assets['DEMO-AST-003']->id,
                'location_id' => $locations['HQ-L1-102']->id,
                'reported_by' => $employees[3]->id,
                'reviewed_by' => $manager->id,
                'title' => 'Permintaan pemindahan proyektor',
                'description' => 'Permintaan ditolak karena proyektor merupakan aset tetap ruang rapat.',
                'priority' => 'low',
                'status' => 'rejected',
                'reviewed_at' => now()->subDays(23),
                'rejection_reason' => 'Aset tidak dapat dipindahkan tanpa persetujuan pengelola.',
                'created_days_ago' => 24,
            ],
            [
                'request_code' => 'DEMO-REQ-011',
                'asset_id' => $assets['DEMO-AST-004']->id,
                'location_id' => $locations['OP-L1-101']->id,
                'reported_by' => $employees[0]->id,
                'reviewed_by' => null,
                'title' => 'Pengecekan debit pompa air',
                'description' => 'Debit air di area gudang perlu diperiksa.',
                'priority' => 'medium',
                'status' => 'pending',
                'reviewed_at' => null,
                'created_days_ago' => 27,
            ],
            [
                'request_code' => 'DEMO-REQ-012',
                'asset_id' => $assets['DEMO-AST-006']->id,
                'location_id' => $locations['HQ-L1-103']->id,
                'reported_by' => $employees[1]->id,
                'reviewed_by' => $manager->id,
                'title' => 'Pembersihan lensa kamera CCTV',
                'description' => 'Gambar kamera tampak buram dan perlu dibersihkan.',
                'priority' => 'low',
                'status' => 'approved',
                'reviewed_at' => now()->subDays(28),
                'created_days_ago' => 29,
            ],
        ];

        $requests = [];
        foreach ($requestData as $data) {
            $createdDaysAgo = $data['created_days_ago'];
            unset($data['created_days_ago']);
            $request = MaintenanceRequest::withTrashed()->updateOrCreate(
                ['request_code' => $data['request_code']],
                $data
            );
            if ($request->trashed()) {
                $request->restore();
            }
            $request->forceFill([
                'created_at' => now()->subDays($createdDaysAgo)->setTime(9, 0),
            ])->save();
            $requests[$data['request_code']] = $request;
        }

        $assignedOrder = WorkOrder::withTrashed()->updateOrCreate(
            ['work_order_code' => 'DEMO-WO-001'],
            [
                'maintenance_request_id' => $requests['DEMO-REQ-001']->id,
                'technician_id' => $technician->id,
                'created_by' => $manager->id,
                'title' => $requests['DEMO-REQ-001']->title,
                'description' => 'Periksa unit, bersihkan filter, dan cek dudukan kipas.',
                'status' => 'assigned',
                'scheduled_start_at' => now()->addDay(),
                'estimated_cost' => 350000,
            ]
        );
        if ($assignedOrder->trashed()) {
            $assignedOrder->restore();
        }

        $completedOrder = WorkOrder::withTrashed()->updateOrCreate(
            ['work_order_code' => 'DEMO-WO-002'],
            [
                'maintenance_request_id' => $requests['DEMO-REQ-003']->id,
                'technician_id' => $technician->id,
                'created_by' => $manager->id,
                'title' => $requests['DEMO-REQ-003']->title,
                'description' => 'Inspeksi pompa, kencangkan dudukan, dan ganti seal.',
                'status' => 'completed',
                'scheduled_start_at' => now()->subDays(5),
                'started_at' => now()->subDays(5),
                'completed_at' => now()->subDays(4),
                'estimated_cost' => 400000,
                'actual_cost' => 315000,
                'completion_notes' => 'Dudukan dikencangkan dan seal pompa diganti.',
            ]
        );
        if ($completedOrder->trashed()) {
            $completedOrder->restore();
        }

        foreach ([
            [
                'code' => 'DEMO-WO-003',
                'request' => 'DEMO-REQ-004',
                'technician' => 'DEMO-TECH-001',
                'status' => 'assigned',
                'description' => 'Periksa baterai, koneksi, dan alarm UPS.',
                'days_ago' => 1,
                'estimated_cost' => 250000,
            ],
            [
                'code' => 'DEMO-WO-004',
                'request' => 'DEMO-REQ-005',
                'technician' => 'DEMO-TECH-002',
                'status' => 'in_progress',
                'description' => 'Periksa koneksi kamera dan jaringan CCTV.',
                'days_ago' => 3,
                'estimated_cost' => 180000,
            ],
            [
                'code' => 'DEMO-WO-005',
                'request' => 'DEMO-REQ-006',
                'technician' => 'DEMO-TECH-003',
                'status' => 'completed',
                'description' => 'Ukur suhu dan periksa kekencangan sambungan panel.',
                'days_ago' => 10,
                'estimated_cost' => 300000,
                'actual_cost' => 275000,
            ],
            [
                'code' => 'DEMO-WO-006',
                'request' => 'DEMO-REQ-008',
                'technician' => 'DEMO-TECH-003',
                'status' => 'assigned',
                'description' => 'Periksa tekanan dan kondisi isi APAR.',
                'days_ago' => 15,
                'estimated_cost' => 150000,
            ],
            [
                'code' => 'DEMO-WO-007',
                'request' => 'DEMO-REQ-009',
                'technician' => 'DEMO-TECH-002',
                'status' => 'completed',
                'description' => 'Bersihkan filter dan periksa refrigeran AC.',
                'days_ago' => 20,
                'estimated_cost' => 350000,
                'actual_cost' => 320000,
            ],
            [
                'code' => 'DEMO-WO-008',
                'request' => 'DEMO-REQ-012',
                'technician' => 'DEMO-TECH-001',
                'status' => 'assigned',
                'description' => 'Bersihkan lensa dan uji hasil rekaman CCTV.',
                'days_ago' => 28,
                'estimated_cost' => 100000,
            ],
        ] as $data) {
            $request = $requests[$data['request']];
            $scheduledAt = $data['status'] === 'assigned'
                ? now()->addDays(2)
                : now()->subDays($data['days_ago']);
            $workOrder = WorkOrder::withTrashed()->updateOrCreate(
                ['work_order_code' => $data['code']],
                [
                    'maintenance_request_id' => $request->id,
                    'technician_id' => $technicians[$data['technician']]->id,
                    'created_by' => $manager->id,
                    'title' => $request->title,
                    'description' => $data['description'],
                    'status' => $data['status'],
                    'scheduled_start_at' => $scheduledAt,
                    'started_at' => in_array($data['status'], ['in_progress', 'completed'], true)
                        ? now()->subDays($data['days_ago'])
                        : null,
                    'completed_at' => $data['status'] === 'completed'
                        ? now()->subDays(max(0, $data['days_ago'] - 1))
                        : null,
                    'estimated_cost' => $data['estimated_cost'],
                    'actual_cost' => $data['actual_cost'] ?? null,
                    'completion_notes' => $data['status'] === 'completed'
                        ? 'Pemeriksaan demonstrasi selesai dan hasil tercatat.'
                        : null,
                ]
            );
            if ($workOrder->trashed()) {
                $workOrder->restore();
            }
        }

        MaintenanceSchedule::withTrashed()->updateOrCreate(
            ['asset_id' => $assets['DEMO-AST-001']->id, 'title' => 'Pembersihan filter AC server'],
            [
                'created_by' => $manager->id,
                'assigned_technician_id' => $technician->id,
                'description' => 'Pembersihan filter dan pemeriksaan suhu ruangan server.',
                'frequency' => 'monthly',
                'start_date' => now()->subMonth()->toDateString(),
                'next_due_date' => now()->addDays(7)->toDateString(),
                'status' => 'active',
                'reminder_days' => 3,
            ]
        )->restore();

        MaintenanceSchedule::withTrashed()->updateOrCreate(
            ['asset_id' => $assets['DEMO-AST-004']->id, 'title' => 'Pemeriksaan pompa air'],
            [
                'created_by' => $manager->id,
                'assigned_technician_id' => $technician->id,
                'description' => 'Pemeriksaan kebocoran dan getaran pompa.',
                'frequency' => 'quarterly',
                'start_date' => now()->subMonths(2)->toDateString(),
                'next_due_date' => now()->addDays(30)->toDateString(),
                'status' => 'active',
                'reminder_days' => 7,
            ]
        )->restore();

        foreach ([
            [$assets['DEMO-AST-006'], 'Pemeriksaan CCTV lobby', 'monthly', 10],
            [$assets['DEMO-AST-007'], 'Inspeksi panel listrik', 'quarterly', 18],
            [$assets['DEMO-AST-008'], 'Pemeriksaan exhaust fan', 'monthly', 25],
        ] as [$asset, $title, $frequency, $daysUntilDue]) {
            MaintenanceSchedule::withTrashed()->updateOrCreate(
                ['asset_id' => $asset->id, 'title' => $title],
                [
                    'created_by' => $manager->id,
                    'assigned_technician_id' => $technician->id,
                    'description' => 'Jadwal pemeliharaan preventif demonstrasi.',
                    'frequency' => $frequency,
                    'start_date' => now()->subMonth()->toDateString(),
                    'next_due_date' => now()->addDays($daysUntilDue)->toDateString(),
                    'status' => 'active',
                    'reminder_days' => 3,
                ]
            )->restore();
        }

        SparePartUsage::updateOrCreate(
            [
                'work_order_id' => $completedOrder->id,
                'spare_part_id' => $parts['DEMO-SP-005']->id,
            ],
            [
                'quantity' => 1,
                'unit_cost' => $parts['DEMO-SP-005']->unit_cost,
                'notes' => 'Penggantian seal pada pekerjaan demonstrasi.',
            ]
        );

        MaintenanceLog::firstOrCreate(
            [
                'work_order_id' => $completedOrder->id,
                'log_type' => 'status_change',
                'description' => 'Pekerjaan pompa air demonstrasi telah diselesaikan.',
            ],
            [
                'user_id' => $technicianUser->id,
                'old_status' => 'in_progress',
                'new_status' => 'completed',
                'logged_at' => now()->subDays(4),
            ]
        );

        SparePartTransaction::firstOrCreate(
            [
                'spare_part_id' => $parts['DEMO-SP-005']->id,
                'work_order_id' => $completedOrder->id,
                'transaction_type' => 'usage',
                'reference' => 'DEMO-WO-002-SEAL',
            ],
            [
                'user_id' => $technicianUser->id,
                'quantity' => 1,
                'unit_cost' => $parts['DEMO-SP-005']->unit_cost,
                'notes' => 'Pemakaian suku cadang untuk work order demonstrasi.',
                'occurred_at' => now()->subDays(4),
            ]
        );
    }

    private function demoUser(Role $role, string $name, string $email): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            [
                'role_id' => $role->id,
                'name' => $name,
                'password' => Hash::make('FixoraDemo2026!'),
                'email_verified_at' => now(),
            ]
        );
    }
}
