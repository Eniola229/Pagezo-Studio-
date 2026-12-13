<?php

/*
| ISO country code => currency code. Used only to pick a starting display currency.
| Whether a currency is actually offered is decided by the supported_currencies table.
*/
$eur = ['AT', 'BE', 'CY', 'DE', 'EE', 'ES', 'FI', 'FR', 'GR', 'HR', 'IE', 'IT', 'LT', 'LU', 'LV', 'MT', 'NL', 'PT', 'SI', 'SK'];

return [
    'currency_by_country' => array_merge(
        array_fill_keys($eur, 'EUR'),
        [
            'NG' => 'NGN', 'GH' => 'GHS', 'KE' => 'KES', 'ZA' => 'ZAR', 'TZ' => 'TZS', 'UG' => 'UGX', 'RW' => 'RWF',
            'EG' => 'EGP', 'MA' => 'MAD', 'ET' => 'ETB', 'SN' => 'XOF', 'CI' => 'XOF', 'CM' => 'XAF',
            'US' => 'USD', 'CA' => 'CAD', 'MX' => 'MXN', 'BR' => 'BRL', 'AR' => 'ARS', 'CL' => 'CLP', 'CO' => 'COP', 'PE' => 'PEN',
            'GB' => 'GBP', 'CH' => 'CHF', 'SE' => 'SEK', 'NO' => 'NOK', 'DK' => 'DKK', 'PL' => 'PLN', 'CZ' => 'CZK', 'HU' => 'HUF', 'RO' => 'RON', 'TR' => 'TRY', 'UA' => 'UAH',
            'IN' => 'INR', 'PK' => 'PKR', 'BD' => 'BDT', 'LK' => 'LKR', 'NP' => 'NPR',
            'AE' => 'AED', 'SA' => 'SAR', 'QA' => 'QAR', 'KW' => 'KWD', 'IL' => 'ILS',
            'CN' => 'CNY', 'JP' => 'JPY', 'KR' => 'KRW', 'SG' => 'SGD', 'MY' => 'MYR', 'TH' => 'THB', 'ID' => 'IDR', 'PH' => 'PHP', 'VN' => 'VND', 'HK' => 'HKD', 'TW' => 'TWD',
            'AU' => 'AUD', 'NZ' => 'NZD',
        ]
    ),

    /* code => [name, symbol, minor-unit decimals] */
    'currencies' => [
        'USD' => ['US Dollar', '$', 2], 'NGN' => ['Nigerian Naira', '₦', 2], 'EUR' => ['Euro', '€', 2], 'GBP' => ['British Pound', '£', 2],
        'GHS' => ['Ghanaian Cedi', 'GH₵', 2], 'KES' => ['Kenyan Shilling', 'KSh', 2], 'ZAR' => ['South African Rand', 'R', 2],
        'TZS' => ['Tanzanian Shilling', 'TSh', 2], 'UGX' => ['Ugandan Shilling', 'USh', 0], 'RWF' => ['Rwandan Franc', 'RF', 0],
        'EGP' => ['Egyptian Pound', 'E£', 2], 'MAD' => ['Moroccan Dirham', 'MAD', 2], 'ETB' => ['Ethiopian Birr', 'Br', 2],
        'XOF' => ['West African CFA Franc', 'CFA', 0], 'XAF' => ['Central African CFA Franc', 'FCFA', 0],
        'CAD' => ['Canadian Dollar', 'CA$', 2], 'MXN' => ['Mexican Peso', 'MX$', 2], 'BRL' => ['Brazilian Real', 'R$', 2],
        'ARS' => ['Argentine Peso', 'AR$', 2], 'CLP' => ['Chilean Peso', 'CLP', 0], 'COP' => ['Colombian Peso', 'COP', 2], 'PEN' => ['Peruvian Sol', 'S/', 2],
        'CHF' => ['Swiss Franc', 'CHF', 2], 'SEK' => ['Swedish Krona', 'kr', 2], 'NOK' => ['Norwegian Krone', 'kr', 2], 'DKK' => ['Danish Krone', 'kr', 2],
        'PLN' => ['Polish Zloty', 'zł', 2], 'CZK' => ['Czech Koruna', 'Kč', 2], 'HUF' => ['Hungarian Forint', 'Ft', 2], 'RON' => ['Romanian Leu', 'lei', 2],
        'TRY' => ['Turkish Lira', '₺', 2], 'UAH' => ['Ukrainian Hryvnia', '₴', 2],
        'INR' => ['Indian Rupee', '₹', 2], 'PKR' => ['Pakistani Rupee', 'Rs', 2], 'BDT' => ['Bangladeshi Taka', '৳', 2], 'LKR' => ['Sri Lankan Rupee', 'Rs', 2], 'NPR' => ['Nepalese Rupee', 'Rs', 2],
        'AED' => ['UAE Dirham', 'AED', 2], 'SAR' => ['Saudi Riyal', 'SAR', 2], 'QAR' => ['Qatari Riyal', 'QAR', 2], 'KWD' => ['Kuwaiti Dinar', 'KD', 3], 'ILS' => ['Israeli Shekel', '₪', 2],
        'CNY' => ['Chinese Yuan', 'CN¥', 2], 'JPY' => ['Japanese Yen', '¥', 0], 'KRW' => ['South Korean Won', '₩', 0], 'SGD' => ['Singapore Dollar', 'S$', 2],
        'MYR' => ['Malaysian Ringgit', 'RM', 2], 'THB' => ['Thai Baht', '฿', 2], 'IDR' => ['Indonesian Rupiah', 'Rp', 2], 'PHP' => ['Philippine Peso', '₱', 2],
        'VND' => ['Vietnamese Dong', '₫', 0], 'HKD' => ['Hong Kong Dollar', 'HK$', 2], 'TWD' => ['Taiwan Dollar', 'NT$', 2],
        'AUD' => ['Australian Dollar', 'A$', 2], 'NZD' => ['New Zealand Dollar', 'NZ$', 2],
    ],

    /* Friendly rounding step (major units) so converted prices look clean. 0 = keep exact cents. */
    'rounding_step' => [
        'NGN' => 100, 'GHS' => 1, 'KES' => 10, 'UGX' => 500, 'TZS' => 500, 'RWF' => 100, 'XOF' => 100, 'XAF' => 100,
        'JPY' => 10, 'KRW' => 100, 'VND' => 1000, 'IDR' => 1000, 'CLP' => 10, 'COP' => 100, 'INR' => 1, 'PKR' => 10, 'BDT' => 5, 'LKR' => 10, 'NPR' => 5,
        'EGP' => 1, 'ETB' => 5, 'ZAR' => 1, 'MXN' => 1, 'ARS' => 100, 'PHP' => 1, 'THB' => 1, 'HUF' => 10, 'CZK' => 1,
    ],

    /* Languages offered at install; admin edits them in Admin > Languages. code => [name, native, dir] */
    'languages' => [
        'en' => ['English', 'English', 'ltr'],
        'pcm' => ['Nigerian Pidgin', 'Naijá', 'ltr'],
        'fr' => ['French', 'Français', 'ltr'],
        'es' => ['Spanish', 'Español', 'ltr'],
        'pt' => ['Portuguese', 'Português', 'ltr'],
        'ar' => ['Arabic', 'العربية', 'rtl'],
        'sw' => ['Swahili', 'Kiswahili', 'ltr'],
    ],
];
