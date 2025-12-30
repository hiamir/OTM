<?php
        
        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;
        
        return new class extends Migration{
                /**
                 * Run the migrations.
                 */
	        public function up(): void
	        {
		        Schema::create('admins', function (Blueprint $table) {
			        $table->ulid('id')->unique()->primary();
			        $table->unsignedBigInteger('identifier')->unique();
			        $table->foreignId('honorific_id')->nullable()->default(2)->constrained('honorifics')->onDelete('cascade');
			        $table->string('user_name');
			        $table->string('first_name');
			        $table->string('last_name');
			        $table->string('email')->unique();
			        $table->string('password');
			        $table->string('avatar_url')->nullable();
			        $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
			        $table->foreignId('state_id')->nullable()->constrained('states')->onDelete('cascade');
			        $table->foreignId('city_id')->nullable()->constrained('cities')->onDelete('cascade');
			        $table->timestamp('email_verified_at')->nullable();


			        $table->rememberToken();
			        $table->timestamps();
			        $table->softDeletes();
		        }
		        );
	        }


	        /**
	         * Reverse the migrations.
	         */
	        public function down(): void
	        {
		        Schema::dropIfExists('admins');
	        }
        };
