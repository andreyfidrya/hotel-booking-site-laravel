<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sauna_bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->restrictOnDelete();

            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->decimal('amount', 10, 2)->default(0);

            $table->enum('status', [
                'неоплаченный',
                'оплачен',
                'отменен'
            ])->default('неоплаченный');

            $table->timestamps();
           
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sauna_bookings');
    }
};
