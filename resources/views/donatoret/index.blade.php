@extends('donatoret.layout')
@section('content')
    <div class="container">
        @if(session('flash_message'))
        <div id="flash-message" class="alert alert-success">
            {{ session('flash_message') }} </div>
        @endif
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h2>Uebaplikacion per Menaxhimin e Donacioneve Teknologjike per Projekte Teknologjike (UMDPT)</h2>
                    </div>
                    <div class="card-body">
                        <a href="{{ url('/donatori/create') }}" class="btn btn-success btn-sm" title="Shto nje Donator">
                            <i class="fa fa-plus" aria-hidden="true"></i> Shto te dhenat e Donatorit
                        </a>
                        <br/>
                        <br/>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Projekti_umdpt</th>
                                        <th>Donatori_umdpt</th>
                                        <th>ShumaDonacionit_umdpt</th>
                                        <th>Veprimet</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($donatoret as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->Projekti_umdpt }}</td>
                                        <td>{{ $item->Donatori_umdpt }}</td>
                                        <td>{{ $item->ShumaDonacionit_umdpt }}</td>
                                        <td>
                                            
                                            <a href="{{ url('/donatori/' . $item->id . '/edit') }}" title="Modifiko te dhenat e  Donatorit"><button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i>Modifiko</button></a>
                                            <form method="POST" action="{{ url('/donatori' . '/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-danger btn-sm" title="Fshij Donatorin" onclick="return confirm('A jeni te sigurte se doni te fshini te dhenat e donatorit?')"><i class="fa fa-trash-o" aria-hidden="true"></i>Fshij</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const flashMessage = document.getElementById('flash-message');
        
        if (flashMessage) {
            setTimeout(() => {
                flashMessage.style.transition = 'opacity 1s ease';
                flashMessage.style.opacity = '0';
                
                setTimeout(() => {
                    flashMessage.remove();
                }, 1000);
            }, 5000);
        }
    });
    </script>
@endsection