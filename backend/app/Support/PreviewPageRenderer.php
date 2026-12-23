<?php

namespace App\Support;

use Illuminate\Http\Request;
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
        $orderId = (int) ($request->route('order') ?? ($key === 'customer.map' ? $request->query('order', 101) : ($role === 'partner' ? 102 : 101)));
        $allowedOrders = match ($role) {
            'customer' => [101, 103, 104],
            'partner' => [101, 102, 103],
            default => array_keys($allOrders),
        };
        abort_unless(in_array($orderId, $allowedOrders, true), 404);

        $version = (int) ($request->route('version') ?? 1);
        abort_if($version !== 1, 404);

        $properties = PreviewData::properties($orderId);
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
            'order' => $allOrders[$orderId],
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
}
