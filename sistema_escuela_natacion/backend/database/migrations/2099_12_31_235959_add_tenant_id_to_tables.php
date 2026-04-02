<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Agregar tenant_id a todas las tablas principales
        Schema::table('alumnos', function (Blueprint $table) {
            if (!Schema::hasColumn('alumnos', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('profesores', function (Blueprint $table) {
            if (!Schema::hasColumn('profesores', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('ayudantes', function (Blueprint $table) {
            if (!Schema::hasColumn('ayudantes', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('modulos', function (Blueprint $table) {
            if (!Schema::hasColumn('modulos', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('horarios', function (Blueprint $table) {
            if (!Schema::hasColumn('horarios', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('inscripciones', function (Blueprint $table) {
            if (!Schema::hasColumn('inscripciones', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('asistencias', function (Blueprint $table) {
            if (!Schema::hasColumn('asistencias', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('pagos', function (Blueprint $table) {
            if (!Schema::hasColumn('pagos', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('alertas', function (Blueprint $table) {
            if (!Schema::hasColumn('alertas', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });

        Schema::table('auditoria', function (Blueprint $table) {
            if (!Schema::hasColumn('auditoria', 'tenant_id')) {
                $table->foreignId('tenant_id')->after('id')->constrained('tenants')->cascadeOnDelete();
                $table->index(['tenant_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('profesores', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('ayudantes', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('modulos', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('horarios', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('inscripciones', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('asistencias', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('pagos', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('alertas', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('auditoria', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn('tenant_id');
        });
    }
};
