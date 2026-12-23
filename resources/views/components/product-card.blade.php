@props(['product'])

<div class="product_box">
    <a href="{{ route('products.show', [$product->category->slug, $product->slug]) }}">
        <img src="{{ asset($product->primary_image_path) }}" alt="{{ $product->name }}">
        <h4>{{ $product->name }}</h4>
        <p>{{ $product->category->name }}</p>
    </a>
</div>
