<x-layouts.admin>

    <h1 class="mb-4">Додати бронювання сауни</h1>

    <form action="{{ route('admin.sauna-bookings.store') }}" method="POST">

    @csrf

    <div class="mb-4">
        
        <div class="mb-3">
            <label for="bookingSearch" class="form-label booking-filter-label">
                Пошук бронювань
            </label>

            <input
                type="text"
                name="search"
                class="form-control"
                id="booking-search"
                placeholder="Ім'я, Прізвища, телефон або email..."
            >                
        </div>        

        <div class="mb-3">
            <label for="booking_id" class="form-label">
                Оберіть бронювання
            </label>

            <select name="booking_id" id="booking_id" class="form-select">
                <option value="">Спочатку знайдіть бронювання</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="booking_date" class="form-label">
                Дата відвідування сауни
            </label>

            <input
                type="text"
                name="booking_date"
                id="booking_date"
                class="form-control"
                placeholder="Оберіть дату"
                autocomplete="off"
            >
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="start_time" class="form-label">
                    Час початку
                </label>

                <select
                    name="start_time"
                    id="start_time"
                    class="form-select"
                    required
                >
                    <option value="">Оберіть час</option>
                    <option value="10:00">10:00</option>
                    <option value="11:00">11:00</option>
                    <option value="12:00">12:00</option>
                    <option value="13:00">13:00</option>
                    <option value="14:00">14:00</option>
                    <option value="15:00">15:00</option>
                    <option value="16:00">16:00</option>
                    <option value="17:00">17:00</option>
                    <option value="18:00">18:00</option>
                    <option value="19:00">19:00</option>
                    <option value="20:00">20:00</option>
                    <option value="21:00">21:00</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="end_time" class="form-label">
                    Час завершення
                </label>

                <select
                    name="end_time"
                    id="end_time"
                    class="form-select"
                    required
                >
                    <option value="">Оберіть час</option>                    
                    <option value="11:00">11:00</option>
                    <option value="12:00">12:00</option>
                    <option value="13:00">13:00</option>
                    <option value="14:00">14:00</option>
                    <option value="15:00">15:00</option>
                    <option value="16:00">16:00</option>
                    <option value="17:00">17:00</option>
                    <option value="18:00">18:00</option>
                    <option value="19:00">19:00</option>
                    <option value="20:00">20:00</option>
                    <option value="21:00">21:00</option>
                    <option value="22:00">22:00</option>
                </select>
            </div>
        </div>

        <script type="text/javascript">		
				
		$(document).ready(function () {

            var path = "{{ route('admin.sauna-bookings.search') }}";
            
            $("#booking_date").datepicker({
                dateFormat: "yy-mm-dd",
                minDate: 0,

                beforeShow: function() {
                    return $("#booking_id").val() !== "";
                },

                onSelect: function() {
                    $(this).trigger("change");
                }
            });
            
            $("#booking-search").autocomplete({
                minLength: 2,

                source: function(request, response) {

                    $.ajax({
                        url: path,
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function(data) {
                            response(data);
                        }
                    });

                },

                select: function(event, ui) {

                    $("#booking_id").append(
                        $("<option>", {
                            value: ui.item.id,
                            text: ui.item.label
                        })
                    );

                    $("#booking_id").val(ui.item.id);

                    var arrivalDate = new Date(ui.item.arrival_date);
                    var departureDate = new Date(ui.item.departure_date);

                    arrivalDate = $.datepicker.formatDate('yy-mm-dd', arrivalDate);
                    departureDate = $.datepicker.formatDate('yy-mm-dd', departureDate);

                    $("#booking_date").val("");

                    var today = new Date();

                    var minDate = new Date(arrivalDate);

                    if (minDate < today) {
                        minDate = today;
                    }

                    $("#booking_date").datepicker("option", {
                        minDate: minDate,
                        maxDate: departureDate
                    });

                    return false;
                },

                close: function() {
                    $("#booking-search").val("");
                }

            });

            $("#booking-search").on("input", function() {

                $("#booking_id").empty().append(
                    '<option value="">Спочатку знайдіть бронювання</option>'
                );

                $("#booking_date").val("");

            });

            $("#start_time").on("change", function() {

                updateEndOptions();

            });

            // новый код

            var availabilityPath = "{{ route('admin.sauna-bookings.availability') }}";

            var occupiedIntervals = [];

            // функция, которая будет обновлять доступность времени начала:

            function updateStartOptions() {

            $("#start_time option").each(function() {

                    var startTime = $(this).val();

                    if (startTime === "") {
                        return;
                    }

                    var occupied = occupiedIntervals.some(function(booking) {

                        return startTime >= booking.start_time &&
                            startTime < booking.end_time;

                    });

                    $(this).prop("disabled", occupied);

                });

            }

            // функция, которая будет проверять доступность времени завершения:

            function updateEndOptions() {

            var startTime = $("#start_time").val();

        $("#end_time option").each(function() {

                    var endTime = $(this).val();

                    if (endTime === "") {
                        return;
                    }

                    var unavailable = false;

                    if (startTime !== "") {

                        if (endTime <= startTime) {
                            unavailable = true;
                        }

                        occupiedIntervals.forEach(function(booking) {

                            if (
                                startTime < booking.end_time &&
                                endTime > booking.start_time
                            ) {
                                unavailable = true;
                            }

                        });

                    }

                    $(this).prop("disabled", unavailable);

                });

                $("#end_time").val("");

            }

        // обработчик изменения даты:

        $("#booking_date").on("change", function() {

            var bookingDate = $(this).val();

            $("#start_time").val("");
            $("#end_time").val("");

            occupiedIntervals = [];

            if (bookingDate === "") {
                updateStartOptions();
                updateEndOptions();
                return;
            }

            $.ajax({

                url: availabilityPath,

                dataType: "json",

                data: {
                    booking_date: bookingDate
                },

                success: function(data) {                    

                    occupiedIntervals = data.map(function(booking) {
                        return {
                            start_time: booking.start_time.substring(0, 5),
                            end_time: booking.end_time.substring(0, 5)
                        };
                    });

                    updateStartOptions();
                    updateEndOptions();

                }

            });

        });

        // 

        });                    
  
		</script>
    </div>
    <button type="submit" class="btn btn-primary">
        Зберегти бронювання
    </button>
    </form>        

</x-layouts.admin>