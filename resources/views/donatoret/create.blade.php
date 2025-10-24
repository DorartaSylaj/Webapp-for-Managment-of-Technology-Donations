@extends('donatoret.layout')
@section('content')
<div class="card">
  <div class="card-header">Shto te dhenat e Donatorit</div>
  <div class="card-body">
      
      <form action="{{ url('donatori') }}" method="post">
        {!! csrf_field() !!}
        <label>Projekti_umdpt</label></br>
        <input type="text" name="Projekti_umdpt" id="Projekti_umdpt" class="form-control"></br>
        <label>Donatori_umdpt</label></br>
        <input type="text" name="Donatori_umdpt" id="Donatori_umdpt" class="form-control"></br>
        <label>ShumaDonacionit_umdpt</label></br>
        <input type="text" name="ShumaDonacionit_umdpt" id="ShumaDonacionit_umdpt" class="form-control"></br>
        <input type="submit" value="Shto Donatorin" class="btn btn-success"></br>
    </form>
  
  </div>
</div>
@stop