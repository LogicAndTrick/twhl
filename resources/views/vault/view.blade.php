@title($item->name)
@extends('app')

<?php
    if (count($item->vault_screenshots) > 0) {
        $meta_images = $item->vault_screenshots->sortBy('order_index')->map(function ($sshot) { return 'uploads/vault/'.$sshot->image_large; });
    }
    $meta_description = $item->content_text;
    $meta_title = $item->name . ' by ' . $item->user->name;
?>

@section('content')

    <h1>
        {{ $item->name }}

        @if ($item->isEditable())
            <a class="btn btn-xs btn-outline-danger" href="{{ act('vault', 'delete', $item->id) }}"><span class="fas fa-xmark"></span> Delete</a>
            <a class="btn btn-xs btn-outline-info" href="{{ act('vault', 'edit-screenshots', $item->id) }}"><span class="far fa-image"></span> Edit Screenshots</a>
            <a class="btn btn-xs btn-outline-primary" href="{{ act('vault', 'edit', $item->id) }}"><span class="fas fa-pencil"></span> Edit</a>
        @endif

    </h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('vault', 'index') }}">Vault</a></li>
        <li class="active">View Vault Item</li>
    </ol>

    <div class="slot vault-details">
        <div class="slot-heading">
            <div class="slot-end text-center" title="{{ $item->game->name }}">
                <img class="game-icon" src="{{ $item->game->getIconUrl() }}" alt="{{ $item->game->name }}" />
                <small class="d-block">{{ $item->game->abbreviation }}</small>
            </div>
            <div class="slot-avatar">
                <x-avatar :user="$item->user" type="small" :show-name="false" />
            </div>
            <div class="slot-title">
                {{ $item->name }}
                by <x-avatar :user="$item->user" type="text" />
            </div>
            <div class="slot-subtitle">
                Posted <x-date :date="$item->created_at" /> &bull;
                {{ $item->vault_category->name }} &bull;
                {{ $item->game->name }}
            </div>
        </div>
        <div class="slot-main">
            <div class="row">
                <div class="col-12 col-xl-9 vault-slider-container">
                    @if (count($item->vault_screenshots) > 1)
                        <div id="vault-slider" class="swiper">
                            <div class="swiper-wrapper">
                                @foreach($item->vault_screenshots->sortBy('order_index') as $sshot)
                                    <div class="swiper-slide">
                                        <img src="{{ asset('uploads/vault/'.$sshot->image_large) }}" alt="Screenshot" />
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                        <div id="vault-thumbnails" class="swiper swiper-thumbs">
                            <div class="swiper-wrapper">
                                @foreach($item->vault_screenshots->sortBy('order_index') as $sshot)
                                    <div class="swiper-slide">
                                        <img src="{{ asset('uploads/vault/'.$sshot->image_thumb) }}" alt="Thumbnail" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="empty-swiper">
                            @if (count($item->vault_screenshots) > 0)
                                <img src="{{ asset('uploads/vault/'.$item->vault_screenshots->first()->image_large) }}" alt="Screenshot" />
                            @else
                                <img src="{{ asset('images/no-screenshot-640.png') }}" alt="Screenshot" />
                            @endif
                        </div>
                    @endif
                </div>
                <div class="col-12 col-xl-3 vault-key-info">
                    <div class="row">
                        <div class="col-12 col-md-4 col-xl-12">
                            <dl class="dl-horizontal dl-wide dl-unresponsive">
                                <dt>Name</dt><dd>{{ $item->name }}</dd>
                                <dt>By</dt><dd><x-avatar :user="$item->user" type="inline" /></dd>
                                <dt>Type</dt><dd>{{ $item->vault_type->name }}</dd>
                                <dt>Engine</dt><dd>{{ $item->engine->name }}</dd>
                                <dt>Game</dt><dd>{{ $item->game->name }}</dd>
                                <dt>Category</dt><dd>{{ $item->vault_category->name }}</dd>
                                @if (count($item->vault_includes) > 0)
                                    <dt>Included</dt><dd>{{ implode(', ', array_map(function($x) { return $x['name']; }, $item->vault_includes->toArray())) }}</dd>
                                @endif
                            </dl>
                        </div>
                        <div class="col-12 col-md-4 col-xl-12">
                            <dl class="dl-horizontal dl-wide dl-unresponsive">
                                <dt>Created</dt><dd><x-date :date="$item->created_at" /></dd>
                                <dt>Updated</dt><dd><x-date :date="$item->updated_at" /></dd>
                                <dt>Views</dt><dd>{{ $item->stat_views }}</dd>
                                <dt>Downloads</dt><dd>{{ $item->stat_downloads }}</dd>
                                <dt>Comments</dt><dd>{{ $item->stat_comments }}</dd>
                                @if ($item->flag_ratings && $item->stat_ratings > 0)
                                    <dt>Rating</dt><dd>{{ $item->stat_average_rating }} ({{ $item->stat_ratings }})</dd>
                                @endif
                                @if ($item->reviewsAllowed())
                                    <dt>Reviews</dt><dd>{{ $item->vault_item_reviews->count() }}</dd>
                                @endif
                            </dl>
                        </div>
                        <div class="col-12 col-md-4 col-xl-12">
                            @if ($item->flag_ratings && $item->stat_ratings > 0)
                                <span class="stars">
                                    @foreach ($item->getRatingStars() as $star)
                                        <img src="{{ asset('images/stars/rating_'.$star.'.svg') }}" alt="{{ $star }} star" />
                                    @endforeach
                                </span>
                            @endif
                            @if ($item->license_id == 1)
                                <button type="button" class="btn d-block w-100 btn-outline-inverse license-button" data-bs-toggle="tooltip" data-placement="top" title="{{ $item->license->description }}">
                                    <span class="fas fa-copyright"></span>
                                    License: {{ $item->license->name }}
                                </button>
                            @else
                                <a href="{{ preg_replace('%.*(https://[^ ]*).*%i', '$1', $item->license->description) }}" target="_blank" class="btn d-block w-100 btn-outline-secondary license-button" data-bs-toggle="tooltip" data-placement="top" title="{{
                                    preg_replace('%\s*(https://[^ ]*)\s*%i', '', $item->license->description)
                                }}">
                                    <span class="fas fa-copyright"></span>
                                    License: {{ $item->license->name }}
                                </a>
                            @endif
                            <a href="{{ act('vault', 'download', $item->id) }}" target="_blank" class="btn d-block w-100 btn-{{ $item->link_broken ? 'warning' : 'success' }}">
                                @if ($item->link_broken)
                                    <span class="fas fa-link-slash"></span>
                                    Broken Download (Hosted Externally)
                                @else
                                    <span class="fas fa-download"></span>
                                    Download
                                    @if ($item->file_size > 0)
                                        ({{ format_filesize($item->file_size) }})
                                    @elseif ($item->is_hosted_externally)
                                        (Hosted Externally)
                                    @endif
                                @endif
                            </a>
                            @if ($item->reviewsAllowed())
                                <div class="text-center review-info">
                                    @if ($user_review)
                                        <a class="btn btn-link" href="#comment-{{ $user_review->comment_id }}">
                                            <span class="fas fa-star"></span>
                                            Your review score: <strong class="rating-{{ $user_review->getStarRating() }}">{{ number_format(round($user_review->getRating() * 10) / 10, 1) }}</strong>
                                        </a>
                                    @elseif ($item->canReview())
                                        <a class="btn btn-primary" href="{{ act('vault-review', 'create', $item->id) }}">
                                            <span class="fas fa-star"></span>
                                            Post a review
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    @foreach ($item->motms as $motm)
                        <div class="alert alert-success">
                            <h3>
                                <span class="fas fa-certificate"></span>
                                Map of the Month winner for {{ $motm->getDateString() }}!
                            </h3>
                        </div>
                    @endforeach
                    <hr/>
                    <div class="bbcode {{$item->user->getClasses()}}">{!! $item->content_html !!}</div>
                    @include('reactions.list', [ 'type' => App\Models\Reactions\Reaction::VAULT_ITEM, 'item' => $item ])
                </div>
            </div>
        </div>
    </div>

    @include('comments.list', [ 'article' => $item, 'comments' => $comments, 'article_type' => \App\Models\Comments\Comment::VAULT, 'article_id' => $item->id, 'inject_add' => ['vault.review-info' => ['item' => $item, 'user_review' => $user_review]] ])
@endsection

@section('scripts')
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', () => {
            const swiper = document.getElementById('vault-slider');
            const thumbs = document.getElementById('vault-thumbnails');
            if (swiper) {
                window.initialiseSwiper({
                    element: swiper,
                    thumbnailsElement: thumbs
                });
            }
        });
    </script>
@endsection