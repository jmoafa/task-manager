
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // صاحب المهمة
            $table->string('title');                       // عنوان
            $table->text('description')->nullable();       // وصف
            $table->enum('status', ['Pending','InProgress','Completed'])->default('Pending'); // الحالة
            $table->enum('priority', ['Low','Medium','High'])->default('Medium');             // الأولوية
            $table->date('due_date')->nullable();          // تاريخ الاستحقاق
            $table->string('tags')->nullable();            // كلمات مفتاحية (comma-separated)
            $table->string('file_path')->nullable();       // مسار المرفق
            $table->softDeletes();                         // حذف جزئي (سلة محذوفات)
            $table->timestamps();                          // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
