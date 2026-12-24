<?php

namespace Database\Seeders;

use App\Enums\ClientType;
use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /** Sites named on the project pages. */
    private const array CLIENTS = [
        'מרכז המבקרים של בנק ישראל',
        'המוזיאון הישראלי במרכז יצחק רבין',
        'גן לאומי מצדה',
        'ראש הנקרה',
        'מרכז המבקרים נמל קיסריה',
        'בית ויצמן',
        'בית עגנון',
        'מוזיאון נחום גוטמן לאמנות',
        'מוזיאון לאמנות יהודית ע"ש וולפסון',
        'מוזיאון אסירי המחתרות בעכו',
        'המרכז להנצחת חיילי אנז"ק בבאר שבע',
        'קריית המוזיאונים פתח תקווה',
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
