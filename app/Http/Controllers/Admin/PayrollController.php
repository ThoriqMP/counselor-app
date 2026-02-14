<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PayrollRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'requested'); // Default show requested
        
        $payrolls = PayrollRecord::with('counselor')
            ->when($status, function ($query) use ($status) {
                if ($status !== 'all') {
                    $query->where('status', $status);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.payroll.index', compact('payrolls', 'status'));
    }

    public function confirm(Request $request, $id)
    {
        $payroll = PayrollRecord::findOrFail($id);
        
        $payroll->update([
            'status' => 'paid',
            'is_paid' => true,
            'paid_at' => Carbon::now(),
            'admin_notes' => $request->input('admin_notes')
        ]);

        return back()->with('success', 'Pembayaran gaji telah dikonfirmasi.');
    }

    public function reject(Request $request, $id)
    {
        $payroll = PayrollRecord::findOrFail($id);
        
        $payroll->update([
            'status' => 'rejected',
            'admin_notes' => $request->input('admin_notes')
        ]);

        return back()->with('success', 'Pengajuan gaji ditolak.');
    }
}
