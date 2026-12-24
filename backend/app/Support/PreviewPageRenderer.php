<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PreviewPageRenderer
{
    public function __construct(
        private readonly WorkspaceDataProvider $workspaceData,
    ) {}

    public function render(Request $request, string $expectedRole): View
    {
        $key = (string) $request->route('pageKey');
        $definition = config('frontend.pages')[$key] ?? null;
        abort_if($definition === null, 404);

        [$path, $title, $role, $template] = $definition;
        abort_if($role !== $expectedRole, 404);

        $previewEnabled = config('frontend.preview') && app()->environment(['local', 'testing']);
        $user = $request->user();

        // 1. Prefer real database orders scoped to the authenticated user's role.
        $dbOrders = $this->workspaceData->ordersForUser($user, $role);
        $previewOrders = PreviewData::orders();
        $allowedPreviewOrders = match ($role) {
            'customer' => [101, 103, 104],
            'partner' => [101, 102, 103],
            default => array_keys($previewOrders),
        };

        $routeOrderParam = $request->route('order');
        $queryOrderParam = $key === 'customer.map' ? $request->query('order') : null;
        $requestedOrderId = $routeOrderParam !== null
            ? (int) $routeOrderParam
            : ($queryOrderParam !== null ? (int) $queryOrderParam : null);

        $dbOrder = null;

        if ($requestedOrderId !== null) {
            $dbOrder = Order::query()
                ->with(['brief', 'currentBriefVersion', 'components', 'package', 'selectedOrderAreas.areaVersion', 'partnerAssignments.partner'])
                ->find($requestedOrderId);
        } elseif ($dbOrders !== []) {
            $firstRealOrderId = (int) array_key_first($dbOrders);
            $dbOrder = Order::query()
                ->with(['brief', 'currentBriefVersion', 'components', 'package', 'selectedOrderAreas.areaVersion', 'partnerAssignments.partner'])
                ->find($firstRealOrderId);
        }

        if ($dbOrder !== null) {
            Gate::authorize('view', $dbOrder);
            $orderPayload = $this->workspaceData->formatOrder($dbOrder);
            $orderId = $dbOrder->id;
        } else {
            $orderId = $requestedOrderId ?? ($role === 'partner' ? 102 : 101);
            abort_unless(in_array($orderId, $allowedPreviewOrders, true), 404);
            $orderPayload = $previewOrders[$orderId];
        }

        $version = (int) ($request->route('version') ?? 1);

        if ($dbOrder !== null && str_contains($key, 'report')) {
            $hasReportVersion = Report::query()
                ->where('order_id', $dbOrder->id)
                ->where('version', $version)
                ->exists();

            if ($version > 1 && ! $hasReportVersion) {
                abort(404);
            }
        } else {
            abort_if($version !== 1, 404);
        }

        $realProperties = $dbOrder !== null ? $this->workspaceData->propertiesForOrder($dbOrder, $version) : [];
        $properties = $realProperties !== [] ? $realProperties : PreviewData::properties($dbOrder !== null ? 101 : $orderId);
        $propertyId = $key === 'customer.property' ? $request->query('unit', $properties[0]['id']) : $properties[0]['id'];
        $property = collect($properties)->firstWhere('id', $propertyId);
        abort_if($property === null, 404);

        $realAreas = $this->workspaceData->areasForContext($dbOrder, $role);
        $areas = $realAreas !== [] ? $realAreas : PreviewData::areas();

        $realSessions = $this->workspaceData->sessionsForUser($user, $role);
        $sessions = $realSessions !== []
            ? $realSessions
            : array_filter(PreviewData::sessions(), fn (array $session): bool => in_array($session['order'], $allowedPreviewOrders, true));

        $ordersForView = $dbOrders !== []
            ? $dbOrders
            : array_intersect_key($previewOrders, array_flip($allowedPreviewOrders));

        $folder = $role === 'public' ? $key : substr($key, strpos($key, '.') + 1);

        return view($role.'.'.$folder.'.index', [
            'pageKey' => $key,
            'title' => $title,
            'role' => $role,
            'template' => $template,
            'previewEnabled' => $previewEnabled,
            'usingRealDatabase' => $dbOrders !== [],
            'navigation' => PreviewData::navigation($role),
            'orders' => $ordersForView,
            'order' => $orderPayload,
            'dbOrder' => $dbOrder,
            'properties' => $properties,
            'property' => $property,
            'areas' => $areas,
            'sessions' => $sessions,
            'person' => $user?->name ?? match ($role) {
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
