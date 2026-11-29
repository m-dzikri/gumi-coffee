<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $categories = config('gumi.categories', ['Coffee', 'Non-Coffee', 'Pastry']);
        $allMenus = Menu::query()
            ->orderBy('id')
            ->get();

        $menusByCategory = [];
        foreach ($categories as $category) {
            $items = $allMenus->where('category', $category)->values();
            if ($items->isNotEmpty()) {
                $menusByCategory[$category] = $items;
            }
        }

        foreach ($allMenus->groupBy('category') as $category => $items) {
            if (! array_key_exists($category, $menusByCategory)) {
                $menusByCategory[$category] = $items->values();
            }
        }

        /** @var array<int|string, array{menu_id: int, quantity?: int, temperature?: string|null, sugar_level?: string|null, ice_level?: string|null, item_notes?: string|null, customization?: string|null}> $cart */
        $cart = $request->session()->get('cart', []);
        $cartSummaryCount = 0;
        $cartSummaryTotal = 0;
        $menusKeyed = $allMenus->keyBy('id');

        foreach ($cart as $rawMenuId => $cartEntry) {
            $menuModel = $menusKeyed->get((int) $rawMenuId);
            if ($menuModel && $menuModel->is_available) {
                $qty = (int) ($cartEntry['quantity'] ?? 1);
                $cartSummaryCount += $qty;
                $cartSummaryTotal += ((int) $menuModel->price) * $qty;
            }
        }

        $nowTime = now('Asia/Jakarta')->format('H:i');
        $openTime = (string) config('gumi.operating_hours.open', '08:00');
        $closeTime = (string) config('gumi.operating_hours.close', '22:00');
        $isClosed = $nowTime < $openTime || $nowTime > $closeTime;

        return view('menus.index', [
            'categories' => $categories,
            'menusByCategory' => $menusByCategory,
            'cart' => $cart,
            'cartSummaryCount' => $cartSummaryCount,
            'cartSummaryTotal' => $cartSummaryTotal,
            'isClosed' => $isClosed,
            'closedMessage' => config('gumi.closed_message', 'Mohon maaf, kedai sedang tutup saat ini. Pemesanan takeaway belum dapat diproses.'),
            'estimatedPickupText' => config('gumi.estimated_pickup_text'),
        ]);
    }
}
