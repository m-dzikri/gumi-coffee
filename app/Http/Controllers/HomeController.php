<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredMenus = Menu::query()
            ->where('is_available', true)
            ->orderBy('id')
            ->limit(3)
            ->get();

        $nowTime = now('Asia/Jakarta')->format('H:i');
        $openTime = (string) config('gumi.operating_hours.open', '08:00');
        $closeTime = (string) config('gumi.operating_hours.close', '22:00');
        $isClosed = $nowTime < $openTime || $nowTime > $closeTime;

        return view('home', [
            'tagline' => config('gumi.tagline', 'FRESHLY BREWED TAKEAWAY • GOOD COFFEE. ZERO SNOOZE.'),
            'isClosed' => $isClosed,
            'closedMessage' => config('gumi.closed_message', 'Mohon maaf, kedai sedang tutup saat ini. Pemesanan takeaway belum dapat diproses.'),
            'estimatedPickupText' => config('gumi.estimated_pickup_text'),
            'categories' => config('gumi.categories', ['Coffee', 'Non-Coffee', 'Pastry']),
            'featuredMenus' => $featuredMenus,
        ]);
    }
}
