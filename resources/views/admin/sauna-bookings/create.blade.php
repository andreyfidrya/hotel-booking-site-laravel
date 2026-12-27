<x-layouts.admin>

    <h1 class="mb-4">Додати бронювання сауни</h1>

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

                <input
                    type="time"
                    name="start_time"
                    id="start_time"
                    class="form-control"
                    step="3600"
                >
            </div>

            <div class="col-md-6 mb-3">
                <label for="end_time" class="form-label">
                    Час завершення
                </label>

                <input
                    type="time"
                    name="end_time"
                    id="end_time"
                    class="form-control"
                    step="3600"
                >
            </div>

        <script type="text/javascript">		
				
		$(document).ready(function () {

            var path = "{{ route('admin.sauna-bookings.search') }}";
            
            $("#booking_date").datepicker({
                dateFormat: "yy-mm-dd",
                minDate: 0,
                beforeShow: function() {
                    return $("#booking_id").val() !== "";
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

        });                    
  
		</script>
    </div>        

</x-layouts.admin>