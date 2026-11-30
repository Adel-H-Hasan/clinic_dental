<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasIndex('medical_notes', 'medical_notes_appointment_id_unique', 'unique')) {
            return;
        }

        // MySQL requires a supporting index for the appointment foreign key.
        if (! Schema::hasIndex('medical_notes', 'medical_notes_appointment_id_index')) {
            Schema::table('medical_notes', function (Blueprint $table) {
                $table->index('appointment_id');
            });
        }

        Schema::table('medical_notes', function (Blueprint $table) {
            $table->dropUnique('medical_notes_appointment_id_unique');
        });
    }

    public function down(): void
    {
        // The current creation migration allows multiple notes per appointment.
        // Restoring the old constraint could reject existing notes.
    }
};
