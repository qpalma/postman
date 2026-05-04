<?php

namespace App\Http\Controllers;

use App\Models\CarPhoto;
use Illuminate\Support\Facades\Storage;

class CarPhotoController extends Controller
{
    public function destroy($id)
    {
        $photo = CarPhoto::findOrFail($id);
        $photo->delete();

        return back();
    }
}
