<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The same free-text line note invoices have, on quotation and proforma
 * invoice lines. It carries into the invoice when they are converted.
 */
class AddNoteToQuotationAndProformaItems extends Migration
{
    public function up()
    {
        foreach (['quotation_items', 'proforma_invoice_items'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->text('note')->nullable()->after('description');
            });
        }
    }

    public function down()
    {
        foreach (['quotation_items', 'proforma_invoice_items'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropColumn('note');
            });
        }
    }
}
