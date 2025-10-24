<?php
 namespace App\Http\Controllers;
 use Illuminate\Http\Request;
 use App\Models\Donatori;
 
class DonatoriController extends Controller
{
   public function index()
    {
        $donatoret = Donatori::all();
        return view ('donatoret.index')->with('donatoret', $donatoret);
    }
 
    
    public function create()
    {
        return view('donatoret.create');
    }
 
   
    public function store(Request $request)
    {
        $input = $request->all();
        Donatori::create($input);
        return redirect('donatori')->with('flash_message', ' Te dhenat e Donatorit u shtuan me sukses!');  
    }
 
    
    public function show($id)
    {
        $donatori = Donatori::find($id);
        return view('donatoret.show')->with('donatori', $donatori);
    }
 
    
    public function edit($id)
    {
        $donatori = Donatori::find($id);
        return view('donatoret.edit')->with('donatori', $donatori);
    }
 
  
    public function update(Request $request, $id)
    {
        $donatori = Donatori::find($id);
        $input = $request->all();
        $donatori->update($input);
        return redirect('donatori')->with('flash_message', ' Te dhenat e Donatorit u Modifikuan me sukses!');  
    }
 
   
    public function destroy($id)
    {
        Donatori::destroy($id);
        return redirect('donatori')->with('flash_message', ' Te dhenat e Donatorit u Fshine me sukses!');  
    }
}