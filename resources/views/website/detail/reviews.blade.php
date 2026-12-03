@php
    $reviews = $product->reviews()->where('status', 1)->latest()->get();
    $average = round($reviews->avg('rating') ?? 0, 1);
@endphp

<div class="row mt-4">
    <div class="col-lg-4 col-12">
        <div class="single-block give-review">
            <h4>{{ number_format($average, 1) }} (Overall)</h4>
            <p>{{ $reviews->count() }} review(s)</p>
            <ul>
                @for ($star = 5; $star >= 1; $star--)
                    <li>
                        <span>{{ $star }} star - {{ $reviews->where('rating', $star)->count() }}</span>
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="lni {{ $i <= $star ? 'lni-star-filled' : 'lni-star' }}"></i>
                        @endfor
                    </li>
                @endfor
            </ul>
        </div>
    </div>

    <div class="col-lg-8 col-12">
        <div class="single-block">
            <h4 class="mb-3">Leave a Review</h4>

            @if (session('review_message'))
                <div class="alert alert-success">{{ session('review_message') }}</div>
            @endif

            <form action="{{ route('review.store', $product) }}" method="POST">
                @csrf
                <div class="star-input mb-3">
                    @for ($i = 5; $i >= 1; $i--)
                        <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required @checked(old('rating') == $i)>
                        <label for="star{{ $i }}" title="{{ $i }} star">&#9733;</label>
                    @endfor
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Your Email" value="{{ old('email') }}" required>
                    </div>
                </div>
                <textarea name="comment" class="form-control mb-3" rows="4" placeholder="Write your review" maxlength="1000" required>{{ old('comment') }}</textarea>
                <button type="submit" class="btn btn-primary">Submit Review</button>
            </form>
        </div>

        <div class="single-block">
            <div class="reviews">
                <h4 class="title">Latest Reviews</h4>
                @forelse ($reviews->take(10) as $review)
                    <div class="border-bottom py-3">
                        <strong>{{ $review->name }}</strong>
                        <small class="text-muted ms-2">{{ $review->created_at->format('d M Y') }}</small>
                        <div style="color:#f5a623">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                        <p class="mb-0">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p>No reviews yet. Be the first to review.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .star-input { display: inline-flex; flex-direction: row-reverse; }
    .star-input input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .star-input label { font-size: 32px; color: #ccc; cursor: pointer; padding: 0 2px; }
    .star-input input:checked ~ label,
    .star-input label:hover,
    .star-input label:hover ~ label { color: #f5a623; }
</style>