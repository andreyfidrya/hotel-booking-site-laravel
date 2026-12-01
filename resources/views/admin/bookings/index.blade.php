<x-layouts.admin>
    <h1 class="mb-4">Всі бронювания</h1>

    <a href="{{ route('admin.bookings.create') }}" 
       class="btn btn-success mb-4">
        Додати бронювання
    </a>

    <form method="get" action="" class="d-flex align-items-center gap-2 mb-4">

        <select name="booking_houses"
                id="booking_houses"
                class="form-select"
                style="width: 230px;">
        <option value="all_booking_houses">Всі будинки</option>
        @foreach($houses as $house)
            @if(isset($_GET['booking_houses']))            
            <option value="{{ $house->name }}" {{ (  $_GET['booking_houses'] == $house->name ) ? 'selected' : ''}}>{{ $house->name }}</option>
            @else
            <option value="{{ $house->name }}">{{ $house->name }}</option>
            @endif
        @endforeach
        </select>

        <select name="booking_statuses"
                id="booking_statuses"
                class="form-select"
                style="width: 170px;">
        <option value="all_booking_statuses">Всі статуси</option>
        @foreach($statuses as $status)
            @if(isset($_GET['booking_statuses']))
            <option value="{{ $status }}" {{ (  $_GET['booking_statuses'] == $status ) ? 'selected' : ''}}>{{ $status }}</option>
            @else
            <option value="{{ $status }}">{{ $status }}</option>
            @endif
        @endforeach
        </select>

        <button type="submit"
                class="btn btn-info"
                name="apply_filter">
            Застосувати фільтри
        </button>

        <button type="submit"
                class="btn btn-info"
                name="empty-filters">
            Скинути фільтри
        </button>

    </form>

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
                
                @if(isset($_GET['booking_houses']) && $_GET['booking_houses'] == $booking->house->name && isset($_GET['apply_filter']) && isset($_GET['booking_houses']) && $_GET['booking_statuses'] == $booking->status && isset($_GET['apply_filter']))  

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

                @endif

                @if((isset($_GET['booking_houses']) && $_GET['booking_houses'] == 'all_booking_houses') && $_GET['booking_statuses'] == 'all_booking_statuses' || !isset($_GET['booking_houses']) || !isset($_GET['booking_statuses']) || 
                isset($_GET['booking_houses']) && isset($_GET['booking_statuses']) && $_GET['booking_houses'] == 'all_booking_houses' && $_GET['booking_statuses'] == $booking->status || !isset($_GET['booking_houses']) || !isset($_GET['booking_statuses']) ||
                isset($_GET['booking_houses']) && isset($_GET['booking_statuses']) && $_GET['booking_houses'] == $booking->house->name && $_GET['booking_statuses'] == 'all_booking_statuses' || !isset($_GET['booking_houses']) || !isset($_GET['booking_statuses']) 
                )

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

                @endif

                @endforeach             
        </tbody>        
    </table>
</x-layouts.admin>
