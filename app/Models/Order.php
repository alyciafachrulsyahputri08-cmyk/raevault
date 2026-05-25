<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_price',
        'shipping_cost',
        'discount_amount',
        'distance_km',
        'status',
        'address',
        'destination_lat',
        'destination_lng',
        'payment_method',
        'snap_token',
        'return_reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    /**
     * Calculate Haversine distance between two GPS coordinates.
     * Returns distance in kilometers.
     */
    public static function haversineDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    /**
     * Get delivery estimation details based on created_at time and distance.
     */
    public function getDeliveryEstimation()
    {
        $createdAt = \Carbon\Carbon::parse($this->created_at)->locale('id');
        $hour = $createdAt->hour;
        
        // 17:00 (5:00 PM) is the cutoff for next-day shipping dispatch
        if ($hour < 17) {
            $shipDate = $createdAt->copy()->addDay();
            $shipDesc = 'Pemesanan masuk sebelum pukul 17:00 WIB. Barang di-packing hari ini & dikirim besok.';
        } else {
            $shipDate = $createdAt->copy()->addDays(2);
            $shipDesc = 'Pemesanan masuk setelah pukul 17:00 WIB. Barang di-packing besok & dikirim lusa.';
        }

        $distance = $this->distance_km;
        
        // Determine travel duration and shipping method based on distance
        if (!$distance || $distance <= 30) {
            // Local Courier (Instant)
            $arrivalDate = $shipDate->copy();
            $arrivalLabel = $arrivalDate->isTomorrow() ? 'Besok, ' . $arrivalDate->isoFormat('D MMMM YYYY') : 'Lusa, ' . $arrivalDate->isoFormat('D MMMM YYYY');
            
            $durationMinutes = $distance ? (int) ceil(($distance / 30) * 60) : 15;
            $travelTimeLabel = $durationMinutes < 60 ? '~' . $durationMinutes . ' menit setelah dibawa kurir' : '~' . floor($durationMinutes/60) . ' jam ' . ($durationMinutes%60) . ' menit setelah dibawa kurir';
            $shippingMethod = 'Kurir Lokal Instan';
        } else {
            // Expedition / Cargo Shipping (Intercity / Inter-province / Inter-island)
            if ($distance <= 100) {
                $minDays = 1;
                $maxDays = 2;
                $shippingMethod = 'Ekspedisi Reguler (Antar Kota)';
            } elseif ($distance <= 300) {
                $minDays = 2;
                $maxDays = 3;
                $shippingMethod = 'Ekspedisi Reguler (Antar Provinsi)';
            } else {
                $minDays = 4;
                $maxDays = 6;
                $shippingMethod = 'Ekspedisi Kargo (Luar Pulau)';
            }

            $arrivalMinDate = $shipDate->copy()->addDays($minDays);
            $arrivalMaxDate = $shipDate->copy()->addDays($maxDays);
            
            $arrivalLabel = $minDays . ' - ' . $maxDays . ' Hari (' . $arrivalMinDate->isoFormat('D MMM') . ' - ' . $arrivalMaxDate->isoFormat('D MMM YYYY') . ')';
            $travelTimeLabel = 'Diantar via ' . $shippingMethod;
        }

        return [
            'date_label' => $arrivalLabel,
            'description' => $shipDesc,
            'travel_time' => $travelTimeLabel,
            'distance' => $distance ? number_format($distance, 1) . ' km' : '-',
            'ship_date_label' => $shipDate->isoFormat('D MMMM YYYY'),
        ];
    }
}
