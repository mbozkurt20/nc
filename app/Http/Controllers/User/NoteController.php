<?php

namespace App\Http\Controllers\User;

use App\CustomClass\MyResponseClass;
use App\Models\Note;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{

    public function index()
    {
       return view('user.notes.index');
    }

    public function create()
    {
        return view('Backend/User/todo');
    }

    public function store(Request $request)
    {
      $data = new Note();
      $data['user_id'] = Auth::id();
      $data['title'] = $request->title;
      $data['text'] = $request->text;
      $data['task'] = $request->task;
      $data['start_date'] = $request->start_date;
      $data['start_time'] = $request->start_time;

     if ($request->hasFile('file')){
        $file = $request->file('file');
        $fileName = time().rand(1000,9999).'.'.$file->extension();
        $file->move(storage_path('app/public/notes'),$fileName);
        $data['file'] = $fileName;
     }

     $data->save();
        if ($data) {
            return MyResponseClass::success(["Notunuz Başarıyla Eklendi."]);
        } else {
            return MyResponseClass::error(["İşlem sırasında bir hata meydana geldi, lütfen tekrar deneyiniz."]);
        }
    }


    public function show($id)
    {
        $note = Note::find($id);
        return view('user.notes.show',compact('note'));
    }

    public function edit($id)
    {
        $note = Note::find($id);
        $note->editLink = route('note.update', $note->id);
        return $note->toJson();
    }

    public function update(Request $request, $id)
    {
        $data = Note::find($id);
        $data['user_id'] = Auth::id();
        $data['title'] = $request->title;
        $data['text'] = $request->text;
        $data['task'] = $request->task;
        $data['status'] = $request->status;
        $data['start_date'] = $request->start_date;
        $data['start_time'] = $request->start_time;

        if ($request->hasFile('file')){
            $file = $request->file('file');
            $fileName = time().rand(1000,9999).'.'.$file->extension();
            $file->move(storage_path('app/public/notes'),$fileName);
            $data['file'] = $fileName;
        }

        $data->update();
        if ($data) {
            return MyResponseClass::success(["Notunuz Başarıyla Güncellendi."]);
        } else {
            return MyResponseClass::error(["İşlem sırasında bir hata meydana geldi, lütfen tekrar deneyiniz."]);
        }
    }

    public function destroy($id)
    {
        $note = Note::find($id);
        if (isset($note->id)) {
            if ($note->delete()) {
                return MyResponseClass::success("Silindi.");
            }
            return MyResponseClass::error(__('Bilinmeyen bir hata ile karşılaşıldı. Lütfen tekrar deneyin!'));
        }
        return MyResponseClass::error(__('Veri Bulunamadı. Lütfen tekrar deneyiniz.'));
    }

    public function fileDownload(){
        return response()->download();
    }
}
