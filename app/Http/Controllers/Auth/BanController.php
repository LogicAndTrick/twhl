<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\TypedRouting;
use App\Http\Controllers\Controller;
use Auth;
use Request;
use Carbon\Carbon;
use App\Models\Accounts\Ban;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

#[TypedRouting]
class BanController extends Controller
{
    public function __construct()
    {
        $this->anonymous(['index']);
    }

    public function getIndex(): View|RedirectResponse
    {
        $id = !Auth::user() ? -1 : Auth::id();
        $ip = Request::ip();
        $now = Carbon::now();

        $activeBan = Ban::where('created_at', '<=', $now)
            ->whereRaw('(ends_at IS NULL OR ends_at >= ?)', [$now])
            ->whereRaw('(user_id = ? OR ip = ?)', [$id, $ip])
            ->first();

        if (!$activeBan) return redirect('/');
        return view('auth/banned', [
            'ban' => $activeBan
        ]);
    }
}
