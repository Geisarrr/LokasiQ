<?php

namespace App\Http\Controllers;

use App\Support\PreviewData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function page(Request $request): View
    {
        $key = $request->route('pageKey');
        $definition = config('frontend.pages')[$key] ?? null;
        abort_if($definition === null, 404);
        [$path, $title, $role, $template] = $definition;
        $previewEnabled = config('frontend.preview') && app()->environment(['local', 'testing']);
        abort_if($role !== 'public' && ! $previewEnabled, 404);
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
            'pageKey' => $key, 'title' => $title, 'role' => $role,
            'template' => $template, 'previewEnabled' => $previewEnabled,
            'navigation' => PreviewData::navigation($role),
            'orders' => array_intersect_key($allOrders, array_flip($allowedOrders)),
            'order' => $allOrders[$orderId], 'properties' => $properties, 'property' => $property,
            'areas' => PreviewData::areas(),
            'sessions' => array_filter(PreviewData::sessions(), fn (array $session): bool => in_array($session['order'], $allowedOrders, true)),
            'person' => match ($role) {
                'admin' => 'Dimas Pratama', 'partner' => 'Raka Pradana', default => 'Nara Aditya'
            },
            'version' => $version,
        ]);
    }

    public function demo(): View
    {
        abort_unless(config('frontend.preview') && app()->environment(['local', 'testing']), 404);

        return view('frontend.demo');
    }

    public function authPreview(Request $request): RedirectResponse
    {
        return redirect()->route($request->route('pageKey'))->with('preview_notice', 'Autentikasi belum terhubung. Gunakan pratinjau role untuk meninjau antarmuka.');
    }
}
