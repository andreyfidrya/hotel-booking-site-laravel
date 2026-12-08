<x-layouts.admin>

    <link rel="stylesheet" href="{{ asset('css/admin-custom.css') }}">
    
    <h1 class="mb-4">Всі бронювания</h1>

    <a href="{{ route('admin.bookings.create') }}" 
       class="btn btn-success mb-4">
        Додати бронювання
    </a>
    
    <div class="mb-4">

        <h2 class="mb-3">Фільтрація бронювань</h2>
        
        <div class="mb-3">
            <label for="bookingSearch" class="form-label booking-filter-label">
                Пошук бронювань
            </label>

            <input
                type="text"
                class="form-control"
                id="bookingSearch"
                placeholder="Ім'я, Прізвища, телефон або email..."
            >
        </div>        

        <h3 class="mb-3">Фільтри</h3>

        <form method="GET" action="">

            <div class="mb-3">
                <label for="bookingHouse" class="form-label booking-filter-label">
                    Будинок
                </label>

                <select
                    name="booking_house"
                    id="bookingHouse"
                    class="form-select booking-filter-select"
                >
                    <option value="">Всі будинки</option>

                    @foreach($houses as $house)
                        <option value="{{ $house->id }}"
                            {{ request('booking_house') == $house->id ? 'selected' : '' }}>
                            {{ $house->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="row mb-3">

                <div class="col-md-6">
                    <label for="arrivalDate" class="form-label booking-filter-label">
                        Дата заїзду
                    </label>

                    <input
                        type="text"
                        name="arrival_date"
                        id="arrivalDate"
                        class="form-control booking-filter-date"
                        placeholder="Від"
                    >
                </div>

                <div class="col-md-6">
                    <label for="departureDate" class="form-label booking-filter-label">
                        Дата выїзду
                    </label>

                    <input
                        type="text"
                        name="departure_date"
                        id="departureDate"
                        class="form-control booking-filter-date"
                        placeholder="До"
                    >
                </div>

            </div>

            <div class="mb-3">
                <label for="bookingStatus" class="form-label booking-filter-label">
                    Статус бронювання
                </label>

                <select
                    name="booking_status"
                    id="bookingStatus"
                    class="form-select booking-filter-select"
                >
                    <option value="">Всі статуси</option>

                    @foreach($statuses as $status)
                        <option value="{{ $status }}"
                            {{ request('booking_status') == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                   
                </select>
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-info">
                    Застосувати фильтри
                </button>

                <a href="{{ route('admin.bookings.index') }}"
                class="btn btn-secondary">
                    Скинути фільтри
                </a>

            </div>

        </form>

    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="width: 10%; text-align: center;">Домик</th>
                <th style="width: 20%; text-align: center;">Гость</th>
                <th style="width: 10%; text-align: center;">Телефон</th>
                <th style="width: 10%; text-align: center;">Почта</th>
                <th style="width: 10%; text-align: center;">Заезд</th>
                <th style="width: 10%; text-align: center;">Выезд</th>
                <th style="width: 5%; text-align: center;">Взрослые</th>
                <th style="width: 5%; text-align: center;">Дети</th>
                <th style="width: 5%; text-align: center;">Животные</th>
                <th style="width: 5%; text-align: center;">Сумма</th>
                <th style="width: 5%; text-align: center;">Статус</th>
                <th style="width: 10%; text-align: center;">Действия</th>
            </tr>
        </thead>
        <tbody>
               @foreach($bookings as $booking)           
                
                <tr>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->house->name}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->full_name}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->phone}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->email}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->arrival_date->format('Y-m-d')}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->departure_date->format('Y-m-d')}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->adults}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->children}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->pets}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->amount}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->status}}</td>
                    <td style="text-align: center; vertical-align: middle;">
                        <a href="{{ route('admin.bookings.show', [ $booking->id ]) }}" type="button" class="btn btn-sm btn-success w-100 mb-2 house-calendar">
                            Просмотр
                        </a>
                        <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-sm btn-primary w-100 mb-2">
                            Редактирование
                        </a>
                        <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <button 
                                type="submit" 
                                class="btn btn-sm btn-danger w-100"
                                onclick="return confirm('Вы действительно хотите отменить бронирование?')">
                                Отмена
                            </button>
                        </form> 
                    </td>                                  
                </tr>                

                <tr>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->house->name}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->full_name}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->phone}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->email}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->arrival_date->format('Y-m-d')}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->departure_date->format('Y-m-d')}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->adults}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->children}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->pets}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->amount}}</td>
                    <td style="text-align: center; vertical-align: middle;">{{$booking->status}}</td>
                    <td style="text-align: center; vertical-align: middle;">
                        <a href="{{ route('admin.bookings.show', [ $booking->id ]) }}" type="button" class="btn btn-sm btn-success w-100 mb-2 house-calendar">
                            Просмотр
                        </a>
                        <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-sm btn-primary w-100 mb-2">
                            Редактирование
                        </a>
                        <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <button 
                                type="submit" 
                                class="btn btn-sm btn-danger w-100"
                                onclick="return confirm('Вы действительно хотите отменить бронирование?')">
                                Отмена
                            </button>
                        </form> 
                    </td>                                  
                </tr>                

                @endforeach             
        </tbody>        
    </table>
</x-layouts.admin>

<script>
$(document).ready(function () {
    $('#arrivalDate').datepicker({
        autoclose: true,
        startDate: '+1d',
        orientation: 'bottom'
    });
    $('#departureDate').datepicker({
        autoclose: true,
        startDate: '+2d',
        orientation: 'bottom'
    });
});
</script>
