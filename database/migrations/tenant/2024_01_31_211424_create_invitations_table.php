<?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;

        return new class extends Migration{
                /**
                 * Run the migrations.
                 */
                public function up()
                : void {
                        Schema::create(
                                'invitations', function (Blueprint $table) {
                                $table->id();
                                $table->string('email')->unique();
                                $table->string('code', 32)->unique()->nullable();
                                $table->uuid('role_id');
                                $table->boolean('accepted')->default(false);
                                $table->timestamp('accepted_at')->nullable();
                                $table->timestamps();

                                $table->foreign('role_id', 'invitations_fk0')->on('roles')->references('id')->onUpdate(
                                        'cascade'
                                )->onDelete('cascade');
                        }
                        );
                }


                /**
                 * Reverse the migrations.
                 */
                public function down()
                : void {
                        Schema::table(
                                'invitations', function (Blueprint $table) {
                                $table->dropForeign('invitations_fk0');
                        }
                        );
                        Schema::dropIfExists('invitations');
                }
        };
