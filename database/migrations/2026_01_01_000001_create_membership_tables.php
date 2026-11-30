<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('users',function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->timestamp('email_verified_at')->nullable();$t->string('password');$t->rememberToken();$t->timestamps();});
  Schema::create('membership_categories',function(Blueprint $t){$t->id();$t->string('name')->unique();$t->text('description')->nullable();$t->timestamps();});
  Schema::create('membership_levels',function(Blueprint $t){$t->id();$t->string('name')->unique();$t->decimal('fee',12,2);$t->unsignedInteger('validity_months');$t->text('benefits')->nullable();$t->timestamps();});
  Schema::create('members',function(Blueprint $t){$t->id();$t->string('membership_number')->unique();$t->string('first_name');$t->string('last_name');$t->string('email')->unique();$t->string('phone')->nullable();$t->text('address')->nullable();$t->foreignId('membership_category_id')->constrained()->restrictOnDelete();$t->foreignId('membership_level_id')->constrained()->restrictOnDelete();$t->enum('status',['Active','Inactive'])->default('Inactive');$t->date('expires_at')->nullable();$t->timestamps();});
  Schema::create('membership_transactions',function(Blueprint $t){$t->id();$t->string('reference_number')->unique();$t->foreignId('member_id')->constrained()->restrictOnDelete();$t->enum('type',['Application','Renewal']);$t->decimal('amount_due',12,2);$t->enum('status',['Pending','Paid','Approved','Expired','Cancelled'])->default('Pending');$t->timestamp('approved_at')->nullable();$t->date('starts_at')->nullable();$t->date('ends_at')->nullable();$t->timestamps();});
  Schema::create('payments',function(Blueprint $t){$t->id();$t->foreignId('membership_transaction_id')->constrained()->restrictOnDelete();$t->decimal('amount',12,2);$t->string('method');$t->date('payment_date');$t->text('notes')->nullable();$t->string('receipt_number')->unique();$t->timestamps();});
 }
 public function down():void {foreach(['payments','membership_transactions','members','membership_levels','membership_categories','users'] as $table)Schema::dropIfExists($table);}
};
