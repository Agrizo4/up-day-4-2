@php use App\Models\Booking; @endphp
@extends('layouts.app')
@section('title', 'Личный кабинет')

@section('content')
    <h1 class="mb-3">Личный кабинет</h1>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="mb-0">История заявок</h2>
        <a class="btn btn-success" href="{{ route('bookings.create') }}">Оформить заявку</a>
    </div>
    @forelse($bookings as $booking)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                    <h3 class="card-title mb-0">Заявка №{{ $booking->id }} — {{ $booking->room->name }}</h3>
                    <x-status :status="$booking->status"/>
                </div>
                <p class="mb-1"><strong>Дата начала:</strong> {{ $booking->starts_at->format('d.m.Y H:i') }}</p>
                <p class="mb-1"><strong>Способ оплаты:</strong> {{ $booking->payment_method }}</p>
                <p class="text-body-secondary small mb-0">Создана {{ $booking->created_at->format('d.m.Y H:i') }}</p>
                @if($booking->status === Booking::COMPLETED)
                    <form action="{{ route('bookings.review', $booking) }}" method="post" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="review-{{ $booking->id }}" class="form-label">Отзыв</label>
                            <textarea class="form-control" id="review-{{ $booking->id }}" name="review" rows="3"
                                      maxlength="2000" required>{{ $booking->review }}</textarea>
                        </div>
                        <button class="btn btn-outline-success"
                                type="submit">{{ $booking->review ? 'Обновить отзыв' : 'Оставить отзыв' }}</button>
                    </form>
                @elseif($booking->review)
                    <p class="mt-3 mb-0"><strong>Отзыв:</strong> {{ $booking->review }}</p>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">У вас пока нет заявок.</div>
    @endforelse
    {{ $bookings->links() }}
@endsection
