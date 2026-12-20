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

        <script type="text/javascript">				
				
		$(document).ready(function () {

            var path = "{{ route('admin.sauna-bookings.search') }}";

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
                            text: ui.item.label,
                            selected: true
                        })
                    );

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

                });

            });
  
		</script>
    </div>

</x-layouts.admin>