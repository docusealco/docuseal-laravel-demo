<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('docuseal_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->index()->constrained();
            $table->string('name');
            $table->unsignedBigInteger('docuseal_id')->unique();
            $table->string('slug')->unique();
            $table->string('external_id')->unique();
            $table->boolean('reusable')->default(true);
            $table->json('roles');
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        Schema::create('docuseal_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->index()->constrained();
            $table->foreignId('docuseal_template_id')->index()->constrained();
            $table->unsignedBigInteger('docuseal_id')->unique();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });

        Schema::create('docuseal_submitters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docuseal_submission_id')->index()->constrained();
            $table->unsignedBigInteger('docuseal_id')->unique();
            $table->string('slug')->unique();
            $table->string('external_id')->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('role')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('declined_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->index()->constrained();
            $table->foreignId('docuseal_template_id')->nullable()->index()->constrained();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('kind');
            $table->date('starts_on');
            $table->text('description')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        Schema::create('attendees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->index()->constrained();
            $table->foreignId('event_id')->index()->constrained();
            $table->foreignId('docuseal_submitter_id')->unique()->constrained();
            $table->string('name');
            $table->string('email');
            $table->timestamps();

            $table->unique(['event_id', 'email']);
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->index()->constrained();
            $table->foreignId('docuseal_template_id')->index()->constrained();
            $table->foreignId('docuseal_submission_id')->nullable()->unique()->constrained();
            $table->foreignId('attendee_id')->nullable()->unique()->constrained();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('attendees');
        Schema::dropIfExists('events');
        Schema::dropIfExists('docuseal_submitters');
        Schema::dropIfExists('docuseal_submissions');
        Schema::dropIfExists('docuseal_templates');
        Schema::dropIfExists('accounts');
    }
};
