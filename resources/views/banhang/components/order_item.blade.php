@php
    $statusMap = [
        'new' => ['text' => 'Mới', 'class' => 'status-new'],
        'processing' => ['text' => 'Đang chuẩn bị', 'class' => 'status-processing'],
        'shipping' => ['text' => 'Đang giao', 'class' => 'status-shipping'],
        'completed' => ['text' => 'Hoàn thành', 'class' => 'status-completed'],
        'cancelled' => ['text' => 'Đã hủy', 'class' => 'status-cancelled'],
    ];
    $s = $bill->status ?? 'new';
@endphp

<div class="order-item">
    <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
        <div>
            <div class="d-flex align-items-center gap-3 mb-1">
                <h5 class="fw-bold mb-0">Mã đơn: #{{ $bill->id }}</h5>
                <span class="status-badge {{ $statusMap[$s]['class'] }}">{{ $statusMap[$s]['text'] }}</span>
            </div>
            <p class="text-muted small mb-0"><i class="fa fa-clock me-1"></i> {{ $bill->date_order }} | {{ $bill->payment }}</p>
        </div>
        <div class="text-end">
            <h5 class="fw-bold text-primary mb-0">{{ number_format($bill->total) }}đ</h5>
        </div>
    </div>
    <div class="order-details py-2">
        @foreach($bill->bill_detail as $detail)
            <div class="d-flex align-items-center gap-3 mb-2 pb-2 @if(!$loop->last) border-bottom border-light @endif">
                <div class="product-img" style="width: 50px; hieght: 50px; flex-shrink: 0;">
                    <img src="source/image/product/{{ $detail->product->image ?? 'default.jpg' }}" alt="{{ $detail->product->name ?? 'Sản phẩm' }}" class="img-fluid rounded border" style="width: 50px; height: 50px; object-fit: cover;">
                </div>
                <div class="flex-grow-1 min-w-0">
                    <p class="text-sm fw-bold mb-0 truncate">{{ $detail->product->name ?? 'Sản phẩm không rõ' }}</p>
                    <p class="text-muted extra-small mb-0">Số lượng: x{{ $detail->quantity }}</p>
                </div>
                <div class="text-end">
                    <p class="text-sm fw-bold mb-0">{{ number_format($detail->unit_price * $detail->quantity) }}₫</p>
                </div>
            </div>
        @endforeach
    </div>

    @if($bill->status == 'completed')
        @if($bill->rating)
            <div class="bg-light p-3 rounded">
                <p class="fw-bold small mb-1">Đánh giá của bạn:</p>
                <div class="text-warning mb-2">
                    @for($i=1; $i<=5; $i++)
                        <i class="fa{{ $i <= $bill->rating ? '-solid' : '-regular' }} fa-star"></i>
                    @endfor
                </div>
                @if($bill->review_comment)
                    <p class="mb-0 text-muted italic">"{{ $bill->review_comment }}"</p>
                @endif
            </div>
        @else
            <div class="mt-3">
                <button class="btn btn-outline-primary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#reviewForm{{ $bill->id }}">
                    <i class="fa fa-star me-1"></i> Đánh giá ngay
                </button>
                <div class="collapse mt-3" id="reviewForm{{ $bill->id }}">
                    <form action="{{ route('banhang.order-review', $bill->id) }}" method="POST" class="bg-light p-3 rounded">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Xếp hạng của bạn:</label>
                            <div class="rating-stars">
                                <input type="radio" name="rating" value="5" id="star5-{{ $bill->id }}"><label for="star5-{{ $bill->id }}"><i class="fa-solid fa-star"></i></label>
                                <input type="radio" name="rating" value="4" id="star4-{{ $bill->id }}"><label for="star4-{{ $bill->id }}"><i class="fa-solid fa-star"></i></label>
                                <input type="radio" name="rating" value="3" id="star3-{{ $bill->id }}"><label for="star3-{{ $bill->id }}"><i class="fa-solid fa-star"></i></label>
                                <input type="radio" name="rating" value="2" id="star2-{{ $bill->id }}"><label for="star2-{{ $bill->id }}"><i class="fa-solid fa-star"></i></label>
                                <input type="radio" name="rating" value="1" id="star1-{{ $bill->id }}" required><label for="star1-{{ $bill->id }}"><i class="fa-solid fa-star"></i></label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Cảm nhận:</label>
                            <textarea name="comment" class="form-control form-control-sm" rows="3" placeholder="Chia sẻ trải nghiệm của bạn..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Gửi đánh giá</button>
                    </form>
                </div>
            </div>
        @endif
    @endif
</div>
