@extends('layouts.app')

@section('title', 'Products')

@section('content') 

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Products</h3>

        <form method="GET" action="/products" class="d-flex gap-2">
            <input class="form-control" name="search" value="{{ $search }}" placeholder="Search product...">
            <button class="btn btn-primary">Search</button>
        </form>
    </div>

    <div class="row g-3">
        @foreach($products as $p)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $p->image }}" class="card-img-top" style="height:160px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $p->name }}</h5>
                        <p class="card-text small text-muted">{{ $p->description }}</p>

                        <div class="fw-bold mb-2">{{ $p->price }} ₪</div>

                        <button type="button" class="btn btn-sm btn-success w-100" onclick="return false;">
                              Add to Cart
                        </button>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if(session('cart') && count(session('cart')) > 0)
        <hr class="my-4">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h4 class="mb-0">Cart</h4>
            <form method="POST" action="/cart/clear">
                @csrf
                <button class="btn btn-sm btn-outline-danger">Clear</button>
            </form>
        </div>

        <ul class="list-group">
            @php $total = 0; @endphp

            @foreach(session('cart') as $i => $item)
                @php $total += (float) $item['price']; @endphp

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $item['name'] }}</strong>
                        <div class="small text-muted">{{ $item['price'] }} ₪</div>
                    </div>

                    <form method="POST" action="/cart/remove/{{ $i }}">
                        @csrf
                        <button class="btn btn-sm btn-danger">Remove</button>
                    </form>
                </li>
            @endforeach

            <li class="list-group-item d-flex justify-content-between">
                <strong>Total</strong>
                <strong>{{ $total }} ₪</strong>
            </li>
        </ul>
    @endif

@endsection