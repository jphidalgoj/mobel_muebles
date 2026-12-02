<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Toggle the Christmas special section on/off.
     */
    public function toggleChristmas(Request $request)
    {
        $current = Setting::get('christmas_section_enabled', '1');
        $newStatus = ($current === '1' || $current === 1) ? '0' : '1';
        Setting::set('christmas_section_enabled', $newStatus);

        $msg = $newStatus === '1' 
            ? '✨ ¡La Sección Navideña ha sido ACTIVADA en la tienda pública!' 
            : '❄️ La Sección Navideña ha sido DESACTIVADA de la tienda pública.';

        return back()->with('success', $msg);
    }
}
