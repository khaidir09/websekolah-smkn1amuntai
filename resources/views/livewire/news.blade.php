<div class="container">
    <div class="row">
        @foreach ($news as $item)
            <div class="col-md-6 col-lg-10 col-xl-6 mb-4">
                <a href="{{ route('detail-berita', [$item->id, Str::slug($item->title)]) }}">
                    <div class="card card-berita mb-3">
                        <div class="row g-0">
                            <div class="col-md-12 col-lg-6 col-xl-6">
                                <img
                                    src="{{ asset('storage/' . $item->photo) }}"
                                    class="img-fluid"
                                    alt="..."
                                />
                            </div>
                            <div class="col-md-12 col-lg-6 col-xl-6">
                                <div class="card-body align-center">
                                    <h5 class="card-title">
                                        {{ $item->title }}
                                    </h5>
                                    {{-- <p class="card-text">
                                        {!! Str::limit($item->description , 150, '...') !!}
                                        <a href="{{ route('detail-berita', [$item->id, Str::slug($item->title)]) }}" class="card-link"
                                            >Baca Selengkapnya</a
                                        >
                                    </p> --}}
                                    <h6 class="card-text text-brown">
                                        {{ showDateTime($item->created_at, 'd F Y') }}
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach

        @if ($count < $total_news)
            <div class="col-12 text-center button-cta">
                <button class="btn btn-secondary" type="button" wire:click="loadmore">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" wire:loading></span>
                    Muat lebih banyak
                </button>                        
            </div>
        @endif

    </div>
</div>