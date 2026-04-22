@extends('banhang.layout.master')
@section('content')
    <div class="inner-header">
        <div class="container">
            <div class="pull-left">
                <h6 class="inner-title">Sản phẩm {{ $sanpham->name }}</h6>
            </div>
            <div class="pull-right">
                <div class="beta-breadcrumb font-large">
                    <a href="{{ route('banhang.index') }}">Home</a> / <span>Chi tiết sản phẩm</span>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="container">
        <div id="content">
            <div class="row">
                <div class="col-sm-9">

                    <div class="row">
                        <div class="col-sm-4">
                            <img src="/source/image/product/{{$sanpham->image}}" alt="" height="250px">
                        </div>
                        <div class="col-sm-8">
                            <div class="single-item-body">
                                <p class="single-item-title">{{$sanpham->name}}</p>
                                <p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                    @if($sanpham->promotion_price==0)
                                    <span class="flash-sale">{{ number_format($sanpham->unit_price) }} đồng</span>
                                    @else
                                    <span class="flash-del">{{ number_format($sanpham->unit_price) }} đồng</span>
                                    <span class="flash-sale">{{ number_format($sanpham->promotion_price) }} đồng</span>
                                    @endif
                                </p>
                            </div>

                            <div class="clearfix"></div>
                            <div class="space20">&nbsp;</div>

                            <div class="single-item-desc">
                                <p>{{$sanpham->description}}</p>
                            </div>
                            <div class="space20">&nbsp;</div>

                            <div class="single-item-options">
                                <select class="wc-select" name="qty">
                                    <option>Số lượng</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
                                <a class="add-to-cart" href="{{ route('banhang.addtocart',$sanpham->id) }}"><i class="fa fa-shopping-cart"></i></a>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>

                    <div class="space40">&nbsp;</div>
                    <div class="woocommerce-tabs">
                        <ul class="tabs">
                            <li><a href="#tab-description">Description</a></li>
                            <li><a href="#tab-reviews">Reviews (0)</a></li>
                        </ul>

                        <div class="panel" id="tab-description">
                            <p>{!! $sanpham->description !!}</p>
                        </div>
                        <div class="panel" id="tab-reviews">
                            <p>No Reviews</p>
                        </div>
                    </div>
                    <div class="space50">&nbsp;</div>
                    <div class="beta-products-list">
                        <h4>Sản phẩm tương tự</h4>

                        <div class="row">
                            @foreach($sp_cungloai as $sptt)
                            <div class="col-sm-4">
                                <div class="single-item">
                                    @if($sptt->promotion_price!=0)
                                    <div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
                                    @endif
                                    <div class="single-item-header">
                                        <a href="{{ route('banhang.chitiet', $sptt->id) }}"><img src="/source/image/product/{{ $sptt->image }}" alt="" height="250px"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title">{{ $sptt->name }}</p>
                                        <p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                            @if($sptt->promotion_price==0)
                                            <span class="flash-sale">{{ number_format($sptt->unit_price) }} đồng</span>
                                            @else
                                            <span class="flash-del">{{ number_format($sptt->unit_price) }} đồng</span>
                                            <span class="flash-sale">{{ number_format($sptt->promotion_price) }} đồng</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="single-item-caption">
                                        <a class="add-to-cart pull-left" href="{{ route('banhang.addtocart', $sptt->id) }}"><i class="fa fa-shopping-cart"></i></a>
                                        <a class="beta-btn primary" href="{{ route('banhang.chitiet', $sptt->id) }}">Details <i class="fa fa-chevron-right"></i></a>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="row">{{$sp_cungloai->links('pagination::bootstrap-4')}}</div>
                    </div> <!-- .beta-products-list -->
                </div>
                    <div class="widget">
                        <h3 class="widget-title">Sản phẩm mới</h3>
                        <div class="widget-body">
                            <div class="beta-sales beta-lists">
                                @foreach($sp_moi as $sp)
                                <div class="media beta-sales-item">
                                    <a class="pull-left" href="{{ route('banhang.chitiet', $sp->id) }}"><img src="/source/image/product/{{ $sp->image }}" alt=""></a>
                                    <div class="media-body">
                                        {{ $sp->name }}
                                        <span class="beta-sales-price" style="font-size: 13px; font-weight: bold; color: #f28902;">
                                            @if($sp->promotion_price==0)
                                                {{ number_format($sp->unit_price) }} đồng
                                            @else
                                                {{ number_format($sp->promotion_price) }} đồng
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div> <!-- best sellers widget -->
                </div>
            </div>
        </div> <!-- #content -->
    </div> <!-- .container -->
@endsection
   