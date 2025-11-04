public function up(): void
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->enum('status', ['pending', 'in progress', 'completed'])->default('pending');
        $table->date('due_date')->nullable();
        $table->timestamps();
    });
}
