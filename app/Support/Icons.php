<?php

namespace App\Support;

/**
 * Icons that can be chosen in the admin panel for job sectors and services.
 * Names are Lucide icons (https://lucide.dev/icons). The website must know each one:
 * keep this list in sync with ICONS in resources/js/data.ts.
 */
class Icons
{
    public const ALLOWED = [
        'Briefcase', 'Building2', 'Car', 'ChefHat', 'Cog', 'Compass', 'Drill', 'Factory',
        'FileCheck2', 'Flame', 'Hammer', 'Handshake', 'HardHat', 'Leaf', 'Package',
        'PaintRoller', 'Paintbrush', 'Plane', 'Plug', 'Scissors', 'Ship', 'Shirt',
        'ShoppingCart', 'SprayCan', 'Sprout', 'Stethoscope', 'Tractor', 'Truck',
        'UserCheck', 'Utensils', 'Warehouse', 'Wrench', 'Zap',
    ];

    /** Flag codes the website can draw (see Flag in resources/js/components/ui.tsx). */
    public const FLAGS = [
        'pl' => 'Poland', 'rs' => 'Serbia', 'ua' => 'Ukraine', 'lt' => 'Lithuania', 'md' => 'Moldova',
        'de' => 'Germany', 'hu' => 'Hungary', 'ro' => 'Romania', 'bg' => 'Bulgaria', 'ee' => 'Estonia', 'lv' => 'Latvia',
    ];
}
