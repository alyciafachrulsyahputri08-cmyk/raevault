<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Order::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'ID Pesanan',
            'Nama User',
            'Total Harga',
            'Status',
            'Alamat',
            'Metode Pembayaran',
            'Tanggal',
        ];
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->user->name,
            $order->total_price,
            $order->status,
            $order->address,
            $order->payment_method,
            $order->created_at,
        ];
    }
}
