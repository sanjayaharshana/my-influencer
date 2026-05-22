<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Seeder;

class BanksSeeder extends Seeder
{
    /** @var list<array{name: string, slug: string, logo_path: string, sort_order: int}> */
    private const BANKS = [
        ['name' => 'Bank of Ceylon', 'slug' => 'boc', 'logo_path' => 'images/banks/boc.svg', 'sort_order' => 10],
        ["name" => "People's Bank", 'slug' => 'peoples-bank', 'logo_path' => 'images/banks/peoples-bank.svg', 'sort_order' => 20],
        ['name' => 'Commercial Bank of Ceylon', 'slug' => 'commercial-bank', 'logo_path' => 'images/banks/commercial-bank.svg', 'sort_order' => 30],
        ['name' => 'Hatton National Bank', 'slug' => 'hnb', 'logo_path' => 'images/banks/hnb.svg', 'sort_order' => 40],
        ['name' => 'Seylan Bank', 'slug' => 'seylan', 'logo_path' => 'images/banks/seylan.svg', 'sort_order' => 50],
        ['name' => 'Sampath Bank', 'slug' => 'sampath', 'logo_path' => 'images/banks/sampath.svg', 'sort_order' => 60],
        ['name' => 'DFCC Bank', 'slug' => 'dfcc', 'logo_path' => 'images/banks/dfcc.svg', 'sort_order' => 70],
        ['name' => 'National Savings Bank', 'slug' => 'nsb', 'logo_path' => 'images/banks/nsb.svg', 'sort_order' => 80],
        ['name' => 'NDB Bank', 'slug' => 'ndb', 'logo_path' => 'images/banks/ndb.svg', 'sort_order' => 90],
        ['name' => 'Pan Asia Banking Corporation', 'slug' => 'pan-asia', 'logo_path' => 'images/banks/pan-asia.svg', 'sort_order' => 100],
        ['name' => 'Cargills Bank', 'slug' => 'cargills', 'logo_path' => 'images/banks/cargills.svg', 'sort_order' => 110],
    ];

    public function run(): void
    {
        foreach (self::BANKS as $row) {
            Bank::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'name' => $row['name'],
                    'logo_path' => $row['logo_path'],
                    'sort_order' => $row['sort_order'],
                ]
            );
        }
    }
}
