<div class="container">
    <div class="row">
        @foreach ($informations as $information)
        <div class="col-12 col-md-6 mb-4">
            <a href="{{ route('detail-informasi', [$information->id, Str::slug($information->title)]) }}">
                <div class="card">
                    <div class="card-body">
                        <h5 style="margin-bottom: 8px;">{{ $information->title }}</h5>
                        <h6 class="card-subtitle mb-2">
                            {{ showDateTime($information->created_at, 'd F Y') }}
                        </h6>
                    </div>
                </div>
            </a>
        </div>
        @endforeach

        @if ($count < $total_informations)
            <div class="col-12 text-center button-cta">
                <button class="btn btn-secondary" type="button" wire:click="loadmore">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" wire:loading></span>
                    Muat lebih banyak
                </button>                        
            </div>
        @endif

    </div>
</div>