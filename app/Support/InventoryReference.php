<?php

namespace App\Support;

use Illuminate\Support\Str;

class InventoryReference
{
    public const SECTORS = [
        'AB01' => 'Abengourou', 'AB02' => 'Aboisso', 'AD04' => 'Adzopé', 'AN03' => 'Anguédédou',
        'BE04' => 'Béttié', 'BO05' => 'Bondoukou', 'BO08' => 'Bongouanou', 'BO06' => 'Bonoua',
        'DA07' => 'Dabou', 'DA13' => 'Daloa', 'DA08' => 'Daoukro', 'DI09' => 'Divo',
        'GA09' => 'Gagnoa', 'GB10' => 'Grand Béréby', 'GL11' => 'Grand Lahou', 'GU12' => 'Guiglo',
        'IS13' => 'Issia', 'MA14' => 'Man', 'ME17' => 'Méagui', 'SP15' => 'San Pedro',
        'ST16' => 'Sikensi-Tiassalé', 'SO17' => 'Soubré', 'TA10' => 'Tabou', 'TO12' => 'Toulépleu',
        'YA18' => 'Yamoussoukro', 'ADMIN' => 'ADMIN', 'SS19' => 'Sassandra',
    ];

    public const TYPES = [
        'TFD' => 'Téléphone fixe', 'UC' => 'Unité centrale', 'ORB' => 'Ordinateur de bureau',
        'ORP' => 'Ordinateur portable', 'TEP' => 'Téléphone portable', 'TAP' => 'Tablette portable',
        'ECH' => 'Écran', 'PHO' => 'Photocopieuse', 'SOU' => 'Souris', 'CLA' => 'Clavier',
        'IMP' => 'Imprimante', 'SERV' => 'Serveur',
    ];

    public const CONDITIONS = ['Très bon', 'Bon', 'Moyen', 'Mauvais', 'Hors service', 'Bon et mauvais', 'Inexistant'];

    public static function normalize(?string $value): string
    {
        return trim(preg_replace('/[^A-Z0-9]+/', ' ', strtoupper(Str::ascii($value ?? ''))));
    }
}
