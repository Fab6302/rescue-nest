<?php
use App\Models\User;
use App\Support\DemoDirectory;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('rescue:demo', function () {
    if (!config('community.demo')) {
        $this->error('For local demonstration only. Enable NEST_DEMO in a dedicated local database.');
        return 1;
    }
    DB::transaction(fn () => DemoDirectory::seed());
    $this->info('Sample accounts and listings ready. Existing changes kept.');
});

Artisan::command('rescue:role {email} {role}', function () {
    $role = $this->argument('role');
    if (!in_array($role, ['member','rescuer','shop','moderator'], true)) {
        $this->error('Invalid role.'); return 1;
    }
    $user = User::whereEmail(strtolower($this->argument('email')))->firstOrFail();
    if ($role !== 'rescuer' && DB::table('entries')->where('kind','rescue')
        ->where('status','in_progress')->where('details->rescuer_id',$user->id)->exists()) {
        $this->error('Complete the rescue first.'); return 1;
    }
    $user->role = $role;
    $user->save();
    $this->info('Role saved.');
});
