<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_member_designations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_member_id')->constrained('project_members')->onDelete('cascade');
            $table->foreignId('project_designation_id')->constrained('project_designations')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['project_member_id', 'project_designation_id'], 'pmd_member_designation_unique');
        });

        if (Schema::hasColumn('project_members', 'designation_id')) {
            $validIds = DB::table('project_designations')->pluck('id')->toArray();
            $members = DB::table('project_members')
                ->whereNotNull('designation_id')
                ->whereIn('designation_id', $validIds)
                ->get(['id', 'designation_id']);

            foreach ($members as $member) {
                DB::table('project_member_designations')->insert([
                    'project_member_id'      => $member->id,
                    'project_designation_id' => $member->designation_id,
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ]);
            }

            Schema::table('project_members', function (Blueprint $table) {
                $table->dropForeign(['designation_id']);
                $table->dropColumn('designation_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('project_members', function (Blueprint $table) {
            $table->foreignId('designation_id')->nullable()->constrained('project_designations')->onDelete('set null');
        });

        $rows = DB::table('project_member_designations')
            ->orderBy('project_member_id')
            ->get(['project_member_id', 'project_designation_id']);

        $seen = [];
        foreach ($rows as $row) {
            if (!in_array($row->project_member_id, $seen)) {
                DB::table('project_members')
                    ->where('id', $row->project_member_id)
                    ->update(['designation_id' => $row->project_designation_id]);
                $seen[] = $row->project_member_id;
            }
        }

        Schema::dropIfExists('project_member_designations');
    }
};
