<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Mail\NewMaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class MaintenanceRequestController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'request_type' => ['required', 'in:maintenance,install'],
            'camera_count' => ['nullable', 'string', 'max:20', 'required_if:request_type,install'],
            'details'      => ['nullable', 'string', 'max:2000', 'required_if:request_type,maintenance'],
            'name'         => ['required', 'string', 'max:255'],
            'phone'        => ['required', 'string', 'max:30'],
            'email'        => ['nullable', 'email', 'max:255'],
            'city'         => ['required', 'string', 'max:255'],
            'address'      => ['nullable', 'string', 'max:1000'],
        ]);

        $reference = 'MR-' . now()->format('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));

        // ✅ تحويل request_type
        $requestType = $data['request_type'] === 'install' ? 'camera_installation' : 'maintenance';

        $maintenanceRequest = MaintenanceRequest::create([
            'reference_number' => $reference,
            'request_type'     => $requestType,
            'camera_count'     => $data['camera_count'] ?? null,
            'details'          => $data['details'] ?? null,
            'name'             => $data['name'],
            'phone'            => $data['phone'],
            'email'            => $data['email'] ?? null,
            'city'             => $data['city'],
            'address'          => $data['address'] ?? null,
            'status'           => 'pending',
        ]);

        try {
            Mail::to(env('MAINTENANCE_NOTIFY_EMAIL', 'info@ultralens.com'))
                ->send(new NewMaintenanceRequest($maintenanceRequest));
        } catch (\Throwable $e) {
            Log::error('فشل إرسال إيميل طلب الصيانة: ' . $e->getMessage());
        }

        return response()->json([
            'message'           => 'تم استلام طلبك بنجاح.',
            'reference_number'  => $maintenanceRequest->reference_number,
        ], 201);
    }

         public function index(Request $request)
    {
        $query = MaintenanceRequest::query();

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($type = $request->input('type')) {
            $query->where('request_type', $type);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $requests = $query->latest()->paginate(20)->withQueryString();

        return view('admin.maintenance.index', compact('requests'));
    }

    public function show(MaintenanceRequest $maintenance)
    {
        return view('admin.maintenance.show', ['request' => $maintenance]);
    }

    public function updateStatus(Request $request, MaintenanceRequest $maintenance)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(MaintenanceRequest::STATUSES)],
        ]);

        $maintenance->update($data);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }

}