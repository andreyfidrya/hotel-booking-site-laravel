<x-layouts.admin>

    <h1 class="mb-4">Додати бронювання сауни</h1>

    <div class="mb-4">
        <form action="" method="GET" class="search nav-form">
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
        </form>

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
                    $("#search").val(ui.item.value);
                    return false;
                }

            });

        });
  
		</script>
    </div>

</x-layouts.admin>