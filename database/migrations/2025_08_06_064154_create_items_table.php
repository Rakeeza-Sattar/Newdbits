
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('hs_code');
            $table->string('product_name');
            $table->text('product_description');
            $table->decimal('rate', 10, 2);
            $table->string('uom');
            $table->decimal('values_sale_excluding_st', 12, 2);
            $table->decimal('fixed_notified_value_or_retail_price', 12, 2);
            $table->decimal('sales_tax_applicable', 5, 2);
            $table->decimal('sales_tax_withheld_at_source', 5, 2);
            $table->decimal('extra_tax', 5, 2);
            $table->decimal('further_tax', 5, 2);
            $table->string('sro_schedule_no');
            $table->decimal('fedd_payable', 12, 2);
            $table->string('sro_item_serial_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
