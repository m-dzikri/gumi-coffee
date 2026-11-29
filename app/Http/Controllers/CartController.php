<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    private const ALLOWED_TEMPERATURES = ['Iced', 'Hot', 'Warm', 'Normal'];

    private const ALLOWED_SUGAR_LEVELS = ['Normal Sugar', 'Less Sugar', 'No Sugar'];

    private const ALLOWED_ICE_LEVELS = ['Normal Ice', 'Less Ice', 'No Ice'];

    public function index(Request $request): View
    {
        /** @var array<int|string, array{menu_id: int, menu_name?: string, quantity: int, temperature?: string|null, sugar_level?: string|null, ice_level?: string|null, item_notes?: string|null, customization?: string|null}> $cart */
        $cart = $request->session()->get('cart', []);

        $menus = Menu::query()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $cartItems = [];
        $total = 0;

        foreach ($cart as $menuId => $item) {
            $intId = (int) $menuId;
            /** @var Menu|null $menu */
            $menu = $menus->get($intId);
            $quantity = (int) ($item['quantity'] ?? 1);
            $unitPrice = $menu ? (int) $menu->price : 0;
            $subtotal = $menu ? ($unitPrice * $quantity) : 0;
            $isAvailable = $menu !== null && $menu->is_available;

            if ($isAvailable) {
                $total += $subtotal;
            }

            $cartItems[] = [
                'menu_id' => $intId,
                'menu_name' => $menu ? $menu->name : ($item['menu_name'] ?? "Menu #{$intId}"),
                'category' => $menu?->category ?? 'Menu',
                'image_path' => $menu?->image_path,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'temperature' => $item['temperature'] ?? null,
                'sugar_level' => $item['sugar_level'] ?? null,
                'ice_level' => $item['ice_level'] ?? null,
                'item_notes' => $item['item_notes'] ?? null,
                'customization' => $item['customization'] ?? $this->formatCustomizationSummary(
                    $item['temperature'] ?? null,
                    $item['sugar_level'] ?? null,
                    $item['ice_level'] ?? null,
                    $item['item_notes'] ?? null
                ),
                'is_available' => $isAvailable,
                'exists' => $menu !== null,
            ];
        }

        $nowTime = now('Asia/Jakarta')->format('H:i');
        $openTime = (string) config('gumi.operating_hours.open', '08:00');
        $closeTime = (string) config('gumi.operating_hours.close', '22:00');
        $isClosed = $nowTime < $openTime || $nowTime > $closeTime;

        return view('cart.index', [
            'cartItems' => $cartItems,
            'total' => $total,
            'isClosed' => $isClosed,
            'closedMessage' => config('gumi.closed_message', 'Mohon maaf, kedai sedang tutup saat ini. Pemesanan takeaway belum dapat diproses.'),
            'estimatedPickupText' => config('gumi.estimated_pickup_text', 'Estimasi siap 10-15 menit'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'temperature' => ['nullable', 'string', 'in:'.implode(',', self::ALLOWED_TEMPERATURES)],
            'sugar_level' => ['nullable', 'string', 'in:'.implode(',', self::ALLOWED_SUGAR_LEVELS)],
            'ice_level' => ['nullable', 'string', 'in:'.implode(',', self::ALLOWED_ICE_LEVELS)],
            'item_notes' => ['nullable', 'string', 'max:200'],
        ]);

        $menuId = (int) $validated['menu_id'];
        $addQuantity = (int) ($validated['quantity'] ?? 1);

        $menu = Menu::query()->findOrFail($menuId);

        if (! $menu->is_available) {
            throw ValidationException::withMessages([
                'cart' => "Menu {$menu->name} sedang tidak tersedia.",
            ]);
        }

        /** @var array<int, array{menu_id: int, menu_name: string, quantity: int, temperature?: string|null, sugar_level?: string|null, ice_level?: string|null, item_notes?: string|null, customization?: string|null}> $cart */
        $cart = $request->session()->get('cart', []);

        $existingQuantity = isset($cart[$menuId]) ? (int) $cart[$menuId]['quantity'] : 0;
        $newQuantity = $existingQuantity + $addQuantity;

        if ($newQuantity > 99) {
            throw ValidationException::withMessages([
                'quantity' => 'Total kuantitas satu menu di keranjang tidak boleh melebihi 99.',
            ]);
        }

        $hasCustomizationInput = $request->hasAny(['temperature', 'sugar_level', 'ice_level', 'item_notes']);
        $temperature = $hasCustomizationInput
            ? ($validated['temperature'] ?? null)
            : ($cart[$menuId]['temperature'] ?? null);
        $sugarLevel = $hasCustomizationInput
            ? ($validated['sugar_level'] ?? null)
            : ($cart[$menuId]['sugar_level'] ?? null);
        $iceLevel = $hasCustomizationInput
            ? (($temperature === 'Hot' || $temperature === 'Warm' || $temperature === 'Normal') ? null : ($validated['ice_level'] ?? null))
            : ($cart[$menuId]['ice_level'] ?? null);
        $itemNotes = $hasCustomizationInput
            ? (isset($validated['item_notes']) && trim($validated['item_notes']) !== '' ? trim($validated['item_notes']) : null)
            : ($cart[$menuId]['item_notes'] ?? null);

        $customization = $this->formatCustomizationSummary($temperature, $sugarLevel, $iceLevel, $itemNotes);

        $cart[$menuId] = [
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'quantity' => $newQuantity,
            'temperature' => $temperature,
            'sugar_level' => $sugarLevel,
            'ice_level' => $iceLevel,
            'item_notes' => $itemNotes,
            'customization' => $customization,
        ];

        $request->session()->put('cart', $cart);

        return redirect()->back()->with('status', "{$menu->name} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $menuId): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'temperature' => ['nullable', 'string', 'in:'.implode(',', self::ALLOWED_TEMPERATURES)],
            'sugar_level' => ['nullable', 'string', 'in:'.implode(',', self::ALLOWED_SUGAR_LEVELS)],
            'ice_level' => ['nullable', 'string', 'in:'.implode(',', self::ALLOWED_ICE_LEVELS)],
            'item_notes' => ['nullable', 'string', 'max:200'],
        ]);

        /** @var array<int, array{menu_id: int, menu_name?: string, quantity: int, temperature?: string|null, sugar_level?: string|null, ice_level?: string|null, item_notes?: string|null, customization?: string|null}> $cart */
        $cart = $request->session()->get('cart', []);

        if (! isset($cart[$menuId])) {
            throw ValidationException::withMessages([
                'cart' => 'Item tidak ditemukan di dalam keranjang belanja.',
            ]);
        }

        $menu = Menu::query()->find($menuId);

        if (! $menu || ! $menu->is_available) {
            $name = $menu ? $menu->name : ($cart[$menuId]['menu_name'] ?? "Menu #{$menuId}");

            throw ValidationException::withMessages([
                'cart' => "Menu {$name} sedang tidak tersedia.",
            ]);
        }

        $hasCustomizationInput = $request->hasAny(['temperature', 'sugar_level', 'ice_level', 'item_notes']);
        $temperature = $hasCustomizationInput
            ? ($validated['temperature'] ?? null)
            : ($cart[$menuId]['temperature'] ?? null);
        $sugarLevel = $hasCustomizationInput
            ? ($validated['sugar_level'] ?? null)
            : ($cart[$menuId]['sugar_level'] ?? null);
        $iceLevel = $hasCustomizationInput
            ? (($temperature === 'Hot' || $temperature === 'Warm' || $temperature === 'Normal') ? null : ($validated['ice_level'] ?? null))
            : ($cart[$menuId]['ice_level'] ?? null);
        $itemNotes = $hasCustomizationInput
            ? (isset($validated['item_notes']) && trim($validated['item_notes']) !== '' ? trim($validated['item_notes']) : null)
            : ($cart[$menuId]['item_notes'] ?? null);

        $customization = $this->formatCustomizationSummary($temperature, $sugarLevel, $iceLevel, $itemNotes);

        $cart[$menuId] = [
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'quantity' => (int) $validated['quantity'],
            'temperature' => $temperature,
            'sugar_level' => $sugarLevel,
            'ice_level' => $iceLevel,
            'item_notes' => $itemNotes,
            'customization' => $customization,
        ];

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', "Pesanan {$menu->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, int $menuId): RedirectResponse
    {
        /** @var array<int, array{menu_id: int, menu_name?: string, quantity: int}> $cart */
        $cart = $request->session()->get('cart', []);
        $removedName = $cart[$menuId]['menu_name'] ?? 'Item';

        unset($cart[$menuId]);

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', "{$removedName} dihapus dari keranjang.");
    }

    private function formatCustomizationSummary(
        ?string $temperature,
        ?string $sugarLevel,
        ?string $iceLevel,
        ?string $itemNotes
    ): ?string {
        $parts = array_values(array_filter([
            $temperature,
            $sugarLevel,
            $iceLevel,
            $itemNotes ? "Catatan: {$itemNotes}" : null,
        ], fn (?string $val): bool => $val !== null && trim($val) !== ''));

        if (empty($parts)) {
            return null;
        }

        return implode(' • ', $parts);
    }
}
