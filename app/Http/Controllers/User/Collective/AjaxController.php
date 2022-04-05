<?php

namespace App\Http\Controllers\User\Collective;

use App\CustomClass\MyResponseClass;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AjaxController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->reqType;

        switch ($type) {

            case 'general-status-update' :

                $edit = DB::table($request->table)->where('id', $request->id)->update(['status' => $request->status]);
                if ($edit) {
                    return MyResponseClass::success("");
                } else {
                    return MyResponseClass::error([""]);
                }

                break;
        }
    }
}
