<?php

namespace App\Http\Controllers\Competitions;

use App\Helpers\TypedRouting;
use App\Http\Controllers\Controller;
use App\Models\Competitions\CompetitionRestriction;
use App\Models\Competitions\CompetitionRestrictionGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

#[TypedRouting]
class CompetitionRestrictionController extends Controller
{

    public function __construct()
    {
        $this->permission(['index', 'create', 'edit', 'delete', 'restore'], 'CompetitionAdmin');
    }

    public function getIndex(): View
    {
        $groups = CompetitionRestrictionGroup::with(['restrictions'])->get();
        return view('competitions/restriction/index', [
            'groups' => $groups
        ]);
    }

    public function getCreate(int|null $group_id = null): View
    {
        return view('competitions/restriction/create', [
            'group_id' => $group_id
        ]);
    }

    public function postCreate(Request $request): RedirectResponse
    {
        $this->validate($request, [
            'group_id' => ['required', 'integer'],
            'content_text' => ['required', 'max:1000']
        ]);
        CompetitionRestriction::Create([
            'group_id' => $request->integer('group_id'),
            'content_text' => $request->input('content_text'),
            'content_html' => bbcode($request->input('content_text'))
        ]);
        return redirect('competition-restriction/index');
    }

    public function getEdit(int $id): View
    {
        $restriction = CompetitionRestriction::findOrFail($id);
        return view('competitions/restriction/edit', [
            'restriction' => $restriction
        ]);
    }

    public function postEdit(Request $request): RedirectResponse
    {
        $this->validate($request, [
            'id' => ['required', 'integer'],
            'group_id' => ['required', 'integer'],
            'content_text' => ['required', 'max:1000']
        ]);
        $id = $request->integer('id');
        $restriction = CompetitionRestriction::findOrFail($id);
        $restriction->update([
            'group_id' => $request->integer('group_id'),
            'content_text' => $request->input('content_text'),
            'content_html' => bbcode($request->input('content_text'))
        ]);
        return redirect('competition-restriction/index');
    }

    public function getDelete(int $id): View
    {
        $restriction = CompetitionRestriction::findOrFail($id);
        return view('competitions/restriction/delete', [
            'restriction' => $restriction
        ]);
    }

    public function postDelete(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        $restriction = CompetitionRestriction::findOrFail($id);
        $restriction->delete();
        return redirect('competition-restriction/index');
    }
}
