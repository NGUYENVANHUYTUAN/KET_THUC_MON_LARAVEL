@extends('banhang.layout.master')
@section('css')
<style>
    .tracking-card { border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
    .tracking-header { background: linear-gradient(135deg, #1f2937 0%, #111827 100%); color: white; padding: 2rem; text-align: center; }
    .tracking-body { padding: 2rem; background: #f8fafc; }
    .status-badge { font-weight: 700; padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.75rem; text-transform: uppercase; }
    .status-new { background: #dbeafe; color: #1e40af; }
    .status-processing { background: #fef9c3; color: #854d0e; }
    .status-shipping { background: #e0e7ff; color: #3730a3; }
    .status-completed { background: #dcfce7; color: #166534; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }
    
    .tab-nav { display: flex; gap: 1rem; margin-bottom: 2rem; justify-content: center; }
    .tab-btn { padding: 0.7rem 1.5rem; border-radius: 50px; border: 1.5px solid #e2e8f0; background: white; color: #64748b; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.2s; }
    .tab-btn.active { background: var(--primary); border-color: var(--primary); color: white; box-shadow: 0 4px 12px rgba(255,102,0,0.2); }
    
    .order-item { background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid #e2e8f0; transition: transform 0.2s; }
    .order-item:hover { transform: translateY(-3px); border-color: var(--primary); }

    .rating-stars { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 5px; }
    .rating-stars input { display: none; }
    .rating-stars label { font-size: 1.5rem; color: #cbd5e1; cursor: pointer; transition: color 0.2s; }
    .rating-stars input:checked ~ label, .rating-stars label:hover, .rating-stars label:hover ~ label { color: #fbbf24; }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1><i class="fa fa-history me-2" style="color:var(--primary)"></i>Lịch sử đơn hàng</h1>
    </div>
</div>

<div class="container py-5">
    @if(Session::has('success'))
    <div class="alert alert-success mb-4 border-0 shadow-sm rounded-lg d-flex align-items-center gap-2">
        <i class="fa fa-check-circle"></i> {{ Session::get('success') }}
    </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="tracking-card">
                <div class="tracking-header" style="padding: 1.5rem;">
                    @if(Auth::check())
                        <h3 class="fw-bold mb-0">Đơn hàng của: {{ Auth::user()->full_name }}</h3>
                        <p class="mb-0 text-white-50" style="font-size: 0.9rem;">{{ Auth::user()->email }}</p>
                    @else
                        <h3 class="fw-bold mb-0">Lịch sử đặt hàng</h3>
                        <p class="mb-0 text-white-50" style="font-size: 0.9rem;">{{ $email }}</p>
                    @endif
                </div>
                
                <div class="tracking-body">
                    @if($email)
                        @php
                            $preparing = $bills->filter(fn($b) => in_array($b->status, ['new', 'processing']));
                            $shipping = $bills->filter(fn($b) => $b->status == 'shipping');
                            $completed = $bills->filter(fn($b) => in_array($b->status, ['completed', 'cancelled']));
                        @endphp

                        <div class="tab-nav">
                            <button class="tab-btn active" onclick="showTab('tab-preparing', this)">Chuẩn bị ({{ $preparing->count() }})</button>
                            <button class="tab-btn" onclick="showTab('tab-shipping', this)">Đang giao ({{ $shipping->count() }})</button>
                            <button class="tab-btn" onclick="showTab('tab-completed', this)">Lịch sử ({{ $completed->count() }})</button>
                        </div>

                        <div id="tab-preparing" class="tab-content">
                            @forelse($preparing as $b)
                                @include('banhang.components.order_item', ['bill' => $b])
                            @empty
                                <div class="text-center py-5">Chưa có đơn hàng đang chuẩn bị</div>
                            @endforelse
                        </div>

                        <div id="tab-shipping" class="tab-content" style="display:none;">
                            @forelse($shipping as $b)
                                @include('banhang.components.order_item', ['bill' => $b])
                            @empty
                                <div class="text-center py-5">Chưa có đơn hàng đang giao</div>
                            @endforelse
                        </div>

                        <div id="tab-completed" class="tab-content" style="display:none;">
                            @forelse($completed as $b)
                                @include('banhang.components.order_item', ['bill' => $b])
                            @empty
                                <div class="text-center py-5">Chưa có lịch sử đơn hàng</div>
                            @endforelse
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fa fa-shopping-bag fa-3x mb-3 text-light"></i>
                            <p>Vui lòng <a href="{{ route('getlogin') }}" class="text-primary fw-bold">đăng nhập</a> để xem lịch sử mua hàng của bạn.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showTab(tabId, btn) {
        document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(tabId).style.display = 'block';
        btn.classList.add('active');
    }
</script>
@endsection
