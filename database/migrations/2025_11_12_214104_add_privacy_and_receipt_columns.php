<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPrivacyAndReceiptColumns extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'privacy_accepted_at')) {
                $table->timestamp('privacy_accepted_at')->nullable()->after('remember_token');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'receipt_path')) {
                // if qr_code_image exists this will place after it; otherwise it'll be appended
                $after = Schema::hasColumn('payments', 'qr_code_image') ? 'qr_code_image' : null;
                if ($after) {
                    $table->string('receipt_path')->nullable()->after($after);
                } else {
                    $table->string('receipt_path')->nullable();
                }
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'privacy_accepted_at')) {
                $table->dropColumn('privacy_accepted_at');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'receipt_path')) {
                $table->dropColumn('receipt_path');
            }
        });
    }
}