@extends('layouts.app')

@section('title', 'Catalogue')

@section('styles')
    <style>
        .container-products {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }

        .top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .top h1 {
            font-size: 28px;
            font-weight: 800;
        }

        .top span {
            font-size: 15px;
            color: #64748b;
            font-weight: 400;
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .filters input,
        .filters select {
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .filters input {
            flex: 1;
            min-width: 180px;
        }

        .btn {
            padding: 10px 20px;
            background: #6366f1;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .reset {
            padding: 10px 14px;
            background: #f1f5f9;
            color: #64748b;
            border-radius: 8px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 24px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: .25s;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .no-img {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            font-size: 48px;
        }

        .body {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .cat {
            font-size: 11px;
            font-weight: 700;
            color: #6366f1;
            text-transform: uppercase;
        }

        .card h3 {
            font-size: 16px;
            margin: 6px 0 8px;
            font-weight: 700;
        }

        .desc {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 10px;
            flex: 1;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .price {
            font-size: 20px;
            font-weight: 900;
            color: #6366f1;
        }

        .stock-ok {
            color: #16a34a;
            font-size: 13px;
            font-weight: 600;
        }

        .stock-out {
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
        }

        .stars {
            color: #f59e0b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .btn-detail {
            flex: 1;
            text-align: center;
            background: #6366f1;
            color: white;
            padding: 9px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-cart {
            background: #0ea5e9;
            color: white;
            padding: 9px;
            border-radius: 8px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .empty {
            grid-column: 1/-1;
            text-align: center;
            padding: 70px;
            color: #94a3b8;
        }
    </style>
@endsection


@section('content')

    <div class="container-products">

        <div class="top">
            <h1>
                Catalogue
                <span>({{ $products->total() }} produits)</span>
            </h1>
        </div>


        <form method="GET" action="{{ route('products.index') }}" class="filters">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Rechercher un produit">

            <select name="category">

                <option value="">Toutes les catégories</option>

                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>

                        {{ $cat->name }}
                        ({{ $cat->products_count }})
                    </option>
                @endforeach

            </select>


            <button type="submit" class="btn">
                Filtrer
            </button>


            @if (request()->hasAny(['search', 'category']))
                <a href="{{ route('products.index') }}" class="reset">

                    ✕ Reset

                </a>
            @endif

        </form>



        <div class="grid">

            @forelse($products as $product)

                <div class="card">

                    @if ($product->images->first())
                        <img loading="lazy" src="{{ asset('storage/' . $product->images->first()->path) }}"
                            alt="{{ $product->name }}">
                    @else
                        <div class="no-img">

                            📦

                        </div>
                    @endif



                    <div class="body">

                        <div class="cat">

                            {{ $product->category->name }}

                        </div>


                        <h3>

                            {{ $product->name }}

                        </h3>


                        <p class="desc">

                            {{ Str::limit($product->description, 80) }}

                        </p>


                        <div class="row">

                            <span class="price">

                                {{ number_format($product->price, 2) }} €

                            </span>


                            <span class="{{ $product->stock > 0 ? 'stock-ok' : 'stock-out' }}">

                                {{ $product->stock > 0 ? '✅ ' . $product->stock : '❌ Rupture' }}

                            </span>

                        </div>



                        <div class="stars">

                            @php
                                $r = round($product->reviews_avg_rating);
                            @endphp


                            @for ($i = 1; $i <= 5; $i++)
                                {{ $i <= $r ? '★' : '☆' }}
                            @endfor


                            <span style="color:#64748b">

                                ({{ $product->reviews_count }})
                            </span>

                        </div>



                        <div class="actions">

                            <a href="{{ route('products.show', $product) }}" class="btn-detail">

                                Voir

                            </a>


                            <form method="POST" action="{{ route('cart.add', $product) }}">

                                @csrf

                                <button class="btn-cart">

                                    🛒

                                </button>

                            </form>


                        </div>


                    </div>

                </div>

            @empty


                <div class="empty">

                    <div style="font-size:50px">

                        🔍

                    </div>

                    <p>

                        Aucun produit trouvé

                    </p>

                    <a href="{{ route('products.index') }}">

                        Voir tout

                    </a>

                </div>
            @endforelse

        </div>


        <div style="margin-top:30px">

            {{ $products->links() }}

        </div>

    </div>

@endsection
