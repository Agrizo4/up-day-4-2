@php use App\Models\Booking; @endphp
@extends('layouts.app')
@section('title', 'Оформление заявки')

@section('content')
    <h1 class="mb-3">Оформление заявки</h1>
    <h2 class="mb-3">Помещения</h2>
    <div class="row">
        <div class="col-12 col-lg-6">
            <form action="{{ route('bookings.store') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="room_id" class="form-label">Помещение</label>
                    <select class="form-select @error('room_id') is-invalid @enderror" id="room_id" name="room_id"
                            required>
                        <option value="">Выберите помещение</option>
                        @foreach($rooms as $room)
                            <option
                                value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-input name="starts_at" label="Дата и время начала конференции" type="datetime-local" required/>
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Способ оплаты</label>
                    <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method"
                            name="payment_method" required>
                        <option value="">Выберите способ оплаты</option>
                        @foreach(Booking::PAYMENTS as $payment)
                            <option
                                value="{{ $payment }}" @selected(old('payment_method') === $payment)>{{ $payment }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-success" type="submit">Отправить заявку</button>
                <a class="btn btn-secondary" href="{{ route('bookings.index') }}">Отмена</a>
            </form>
        </div>
    </div>
@endsection
