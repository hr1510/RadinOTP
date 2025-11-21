<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Schema;

class CreateSubscriptionNotificationsTable extends Migration
{
    public function up()
    {
        Schema::create('subscription_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained()->onDelete('cascade');
            $table->string('notification');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('subscription_notifications');
    }
}