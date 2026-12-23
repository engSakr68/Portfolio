<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Only adds columns, so every saved project, job, photo and CV is kept.
     */
    public function up(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->json('technologies')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
        });

        Schema::table('portfolio_experiences', function (Blueprint $table) {
            $table->string('employment_type')->nullable();
            $table->string('location')->nullable();
            $table->date('started_on')->nullable();
            $table->date('ended_on')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();
            $table->string('website')->nullable();
            $table->boolean('is_published')->default(true);
        });

        Schema::table('portfolio_profiles', function (Blueprint $table) {
            $table->string('previous_photo')->nullable();
            $table->string('previous_avatar')->nullable();
        });

        Schema::table('portfolio_cvs', function (Blueprint $table) {
            $table->unsignedInteger('size')->nullable();
        });

        Schema::table('admin_otp_codes', function (Blueprint $table) {
            $table->string('browser_hash', 64)->nullable();
        });

        $this->fillExperienceDetails();
    }

    public function down(): void
    {
        // The older version of the site shows the work arrangement from "context".
        DB::table('portfolio_experiences')
            ->whereNull('context')
            ->update(['context' => DB::raw('coalesce(location, employment_type)')]);

        Schema::table('admin_otp_codes', fn (Blueprint $table) => $table->dropColumn('browser_hash'));
        Schema::table('portfolio_cvs', fn (Blueprint $table) => $table->dropColumn('size'));
        Schema::table('portfolio_profiles', fn (Blueprint $table) => $table->dropColumn(['previous_photo', 'previous_avatar']));
        Schema::table('portfolio_projects', fn (Blueprint $table) => $table->dropColumn(['technologies', 'is_featured', 'is_published']));
        Schema::table('portfolio_experiences', fn (Blueprint $table) => $table->dropColumn([
            'employment_type', 'location', 'started_on', 'ended_on', 'is_current', 'description', 'website', 'is_published',
        ]));
    }

    /**
     * Read the dates out of periods such as "Oct 2019 – Feb 2023", and move the
     * work arrangement out of the free-text context into its own field.
     */
    private function fillExperienceDetails(): void
    {
        foreach (DB::table('portfolio_experiences')->get() as $job) {
            $details = match ($job->context) {
                'Remote', 'Hybrid', 'On-site' => ['location' => $job->context, 'context' => null],
                'Full-time', 'Part-time', 'Contract', 'Freelance', 'Internship' => ['employment_type' => $job->context, 'context' => null],
                default => [],
            };

            if (preg_match('/^([A-Z][a-z]{2} \d{4}) – ([A-Z][a-z]{2} \d{4}|Present)$/u', $job->period, $dates)) {
                $isCurrent = $dates[2] === 'Present';

                $details += [
                    'started_on' => Carbon::createFromFormat('!M Y', $dates[1])->toDateString(),
                    'ended_on' => $isCurrent ? null : Carbon::createFromFormat('!M Y', $dates[2])->toDateString(),
                    'is_current' => $isCurrent,
                ];
            }

            if ($details !== []) {
                DB::table('portfolio_experiences')->where('id', $job->id)->update($details);
            }
        }
    }
};
