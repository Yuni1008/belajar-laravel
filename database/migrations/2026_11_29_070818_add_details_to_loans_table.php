
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('book_id')
                  ->constrained('books')
                  ->restrictOnDelete();

            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_kembali')->nullable();

            $table->string('status')->default('dipinjam');

        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {

            $table->dropForeign(['user_id']);
            $table->dropForeign(['book_id']);

            $table->dropColumn([
                'user_id',
                'book_id',
                'tanggal_pinjam',
                'tanggal_jatuh_tempo',
                'tanggal_kembali',
                'status',
            ]);

        });
    }
};
