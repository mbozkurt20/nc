@extends('user/layouts/contentLayoutMaster')

@section('title', 'Notum | '.($note->task == 1 ? 'Yüksek' : ($note->task == 2 ? 'Orta' : 'Düşük')).' derece')


@section('content')
    <form method="post" action="{{route('note.update',$note->id)}}">
        @csrf
        @method('put')
    <div class="col-md-12 col-sm-12">
        <div class="row">
                <div class="col-md-6 col-sm-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"> {{$note->title}}</h4>
                            <div class="heading-elements">
                                <ul class="list-inline mb-0">
                                    <li>
                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="form-group">
                                    <input name="title" required class="form-control" value="{{$note->title}}" type="text">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"> İçerik</h4>
                            <div class="heading-elements">
                                <ul class="list-inline mb-0">
                                    <li>
                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="form-group">
                                    <textarea required class="form-control" name="text" id="" cols="30" rows="10">{{$note->text}}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Dosya | <small>Göster</small> <input name="type" onclick="fileControl(event)" value="1" type="radio"> <small>Gizle</small> <input name="type" onclick="fileControl(event)" value="0" type="radio"></h4>
                            <div class="heading-elements">
                                <ul class="list-inline mb-0">
                                    <li>
                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                             <div class="form-group">
                                 <input id="fileHide" name="file" class="form-control" type="file">
                             </div>
                                <div id="fileShow"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4 class="card-title">Derece</h4>
                            <div class="heading-elements">
                                <ul class="list-inline mb-0">
                                    <li>
                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                               <div class="from-group">
                                   <select class="form-control" name="task" id="">
                                     @if($note->task == 1)
                                           <option selected value="1">Yüksek</option>
                                           <option value="2">Orta</option>
                                           <option value="3">Düşük</option>
                                       @endif
                                         @if($note->task == 2)
                                             <option  value="1">Yüksek</option>
                                             <option selected value="2">Orta</option>
                                             <option value="3">Düşük</option>
                                         @endif
                                         @if($note->task == 3)
                                             <option  value="1">Yüksek</option>
                                             <option value="2">Orta</option>
                                             <option selected value="3">Düşük</option>
                                         @endif
                                   </select>
                               </div>
                            </div>
                        </div>
                    </div>

                </div>
        </div>
    </div>
        <div class="form-group">
            <button type="submit" class="btn btn-success w-50 float-right">Güncelle</button>
        </div>
    </form>

    <script>
        function fileControl(e){
            if (e.target.value == 1){
                document.getElementById('fileHide').style.display = 'none'
                $('#fileShow').append(' <a title="İndir"  href="{{route('file.download',['slug' => 'notes','file' => $note->file])}}"><img src="{{asset('storage/notes/'.$note->file)}}" alt=""> </a><br><code>İndirmek için dosyanıza tıklayınız</code>')
            }
            if (e.target.value == 0){
                $('#fileShow').empty()
                document.getElementById('fileHide').style.display = 'block'
            }
        }
    </script>
@endsection
