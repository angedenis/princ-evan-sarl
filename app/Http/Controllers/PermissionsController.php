<?php

namespace App\Http\Controllers;

use App\Models\All_model;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Http\Requests\PermissionsRequest ;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;


class PermissionsController extends Controller
{

    public function store(Request $request)
    {
        $all_model = new All_model();
        $addPermissionName = $request->input('addPermissionName');
        $addPermissionLabel = $request->input('addPermissionLabel');

        $data = array(
            'name' => $addPermissionName,
            'label' => $addPermissionName,
            'description' => $addPermissionLabel
        );
        $all_model->add_ligne('permissions', $data);
    }

     //----------- Update Role --------------\\

     public function update(Request $request)
    {
        $request_data = $request->all();

        $all_model = new All_model();

        $editPermissionName = $request_data['editPermissionName'];
        $editPermissionLabel = $request_data['editPermissionLabel'];

        $data = array(
            'name' => $editPermissionName,
            'label' => $editPermissionName,
            'description' => $editPermissionLabel
        );

        $all_model->update_ligne('permissions', $data, 'id', $request_data['editPermissionId']);
    }

     //----------- Delete Role --------------\\

     public function destroy(Request $request, $id)
     {
         Role::whereId($id)->update([
             'deleted_at' => Carbon::now(),
         ]);

         return back()->withSuccess(__('Role successfully deleted.'));
     }

}
