<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DemoController
{
    public function switchUser(Request $request, string $alias)
    {
        abort_unless(config('community.demo') && in_array($request->ip(), ['127.0.0.1','::1'], true), 404);
        $account = config('community.accounts')[$alias] ?? abort(404);
        $user = User::whereEmail($alias.'@nest.test')->whereRole($account[1])->firstOrFail();
        abort_unless(Hash::check('NestDemo!470', $user->password), 403, 'Use normal login for a modified account.');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Auth::login($user);
        return redirect('/')->with('status', 'Signed in as '.$user->name.' · '.$account[2]);
    }
}
