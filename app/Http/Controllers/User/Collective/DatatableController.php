<?php

namespace App\Http\Controllers\User\Collective;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\User\Blog\Blog;
use App\Models\User\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SebastianBergmann\CodeCoverage\Report\Xml\Project;
use Yajra\DataTables\Facades\DataTables;


class DatatableController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->type;

        switch ($type) {

            case 'UM-Users' :
                $Users = User::whereHas('roles', function ($q) {
                    $q->where('slug', 'user');
                });

                return DataTables::eloquent($Users)
                    ->addColumn('deleteLink', function ($d) {
                        return route('users.destroy', $d->id);
                    })->addColumn('editLink', function ($d) {
                        return route('users.edit', $d->id);
                    })
                    ->toJson();
                break;




            case 'blog' :

                $blogs = Blog::where('user_id',Auth::id())->where('active',1);

                return DataTables::eloquent($blogs)
                    ->addColumn('showLink',function ($blog){
                    return route('user.blog.show', $blog->slug);
                })->addColumn('editLink',function ($blog){
                        return route('user.blog.edit', $blog->id);
                    })
                    ->toJson();

                break;

            case 'projects' :

                $projects = User\UserProject::where('user_id',Auth::id());

                return DataTables::eloquent($projects)
                    ->addColumn('showLink',function ($project){
                        return route('user.project.show', $project->id);
                    })->addColumn('editLink',function ($project){
                        return route('user.project.edit', $project->id);
                    })
                    ->toJson();

                break;


            case 'notes' :

                $notes = Note::where('user_id',Auth::id());
                return DataTables::eloquent($notes)

                    ->addColumn('created',function ($row){
                      return date('d-m-Y H:i',strtotime($row->created_at));

                    })->addColumn('showLink',function ($row){
                        return route('note.show',$row->id);

                    })->addColumn('editLink',function ($row){
                        return route('note.edit',$row->id);

                    })->addColumn('deleteLink',function ($row){
                       return route('note.destroy',$row->id);
                    })->toJson();

        }
    }
}
