@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Beri Ulasan untuk {{ $product->nama }}</h4> <!-- Diubah ke $product->nama -->
                </div>
                <div class="card-body">
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $product->id }}"> <!-- Diubah ke produk_id -->

                        <div class="mb-3">
                            <label class="form-label"><strong>Rating ★</strong></label>
                            <div class="rating-stars">
                                @for($i = 5; $i >= 1; $i--)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" 
                                               id="rating{{ $i }}" value="{{ $i }}" required>
                                        <label class="form-check-label" for="rating{{ $i }}">
                                            {{ $i }} ⭐
                                        </label>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="comment" class="form-label"><strong>Komentar</strong></label>
                            <textarea name="comment" class="form-control" id="comment" 
                                      rows="4" placeholder="Bagaimana pengalaman Anda dengan produk ini?" required></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary me-md-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Ulasan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection