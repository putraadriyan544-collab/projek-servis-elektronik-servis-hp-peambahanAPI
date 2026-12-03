<?php

namespace Database\Seeders;

use App\Enums\JabatanTeknisi;
use App\Enums\JenisMutasiStok;
use App\Models\Merk;
use App\Models\MutasiStok;
use App\Models\Platform;
use App\Models\Sparepart;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoTokoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'teknisi', 'pelanggan'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // 1. 1 Akun Owner (Admin)
        $owner = User::firstOrCreate(
            ['email' => 'owner@hidayahservice.test'],
            [
                'name' => 'Owner HidayahService',
                'whatsapp' => '081200000001',
                'password' => Hash::make('password'),
                'must_change_password' => false,
            ],
        );
        if (! $owner->hasRole('admin')) {
            $owner->assignRole('admin');
        }

        // 2. 3 Akun Teknisi
        $teknisis = [
            [
                'email' => 'teknisi1@hidayahservice.test',
                'name' => 'Andi Pratama (Master)',
                'whatsapp' => '081200000101',
                'jabatan' => JabatanTeknisi::Master,
            ],
            [
                'email' => 'teknisi2@hidayahservice.test',
                'name' => 'Budi Santoso (Senior)',
                'whatsapp' => '081200000102',
                'jabatan' => JabatanTeknisi::Senior,
            ],
            [
                'email' => 'teknisi3@hidayahservice.test',
                'name' => 'Candra Wijaya (Junior)',
                'whatsapp' => '081200000103',
                'jabatan' => JabatanTeknisi::Junior,
            ],
        ];

        foreach ($teknisis as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'whatsapp' => $data['whatsapp'],
                    'jabatan' => $data['jabatan'],
                    'sisa_potongan' => 0,
                    'password' => Hash::make('password'),
                    'must_change_password' => false,
                ],
            );
            if (! $user->hasRole('teknisi')) {
                $user->assignRole('teknisi');
            }
        }

        // 3. 5 Akun Pelanggan
        $pelanggans = [
            ['email' => 'pelanggan1@hidayahservice.test', 'name' => 'Rina Wijaya', 'whatsapp' => '081300000201'],
            ['email' => 'pelanggan2@hidayahservice.test', 'name' => 'Dedi Kurniawan', 'whatsapp' => '081300000202'],
            ['email' => 'pelanggan3@hidayahservice.test', 'name' => 'Siti Aminah', 'whatsapp' => '081300000203'],
            ['email' => 'pelanggan4@hidayahservice.test', 'name' => 'Fajar Nugroho', 'whatsapp' => '081300000204'],
            ['email' => 'pelanggan5@hidayahservice.test', 'name' => 'Lestari Putri', 'whatsapp' => '081300000205'],
        ];

        foreach ($pelanggans as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'whatsapp' => $data['whatsapp'],
                    'password' => Hash::make('password'),
                    'must_change_password' => false,
                ],
            );
            if (! $user->hasRole('pelanggan')) {
                $user->assignRole('pelanggan');
            }
        }

        // 4. Platform, Merk HP & Tipe HP
        $android = Platform::firstOrCreate(['nama' => 'Android']);
        $ios = Platform::firstOrCreate(['nama' => 'iOS']);

        $katalog = [
            'Samsung' => [
                'platform' => $android,
                'tipes' => ['Galaxy S20', 'Galaxy S21', 'Galaxy A54 5G', 'Galaxy Note 20'],
            ],
            'Xiaomi' => [
                'platform' => $android,
                'tipes' => ['Redmi Note 12', 'Redmi Note 13 Pro', 'POCO X5 Pro'],
            ],
            'OPPO' => [
                'platform' => $android,
                'tipes' => ['Reno 8', 'OPPO A78'],
            ],
            'vivo' => [
                'platform' => $android,
                'tipes' => ['vivo V27', 'vivo Y36'],
            ],
            'realme' => [
                'platform' => $android,
                'tipes' => ['realme 11 Pro', 'realme C55'],
            ],
            'Apple' => [
                'platform' => $ios,
                'tipes' => ['iPhone 11', 'iPhone 12', 'iPhone 13', 'iPhone 14 Pro', 'iPhone 15'],
            ],
        ];

        /** @var array<string, TipeHp> $tipeMap */
        $tipeMap = [];

        foreach ($katalog as $namaMerk => $detail) {
            $merk = Merk::firstOrCreate(
                ['platform_id' => $detail['platform']->id, 'nama' => $namaMerk],
                ['is_active' => true],
            );

            foreach ($detail['tipes'] as $namaTipe) {
                $tipe = TipeHp::firstOrCreate([
                    'merk_id' => $merk->id,
                    'nama' => $namaTipe,
                ]);
                $tipeMap["{$namaMerk} {$namaTipe}"] = $tipe;
            }
        }

        // 5. Sparepart & Tautan Tipe HP
        $spareparts = [
            [
                'nama' => 'LCD AMOLED Samsung S Series',
                'harga_beli' => 950000,
                'harga_jual' => 1350000,
                'stok' => 4,
                'stok_minimum' => 2,
                'tipes' => ['Samsung Galaxy S20', 'Samsung Galaxy S21'],
            ],
            [
                'nama' => 'LCD AMOLED Galaxy A54 5G',
                'harga_beli' => 550000,
                'harga_jual' => 850000,
                'stok' => 2,
                'stok_minimum' => 2,
                'tipes' => ['Samsung Galaxy A54 5G'],
            ],
            [
                'nama' => 'Baterai Samsung Galaxy S20 / S21',
                'harga_beli' => 180000,
                'harga_jual' => 320000,
                'stok' => 8,
                'stok_minimum' => 2,
                'tipes' => ['Samsung Galaxy S20', 'Samsung Galaxy S21', 'Samsung Galaxy Note 20'],
            ],
            [
                'nama' => 'IC Charging Samsung Type-C',
                'harga_beli' => 75000,
                'harga_jual' => 200000,
                'stok' => 1,
                'stok_minimum' => 2,
                'tipes' => ['Samsung Galaxy S20', 'Samsung Galaxy A54 5G', 'Samsung Galaxy Note 20'],
            ],
            [
                'nama' => 'LCD OLED Xiaomi Redmi Note',
                'harga_beli' => 320000,
                'harga_jual' => 550000,
                'stok' => 6,
                'stok_minimum' => 2,
                'tipes' => ['Xiaomi Redmi Note 12', 'Xiaomi Redmi Note 13 Pro'],
            ],
            [
                'nama' => 'Baterai Xiaomi BN50 / POCO',
                'harga_beli' => 130000,
                'harga_jual' => 250000,
                'stok' => 10,
                'stok_minimum' => 3,
                'tipes' => ['Xiaomi Redmi Note 12', 'Xiaomi Redmi Note 13 Pro', 'Xiaomi POCO X5 Pro'],
            ],
            [
                'nama' => 'Flexible Charger OPPO / vivo',
                'harga_beli' => 55000,
                'harga_jual' => 150000,
                'stok' => 12,
                'stok_minimum' => 3,
                'tipes' => ['OPPO Reno 8', 'OPPO OPPO A78', 'vivo vivo V27', 'vivo vivo Y36'],
            ],
            [
                'nama' => 'Baterai realme Series',
                'harga_beli' => 140000,
                'harga_jual' => 260000,
                'stok' => 7,
                'stok_minimum' => 2,
                'tipes' => ['realme realme 11 Pro', 'realme realme C55'],
            ],
            [
                'nama' => 'LCD OLED iPhone 12 / 13',
                'harga_beli' => 750000,
                'harga_jual' => 1200000,
                'stok' => 5,
                'stok_minimum' => 2,
                'tipes' => ['Apple iPhone 12', 'Apple iPhone 13'],
            ],
            [
                'nama' => 'Baterai iPhone Original Quality',
                'harga_beli' => 220000,
                'harga_jual' => 450000,
                'stok' => 9,
                'stok_minimum' => 2,
                'tipes' => ['Apple iPhone 11', 'Apple iPhone 12', 'Apple iPhone 13', 'Apple iPhone 14 Pro', 'Apple iPhone 15'],
            ],
        ];

        foreach ($spareparts as $item) {
            $sparepart = Sparepart::firstOrCreate(
                ['nama' => $item['nama']],
                [
                    'harga_beli' => $item['harga_beli'],
                    'harga_jual' => $item['harga_jual'],
                    'stok' => $item['stok'],
                    'stok_minimum' => $item['stok_minimum'],
                ],
            );

            $tipeIds = collect($item['tipes'])
                ->map(fn (string $key): ?int => $tipeMap[$key]->id ?? null)
                ->filter()
                ->values()
                ->all();

            $sparepart->tipeHps()->syncWithoutDetaching($tipeIds);

            if ($sparepart->wasRecentlyCreated && $item['stok'] > 0) {
                MutasiStok::create([
                    'sparepart_id' => $sparepart->id,
                    'servis_id' => null,
                    'jenis' => JenisMutasiStok::Masuk,
                    'jumlah' => $item['stok'],
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $item['stok'],
                    'user_id' => $owner->id,
                    'catatan' => 'Stok awal demo seeder',
                    'created_at' => now(),
                ]);
            }
        }
    }
}
