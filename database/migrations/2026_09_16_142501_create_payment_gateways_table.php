<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();     // manual | razorpay | paypal
            $table->string('name');
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(false);
            $table->text('config')->nullable();   // encrypted JSON — api keys / qr / note
            $table->timestamps();
        });

        // ── Seed the 3 default gateways ──
        DB::table('payment_gateways')->insert([
            [
                'key'        => 'manual',
                'name'       => 'Manual Payment (QR / Bank)',
                'icon'       => 'ti ti-qrcode',
                'is_active'  => true,
                'config'     => Crypt::encryptString(json_encode([
                    'qr_code'       => null,
                    'contact_image' => null,
                    'note'          => null,
                ])),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'razorpay',
                'name'       => 'Razorpay',
                'icon'       => 'ti ti-credit-card',
                'is_active'  => false,
                'config'     => Crypt::encryptString(json_encode([
                    'key_id'     => null,
                    'key_secret' => null,
                    'mode'       => 'test',
                ])),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'paypal',
                'name'       => 'PayPal',
                'icon'       => 'ti ti-brand-paypal',
                'is_active'  => false,
                'config'     => Crypt::encryptString(json_encode([
                    'client_id'     => null,
                    'client_secret' => null,
                    'mode'          => 'sandbox',
                ])),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
