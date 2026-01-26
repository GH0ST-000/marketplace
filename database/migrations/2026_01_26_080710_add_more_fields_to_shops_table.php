<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('slug');
            $table->string('cover_image')->nullable()->after('logo');
            $table->string('email')->nullable()->after('phone');
            $table->text('address')->nullable()->after('email');
            $table->string('city')->nullable()->after('address');
            $table->string('website')->nullable()->after('instagram_handle');
            $table->string('facebook')->nullable()->after('website');
            $table->string('whatsapp')->nullable()->after('facebook');
            $table->text('business_hours')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn([
                'logo',
                'cover_image',
                'email',
                'address',
                'city',
                'website',
                'facebook',
                'whatsapp',
                'business_hours',
            ]);
        });
    }
};
