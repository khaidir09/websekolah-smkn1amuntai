<div class="container">
    <div class="row">
        @foreach ($achievements as $prestasi)
        <div class="col-12 col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('storage/' . $prestasi->photo) }}" class="card-img-top" alt="...">
                <div class="card-body text-center">
                    <p class="card-text">{{ $prestasi->name }}</p>
                    <span class="badge rounded-pill bg-primary">
                        <p class="card-text">Tingkat {{ $prestasi->tingkat }}, Tahun {{ $prestasi->year }}</p>
                    </span>
                </div>
            </div>
        </div>
        @endforeach
        @if ($count < $total_achievements)
            <div class="col-12 text-center button-cta">
                <button class="btn btn-secondary" type="button" wire:click="loadmore">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" wire:loading></span>
                    Muat lebih banyak
                </button>                        
            </div>
        @endif
    </div>
</div>