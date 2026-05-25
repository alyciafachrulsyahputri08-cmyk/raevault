@extends('layouts.shop')

@section('title', 'Pembayaran - L\'ARAVEL')

@section('styles')
    <!-- Midtrans Snap.js -->
    <script type="text/javascript"
            src="{{ config('services.midtrans.isProduction') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.clientKey') }}"></script>
@endsection

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 50vh;">
    <div class="col-md-8 col-lg-6">
        <div class="card card-modern border-0 shadow text-center p-4 p-md-5">
            <div class="mb-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                    <i class="bi bi-credit-card-2-front-fill fs-1"></i>
                </div>
            </div>
            
            <h3 class="fw-bold mb-3">Selesaikan Pembayaran</h3>
            <p class="text-secondary mb-4">Silakan selesaikan pembayaran Anda melalui sistem kami yang aman (Midtrans).</p>
            
            <div class="bg-light rounded-4 p-4 mb-4 text-start">
                <div class="d-flex justify-content-between mb-3 border-bottom pb-3 border-secondary border-opacity-10">
                    <span class="text-secondary fw-medium">Order ID</span>
                    <span class="fw-bold text-dark">TRX-{{ $transaction->id }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-secondary fw-medium">Total Tagihan</span>
                    <span class="fw-bold fs-4 text-primary">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <button id="pay-button" class="btn btn-primary-custom w-100 py-3 mb-4 shadow-sm">
                Bayar Sekarang <i class="bi bi-shield-check ms-2"></i>
            </button>
            
            <div>
                <a href="/" class="text-decoration-none text-secondary d-inline-flex align-items-center hover-primary transition">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript">
  document.getElementById('pay-button').onclick = function(){
    snap.pay('{{ $snapToken }}', {
      onSuccess: function(result){
        window.location.href = "{{ route('checkout.finished') }}?order_id=" + result.order_id;
      },
      onPending: function(result){
        window.location.href = "{{ route('orders.index') }}";
      },
      onError: function(result){
        window.location.href = "{{ route('orders.index') }}";
      },
      onClose: function(){
        alert('Anda menutup halaman pembayaran sebelum menyelesaikannya.');
      }
    });
  };
  
  // Auto open snap when page loads
  window.onload = function() {
      // Small delay to ensure everything is ready
      setTimeout(() => {
          document.getElementById('pay-button').click();
      }, 500);
  };
</script>
@endsection
