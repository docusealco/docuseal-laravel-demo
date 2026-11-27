<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Strings are `character varying` without a length and timestamps are `timestamp(6)`,
        // the same column types the Rails reference app creates.
        Schema::defaultStringLength(0);

        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('password_digest');
            $table->timestamp('created_at', 6);
            $table->timestamp('updated_at', 6);
        });

        $this->uniqueIndex('accounts', 'email');

        Schema::create('docuseal_templates', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('account_id')->index('index_docuseal_templates_on_account_id');
            $table->string('name');
            $table->integer('docuseal_id');
            $table->string('slug');
            $table->string('external_id');
            $table->boolean('reusable')->default(true);
            $table->text('roles')->default('[]');
            $table->timestamp('archived_at', 6)->nullable();
            $table->timestamp('created_at', 6);
            $table->timestamp('updated_at', 6);

            $table->foreign('account_id')->references('id')->on('accounts');
        });

        $this->uniqueIndex('docuseal_templates', 'docuseal_id');
        $this->uniqueIndex('docuseal_templates', 'slug');
        $this->uniqueIndex('docuseal_templates', 'external_id');

        Schema::create('docuseal_submissions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('account_id')->index('index_docuseal_submissions_on_account_id');
            $table->bigInteger('docuseal_template_id')->index('index_docuseal_submissions_on_docuseal_template_id');
            $table->integer('docuseal_id');
            $table->timestamp('completed_at', 6)->nullable();
            $table->timestamp('expired_at', 6)->nullable();
            $table->timestamp('created_at', 6);
            $table->timestamp('updated_at', 6);

            $table->foreign('account_id')->references('id')->on('accounts');
            $table->foreign('docuseal_template_id')->references('id')->on('docuseal_templates');
        });

        $this->uniqueIndex('docuseal_submissions', 'docuseal_id');

        Schema::create('docuseal_submitters', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('docuseal_submission_id')->index('index_docuseal_submitters_on_docuseal_submission_id');
            $table->integer('docuseal_id');
            $table->string('slug');
            $table->string('external_id');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('role')->nullable();
            $table->timestamp('opened_at', 6)->nullable();
            $table->timestamp('started_at', 6)->nullable();
            $table->timestamp('declined_at', 6)->nullable();
            $table->timestamp('completed_at', 6)->nullable();
            $table->timestamp('created_at', 6);
            $table->timestamp('updated_at', 6);

            $table->foreign('docuseal_submission_id')->references('id')->on('docuseal_submissions');
        });

        $this->uniqueIndex('docuseal_submitters', 'docuseal_id');
        $this->uniqueIndex('docuseal_submitters', 'slug');
        $this->uniqueIndex('docuseal_submitters', 'external_id');

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('account_id')->index('index_events_on_account_id');
            $table->bigInteger('docuseal_template_id')->nullable()->index('index_events_on_docuseal_template_id');
            $table->string('slug');
            $table->string('name');
            $table->string('kind');
            $table->date('starts_on');
            $table->text('description')->nullable();
            $table->timestamp('archived_at', 6)->nullable();
            $table->timestamp('created_at', 6);
            $table->timestamp('updated_at', 6);

            $table->foreign('account_id')->references('id')->on('accounts');
            $table->foreign('docuseal_template_id')->references('id')->on('docuseal_templates');
        });

        $this->uniqueIndex('events', 'slug');

        Schema::create('attendees', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('account_id')->index('index_attendees_on_account_id');
            $table->bigInteger('event_id')->index('index_attendees_on_event_id');
            $table->bigInteger('docuseal_submitter_id');
            $table->string('name');
            $table->string('email');
            $table->timestamp('created_at', 6);
            $table->timestamp('updated_at', 6);

            $table->foreign('account_id')->references('id')->on('accounts');
            $table->foreign('event_id')->references('id')->on('events');
            $table->foreign('docuseal_submitter_id')->references('id')->on('docuseal_submitters');
        });

        $this->uniqueIndex('attendees', 'docuseal_submitter_id');

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('account_id')->index('index_documents_on_account_id');
            $table->bigInteger('docuseal_template_id')->index('index_documents_on_docuseal_template_id');
            $table->bigInteger('docuseal_submission_id')->nullable();
            $table->bigInteger('attendee_id')->nullable();
            $table->timestamp('archived_at', 6)->nullable();
            $table->timestamp('created_at', 6);
            $table->timestamp('updated_at', 6);

            $table->foreign('account_id')->references('id')->on('accounts');
            $table->foreign('docuseal_template_id')->references('id')->on('docuseal_templates');
            $table->foreign('docuseal_submission_id')->references('id')->on('docuseal_submissions');
            $table->foreign('attendee_id')->references('id')->on('attendees');
        });

        $this->uniqueIndex('documents', 'docuseal_submission_id');
        $this->uniqueIndex('documents', 'attendee_id');
    }

    // A unique index, as in the Rails schema. Blueprint::unique() would add a table constraint instead.
    private function uniqueIndex(string $table, string $column): void
    {
        DB::statement("create unique index index_{$table}_on_{$column} on {$table} ({$column})");
    }

    public function down(): void
    {
        foreach (['documents', 'attendees', 'events', 'docuseal_submitters', 'docuseal_submissions', 'docuseal_templates', 'accounts'] as $table) {
            Schema::drop($table);
        }
    }
};
