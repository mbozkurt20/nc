@extends('user/layouts/contentLayoutMaster')
@section('title', 'Notum | '.($note->task == 1 ? 'Yüksek' : ($note->task == 2 ? 'Orta' : 'Düşük')).' derece')


@section('content')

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
                           <p class="card-text">
                               {{$note->text}}
                           </p>
                       </div>
                   </div>
               </div>
           </div>
           <div class="col-md-6 col-sm-8">
               <div class="card">
                   <div class="card-header">
                       <h4 class="card-title">Dosya</h4>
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
                           @if($note->file != null)
                               <a title="İndir"  href="{{route('file.download',['slug' => 'notes','file' => $note->file])}}">
                                   <img src="{{asset('storage/notes/'.$note->file)}}" alt="">
                               </a>
                           @else
                              <code>Dosya Bulunmuyor.</code>
                           @endif
                       </div>
                   </div>
               </div>
           </div>
       </div>

    </div>
@endsection
