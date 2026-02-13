<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReferralPointRuleService;
use App\Http\Requests\ReferralPointRuleRequest;
use Illuminate\Http\JsonResponse;

class ReferralPointRuleController extends Controller
{
    protected ReferralPointRuleService $service;

    public function __construct(ReferralPointRuleService $service)
    {
        $this->service = $service;
    }

    public function index(): JsonResponse
    {
        $list = $this->service->list();
        return response()->json(['data' => $list, 'message' => 'تم استرجاع البيانات بنجاح'],200);
    }

    public function show(int $id): JsonResponse
    {
        $rule = $this->service->show($id);
        return response()->json(['data' => $rule, 'message' => 'تم استرجاع البيانات بنجاح'],200);
    }

    public function store(ReferralPointRuleRequest $request): JsonResponse
    {
        $created = $this->service->create($request->validated());
        return response()->json(['data' => $created, 'message' => 'تم إنشاء قاعدة النقاط بنجاح'],201);
    }

    public function update(ReferralPointRuleRequest $request, int $id): JsonResponse
    {
        $updated = $this->service->update($id, $request->validated());
        return response()->json(['data' => $updated, 'message' => 'تم تحديث قاعدة النقاط بنجاح'], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'تم حذف قاعدة النقاط بنجاح'
        ]);
    }
}
