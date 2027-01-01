<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A free-text note on each invoice line, printed under its description:
 * serial numbers, batch numbers, warranty terms and the like.
 */
class AddNoteToInvoiceItems extends Migration
{
    public function up()
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->text('note')->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn('note');
        });
    }
}
