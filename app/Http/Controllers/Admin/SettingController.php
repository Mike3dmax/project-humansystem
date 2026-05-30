<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AjaxResponse;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    use AjaxResponse;
    public function index()
    {
        $settings = Setting::all();
        $groups = DB::table('settings')
            ->select('group')
            ->distinct()
            ->orderBy('group')
            ->get()
            ->all();

        return view('admin.settings.index', compact('settings', 'groups'));
    }

    public function update(Request $request)
    {
        $keys = $request->except('_token', '_method');

        foreach ($keys as $key => $value) {
            Setting::setValue($key, $value);
        }

        return $this->jsonOrRedirect($request, 'Settings updated successfully.');
    }
}
