<?php

namespace Database\Seeders;

use App\Enums\ClientType;
use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /** Clients that approved showing their logo. */
    private const array CLIENTS = [
        'המוזיאון הישראלי במרכז יצחק רבין',
        'ראש הנקרה',
        'החברה לפיתוח קיסריה אדמונד בנימין דה רוטשילד',
        'בית עגנון',
        'מוזיאון נחום גוטמן לאמנות',
        'המרכז להנצחת חיילי אנז"ק בבאר שבע',
        'יד חיים ויצמן',
    ];

    /** Technology partners named on the project pages. */
    private const array PARTNERS = [
        'Nubart',
    ];

    /**
     * Existing clients keep their details, so this can run again safely.
     */
    public function run(): void
    {
        $this->add(self::CLIENTS, ClientType::CLIENT);
        $this->add(self::PARTNERS, ClientType::PARTNER);
    }

    /**
     * @param  array<int, string>  $names
     */
    private function add(array $names, ClientType $type): void
    {
        foreach ($names as $index => $name) {
            Client::firstOrCreate(['name' => $name], ['type' => $type, 'sort_order' => $index + 1]);
        }
    }
}
