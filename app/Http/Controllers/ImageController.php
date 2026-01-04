<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;

class ImageController extends Controller
{
    //
    function uploadimage(Request $request){
        $path = $request->file('imagefile')->store('public');
        //return $path;
        $pathArr = explode('/', $path);
        $imageName = $pathArr[1];
        $img = new Image();
        $img->path = $imageName;
        $saved = $img->save();
        if($saved){
            return redirect('imagedisplay');
        }
        else{
            return back()->with('error', 'Image upload failed');
        }
        //return back()->with('success', 'Image uploaded successfully')->with('image', $imageName);
        
        
        $request->validate([
            'imagefile' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = time().'.'.$request->imagefile->extension();  

        $request->imagefile->move(public_path('images'), $imageName);

        /* Store $imageName name in DATABASE from HERE */

        return back()
            ->with('success','You have successfully uploaded image.')
            ->with('image', $imageName); 
    }

    function imageList(){
        $images = Image::all();
        return view('imagedisplay', ['imagData'=>$images]);
    }
}
