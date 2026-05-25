<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport; // Need to create this
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', 'paid')->sum('total_price'),
        ];

        // Chart Data: Monthly Sales
        $monthlySales = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total_price) as total')
        )
        ->where('status', 'paid')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->get()
        ->pluck('total', 'month')
        ->all();

        // Chart Data: Top Products
        $topProducts = OrderDetail::select('product_variant_id', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('product_variant_id')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->with('variant.product')
            ->get();

        // Fetch orders that need a courier
        $pendingOrders = Order::whereNull('courier_id')
            ->whereIn('status', ['paid', 'pending'])
            ->with('user')
            ->latest()
            ->get();
            
        // Fetch all couriers
        $couriers = User::where('role', 'courier')->get();

        // Fetch returned orders
        $returnedOrders = Order::where('status', 'returned')->with('user')->latest()->get();

        return view('admin.dashboard', compact('stats', 'monthlySales', 'topProducts', 'pendingOrders', 'couriers', 'returnedOrders'));
    }

    public function exportPdf()
    {
        $orders = Order::with('user')->latest()->get();
        $pdf = Pdf::loadView('admin.reports.orders_pdf', compact('orders'));
        return $pdf->download('laporan-transaksi-'.date('Y-m-d').'.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new OrdersExport, 'laporan-transaksi-'.date('Y-m-d').'.xlsx');
    }

    public function assignCourier(Request $request, $id)
    {
        $request->validate([
            'courier_id' => 'required|exists:users,id'
        ]);

        $order = Order::findOrFail($id);
        $order->courier_id = $request->courier_id;
        $order->status = 'paid'; // Ensure it's marked as paid/ready if it was pending
        $order->save();

        return redirect()->back()->with('success', 'Kurir berhasil ditugaskan ke pesanan.');
    }

    public function processReturn(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject'
        ]);

        $order = Order::findOrFail($id);

        if ($request->action == 'approve') {
            $order->status = 'refunded';
            $msg = 'Pengajuan pengembalian disetujui.';
        } else {
            $order->status = 'completed'; // revert back
            $msg = 'Pengajuan pengembalian ditolak.';
        }

        $order->save();

        return redirect()->back()->with('success', $msg);
    }
}
