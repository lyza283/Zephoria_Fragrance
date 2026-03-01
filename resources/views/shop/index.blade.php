@extends('layouts.base')

@section('title', 'Zephoria Fragrance')

@section('body')
<!-- Hero Section -->
<section class="hero py-5">
    <div class="container text-center">
        <h1 class="brand-title">Zephoria Fragrance</h1>
        <p class="brand-tagline">Discover your signature scent</p>
    </div>
</section>

@include('layouts.flash-messages')

<!-- Main Content -->
<div class="container main-container">
    <!-- Filter Section -->
    <section class="filter-container">
        <h4 class="section-title">Find Your Perfect Fragrance</h4>
        <form method="GET" action="{{ route('shop.index') }}" class="filter-form">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="category_id" class="form-label">Category</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">-- All Categories --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->category_id }}" {{ request('category_id') == $category->category_id ? 'selected' : '' }}>
                            {{ $category->description }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="min_price" class="form-label">Min Price (₱)</label>
                    <input type="number" step="0.01" name="min_price" id="min_price" class="form-control" value="{{ request('min_price') }}">
                </div>

                <div class="col-md-2">
                    <label for="max_price" class="form-label">Max Price (₱)</label>
                    <input type="number" step="0.01" name="max_price" id="max_price" class="form-control" value="{{ request('max_price') }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('shop.index') }}" class="btn btn-outline-primary w-100">Clear</a>
                </div>
            </div>
        </form>
    </section>

    <!-- Products Grid -->
    <section class="products-grid">
        <div class="row g-4">
            @foreach ($items as $item)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <article class="product-card">
                    <div class="product-image">
                        @if ($images->has($item->item_id) && $images[$item->item_id]->count())
                        <img src="{{ Storage::url($images[$item->item_id][0]->image_path) }}"
                            alt="{{ $item->item_name }}">
                        @else
                        <img src="https://via.placeholder.com/400x250?text=No+Image"
                            alt="No image">
                        @endif
                    </div>
                    
                    <div class="product-info">
                        <h5 class="product-title">{{ $item->item_name }}</h5>
                        <p class="product-desc">{{ Str::limit($item->description, 50) }}</p>
                        <p class="product-price">₱{{ $item->sell_price }}</p>
                    </div>
                    
                    <div class="product-actions">
                        <a href="{{ route('addToCart', $item->item_id) }}" class="btn btn-primary w-100">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </a>
                        <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#itemModal{{ $item->item_id }}">
                            View Details
                        </button>
                    </div>
                </article>
            </div>

            <!-- Product Detail Modal -->
            <div class="modal fade" id="itemModal{{ $item->item_id }}" tabindex="-1" aria-labelledby="itemModalLabel{{ $item->item_id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="itemModalLabel{{ $item->item_id }}">{{ $item->item_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <div class="modal-body">
                            <!-- Product Images Carousel -->
                            <div class="product-gallery">
                                @if ($images->has($item->item_id))
                                <div id="carouselItem{{ $item->item_id }}" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach ($images[$item->item_id] as $index => $img)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <img src="{{ Storage::url($img->image_path) }}"
                                                class="d-block w-100"
                                                alt="{{ $item->item_name }}">
                                        </div>
                                        @endforeach
                                    </div>

                                    @if(count($images[$item->item_id]) > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselItem{{ $item->item_id }}" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carouselItem{{ $item->item_id }}" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                    @endif
                                </div>
                                @else
                                <img src="https://via.placeholder.com/400x400?text=No+Image"
                                    class="no-image"
                                    alt="No image">
                                @endif
                            </div>
                            
                            <!-- Product Details -->
                            <div class="product-details">
                                <p class="product-price">₱{{ $item->sell_price }}</p>
                                <p class="product-full-desc">{{ $item->description }}</p>
                            </div>
                            
                            <!-- Reviews Section -->
                            <div class="reviews-section">
                                <h6 class="reviews-title">Customer Reviews:</h6>
                                
                                @if($reviews->has($item->item_id) && $reviews[$item->item_id]->count())
                                <div class="reviews-list">
                                    @foreach ($reviews[$item->item_id] ?? [] as $review)
                                    <div class="review-item">
                                        <div class="review-header">
                                            <span class="review-author">{{ $review->customer_name }}</span>
                                            
                                            @if($review->rating)
                                            <div class="rating-stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                                                @endfor
                                            </div>
                                            @endif
                                        </div>
                                        
                                        <div class="review-meta">
                                            <small class="review-date">{{ \Carbon\Carbon::parse($review->created_at)->format('F j, Y') }}</small>
                                            <small class="review-order-id">Order ID: #{{ $review->orderinfo_id }}</small>
                                        </div>
                                        
                                        <p class="review-text">{{ $review->review_text }}</p>

                                        @if (isset($reviewMedia[$review->review_id]))
                                        <div class="review-images">
                                            @foreach ($reviewMedia[$review->review_id] as $media)
                                            <div class="review-image-item">
                                                <img src="{{ Storage::url(str_replace('public/', '', $media->image_path)) }}"
                                                    alt="Review Image">
                                            </div>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <p class="no-reviews">No reviews yet for this fragrance.</p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <a href="{{ route('addToCart', $item->item_id) }}" class="btn btn-primary">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </a>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>

<style>
    /* Typography */
    /* Typography */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500;600&display=swap');

/* Base Styles */
body {
    font-family: 'Montserrat', sans-serif;
    color: #242424;
    background-color: #FFFFFF;
    line-height: 1.6;
}

/* Hero Section */
.hero {
    background: linear-gradient(160deg, #FFFFFF 0%, #895c6c 100%);
    border-radius: 0 0 50px 50px;
    margin-bottom: 40px;
    padding: 60px 0;
    box-shadow: 0 4px 20px rgba(1, 20, 37, 0.1);
}

.brand-title {
    font-family: 'Playfair Display', serif;
    color: #e0248f;
    font-size: 2.5rem;
    letter-spacing: 1px;
    margin-bottom: 15px;
    font-weight: 700;
}

.brand-tagline {
    color: #d45e93;
    font-weight: 300;
    font-size: 1.2rem;
    letter-spacing: 0.5px;
}

/* Main Container */
.main-container {
    max-width: 1200px;
    padding: 0 15px;
}

/* Filter Section */
.filter-container {
    background-color: #F0F5F7;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 40px;
    box-shadow: 0 5px 15px rgba(1, 20, 37, 0.05);
}

.section-title {
    font-family: 'Playfair Display', serif;
    color: #1F4959;
    font-size: 1.3rem;
    margin-bottom: 20px;
    font-weight: 600;
    position: relative;
    padding-bottom: 10px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 2px;
    background-color: #5C7C89;
}

.filter-form {
    margin-top: 20px;
}

/* Form Elements */
.form-label {
    color: #1F4959;
    font-weight: 500;
    font-size: 0.85rem;
    margin-bottom: 8px;
}

.form-control, .form-select {
    border: 1px solid #5C7C89;
    border-radius: 10px;
    padding: 10px 15px;
    color: #242424;
    font-size: 0.9rem;
    background-color: rgba(255, 255, 255, 0.8);
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #1F4959;
    box-shadow: 0 0 0 0.2rem rgba(31, 73, 89, 0.25);
    background-color: #fff;
}

/* Buttons */

.btn-primary {
    background-color: #FF69B4;
    border-color: #FF69B4;
    color: white;
    font-size: 0.85rem;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 500;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    text-transform: uppercase;
}

.btn-primary:hover, .btn-primary:focus {
    background-color: #B8005C;
    border-color: #B8005C;
    box-shadow: 0 5px 15px rgba(184, 0, 92, 0.25);
    transform: translateY(-2px);
}

.btn-outline-primary {
    color: #1F4959;
    border-color: #1F4959;
    background-color: transparent;
    font-size: 0.85rem;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 500;
    letter-spacing: 0.5px;
    margin-top: 10px;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover, .btn-outline-primary:focus {
    background-color: #1F4959;
    color: white;
    box-shadow: 0 5px 15px rgba(31, 73, 89, 0.4);
    transform: translateY(-2px);
}

.btn-secondary {
    background-color: #5C7C89;
    border-color: #5C7C89;
    color: white;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background-color: #4A6A77;
    border-color: #4A6A77;
    color: white;
    box-shadow: 0 5px 15px rgba(92, 124, 137, 0.4);
}

/* Products Grid */
.products-grid {
    margin-bottom: 60px;
}

/* Product Card */
.product-card {
    background-color: white;
    border-radius: 15px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 5px 15px rgba(1, 20, 37, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(1, 20, 37, 0.1);
}

.product-image {
    height: 220px;
    overflow: hidden;
    background-color: #F0F5F7;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 20px;
    transition: transform 0.5s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-info {
    padding: 20px;
    flex-grow: 1;
    text-align: center;
}

.product-title {
    font-family: 'Playfair Display', serif;
    color: #1F4959;
    font-size: 1.1rem;
    margin-bottom: 10px;
    font-weight: 600;
}

.product-desc {
    color: #5C7C89;
    font-size: 0.9rem;
    font-weight: 300;
    margin-bottom: 15px;
}

.product-price {
    font-weight: 600;
    color: #1F4959;
    font-size: 1.2rem;
    margin-bottom: 15px;
}

.product-actions {
    padding: 0 20px 20px;
}

/* Modal Styling */
.modal-content {
    border-radius: 20px;
    border: none;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(1, 20, 37, 0.15);
}

.modal-header {
    background-color: #F0F5F7;
    border-bottom: 1px solid rgba(1, 20, 37, 0.05);
    padding: 20px 25px;
}

.modal-header .modal-title {
    color: #1F4959;
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 1.5rem;
}

.modal-body {
    padding: 30px;
}

.modal-footer {
    background-color: #F0F5F7;
    border-top: 1px solid rgba(1, 20, 37, 0.05);
    padding: 20px 25px;
}

/* Product Gallery */
.product-gallery {
    margin-bottom: 30px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(1, 20, 37, 0.05);
}

.carousel-item img, .no-image {
    height: 400px;
    object-fit: contain;
    background-color: #F0F5F7;
    width: 100%;
}

.carousel-control-prev-icon, .carousel-control-next-icon {
    background-color: rgba(31, 73, 89, 0.7);
    border-radius: 50%;
    padding: 12px;
}

/* Product Details */
.product-details {
    text-align: center;
    margin-bottom: 30px;
    padding: 20px;
    background-color: #F0F5F7;
    border-radius: 10px;
}

.product-full-desc {
    color: #242424;
    line-height: 1.8;
}

/* Reviews Section */
.reviews-section {
    padding-top: 30px;
    border-top: 1px solid #5C7C89;
}

.reviews-title {
    font-family: 'Playfair Display', serif;
    color: #1F4959;
    font-size: 1.2rem;
    margin-bottom: 20px;
    position: relative;
    display: inline-block;
}

.reviews-title::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 30px;
    height: 2px;
    background-color: #5C7C89;
}

.reviews-list {
    margin-top: 25px;
}

.review-item {
    padding: 20px;
    margin-bottom: 20px;
    border-left: 3px solid #1F4959;
    background-color: #F0F5F7;
    border-radius: 0 15px 15px 0;
    transition: transform 0.3s ease;
}

.review-item:hover {
    transform: translateX(5px);
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.review-author {
    font-weight: 600;
    color: #1F4959;
    font-size: 1rem;
}

.review-meta {
    margin-bottom: 15px;
    display: flex;
    gap: 15px;
}

.review-date, .review-order-id {
    font-size: 0.8rem;
    color: #5C7C89;
}

.rating-stars {
    color: #1F4959;
}

.review-text {
    margin-bottom: 15px;
    line-height: 1.7;
}

.review-images {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
}

.review-image-item {
    width: calc(33.333% - 7px);
}

.review-image-item img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 3px 8px rgba(1, 20, 37, 0.1);
}

.no-reviews {
    text-align: center;
    color: #5C7C89;
    font-style: italic;
    padding: 20px;
    background-color: #F0F5F7;
    border-radius: 10px;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .hero {
        padding: 40px 0;
        border-radius: 0 0 30px 30px;
    }
    
    .brand-title {
        font-size: 2rem;
    }
    
    .brand-tagline {
        font-size: 1rem;
    }
    
    .filter-container {
        padding: 20px 15px;
    }
    
    .review-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .carousel-item img, .no-image {
        height: 300px;
    }
}
</style>
@endsection