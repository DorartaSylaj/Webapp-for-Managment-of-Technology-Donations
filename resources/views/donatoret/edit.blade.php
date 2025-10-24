@extends('donatoret.layout')
@section('content')
<div class="card">
  <div class="card-header">Modifikimi i te dhenave te donatorit</div>
  <div class="card-body">
      
      <form action="{{ url('donatori/' .$donatori->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")
        <input type="hidden" name="id" id="id" value="{{$donatori->id}}" id="id" />
        <label>Projekti_umdpt</label></br>
        <input type="text" name="Projekti_umdpt" id="Projekti_umdpt" value="{{$donatori->Projekti_umdpt}}" class="form-control"></br>
        <label>Donatori_umdpt</label></br>
        <input type="text" name="Donatori_umdpt" id="Donatori_umdpt" value="{{$donatori->Donatori_umdpt}}" class="form-control"></br>
        <label>ShumaDonacionit_umdpt</label></br>
        <input type="text" name="ShumaDonacionit_umdpt" id="ShumaDonacionit_umdpt" value="{{$donatori->ShumaDonacionit_umdpt}}" class="form-control"></br>
        <input type="submit" value="Modifiko te dhenat" class="btn btn-success"></br>
    </form>
  
  </div>
</div>
@stop