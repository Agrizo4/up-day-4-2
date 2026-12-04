@php use App\Models\Booking; @endphp
@extends('layouts.app')
@section('title', 'Панель администратора')

@section('content')
    <h1 class="mb-3">Панель администратора</h1>
    <h2 class="mb-3">Все заявки</h2>
    @if($bookings->isEmpty())
        <div class="alert alert-info">Заявок пока нет.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">Пользователь</th>
                    <th scope="col">Помещение</th>
                    <th scope="col">Дата начала</th>
                    <th scope="col">Оплата</th>
                    <th scope="col">Статус</th>
                    <th scope="col">Отзыв</th>
                </tr>
                </thead>
                <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <th scope="row">{{ $booking->id }}</th>
                        <td>
                            {{ $booking->user->name }}
                            <div class="small">{{ $booking->user->login }}</div>
                            <div class="small">{{ $booking->user->phone }}</div>
                            <div class="small">{{ $booking->user->email }}</div>
                        </td>
                        <td>{{ $booking->room->name }}</td>
                        <td>{{ $booking->starts_at->format('d.m.Y H:i') }}</td>
                        <td>{{ $booking->payment_method }}</td>
                        <td>
                            <x-status :status="$booking->status"/>
                            <form action="{{ route('admin.update', $booking) }}" method="post" class="mt-2">
                                @csrf
                                @method('PATCH')
                                <select class="form-select form-select-sm mb-2" name="status"
                                        aria-label="Статус заявки {{ $booking->id }}" required>
                                    @foreach(Booking::STATUSES as $status)
                                        <option
                                            value="{{ $status }}" @selected($booking->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-success btn-sm" type="submit">Сохранить</button>
                            </form>
                        </td>
                        <td class="text-break">{{ $booking->review ?? '—' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $bookings->links() }}
    @endif
@endsection
