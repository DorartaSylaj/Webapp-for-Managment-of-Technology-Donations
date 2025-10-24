@extends('donatoret.layout')
@section('content')
<div class="card">
  <div class="card-header">Uebaplikacioni per Menaxhimin e Donacioneve per Projekte Teknologjike (UMDPT)</div>
  <div class="card-body">
  
        <div class="card-body">
        <h5 class="card-title">Projekti_umdpt : {{ $donatori->Projekti_umdpt }}</h5>
        <p class="card-text">Donatori_umdpt : {{ $donatori->Donatori_umdpt }}</p>
        <p class="card-text">ShumaDonacionit_umdpt : {{ $donatori->ShumaDonacionit_umdpt }}</p>
  </div>
      
    </hr>
  
  </div>
</div>