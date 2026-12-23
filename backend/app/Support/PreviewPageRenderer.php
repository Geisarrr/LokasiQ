<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PreviewPageRenderer
{
    public function render(Request $request, string $expectedRole): View
    {
        $key = (string) $request->route('pageKey');
        $definition = config('frontend.pages')[$key] ?? null;
        abort_if($definition === null, 404);

        [$path, $title, $role, $template] = $definition;
        abort_if($role !== $expectedRole, 404);

        $previewEnabled = config('frontend.preview') && app()->environment(['local', 'testing']);

        $allOrders = PreviewData::orders();
        $routeOrderParam = $request->route('order');
        $orderId = (int) ($routeOrderParam ?? ($key === 'customer.map' ? $request->query('order', 101) : ($role === 'partner' ? 102 : 101)));
        $allowedOrders = match ($role) {
            'customer' => [101, 103, 104],
            'partner' => [101, 102, 103],
            default => array_keys($allOrders),
        };

        $dbOrder = $routeOrderParam !== null
            ? Order::query()->with(['brief', 'currentBriefVersion', 'components', 'package'])->find($orderId)
            : null;

        if ($dbOrder !== null) {
            Gate::authorize('view', $dbOrder);
            $orderPayload = $this->formatOrderForView($dbOrder);
        } else {
            abort_unless(in_array($orderId, $allowedOrders, true), 404);
            $orderPayload = $allOrders[$orderId];
        }

        $version = (int) ($request->route('version') ?? 1);
        abort_if($version !== 1, 404);

        $properties = PreviewData::properties($dbOrder !== null ? 101 : $orderId);
        $propertyId = $key === 'customer.property' ? $request->query('unit', $properties[0]['id']) : $properties[0]['id'];
        $property = collect($properties)->firstWhere('id', $propertyId);
        abort_if($property === null, 404);

        $folder = $role === 'public' ? $key : substr($key, strpos($key, '.') + 1);

        return view($role.'.'.$folder.'.index', [
            'pageKey' => $key,
            'title' => $title,
            'role' => $role,
            'template' => $template,
            'previewEnabled' => $previewEnabled,
            'navigation' => PreviewData::navigation($role),
            'orders' => array_intersect_key($allOrders, array_flip($allowedOrders)),
            'order' => $orderPayload,
            'dbOrder' => $dbOrder,
            'properties' => $properties,
            'property' => $property,
            'areas' => PreviewData::areas(),
            'sessions' => array_filter(PreviewData::sessions(), fn (array $session): bool => in_array($session['order'], $allowedOrders, true)),
            'person' => $request->user()?->name ?? match ($role) {
                'admin' => 'Dimas Pratama',
                'partner' => 'Raka Pradana',
                default => 'Nara Aditya',
            },
            'version' => $version,
            'resetToken' => $request->route('token') ?? $request->query('token'),
            'resetEmail' => $request->query('email'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatOrderForView(Order $order): array
    {
        $briefVersion = $order->currentBriefVersion;
        $requirements = $briefVersion?->requirements ?? [];
        $cities = $requirements['cities'] ?? [];

        return [
            'id' => $order->id,
            'public_number' => $order->public_number,
            'name' => $order->brief?->title ?: $order->public_number,
            'concept' => $briefVersion?->concept?->label() ?? 'Takeaway',
            'city' => is_array($cities) && $cities !== [] ? implode(', ', $cities) : 'Jabodetabek',
            'area' => 'Belum dipilih',
            'status' => $order->status?->label() ?? 'Menunggu Pembayaran',
            'tone' => 'neutral',
            'stage' => 0,
            'payment' => $order->paid_at !== null ? 'Terverifikasi' : 'Belum dibayar',
            'deadline' => $order->current_report_due_at?->timezone(config('lokasiq.timezone', 'Asia/Jakarta'))->format('d M Y, H.i').' WIB' ?? 'Belum dimulai',
            'budget' => (int) ($requirements['annual_rent_budget_idr'] ?? 0),
            'size' => (int) ($requirements['min_size_sqm'] ?? 0),
            'partner' => 'Belum ditugaskan',
            'total_price_idr' => $order->total_price_idr,
        ];
    }
}
