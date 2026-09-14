<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Monument;
use App\Models\MonumentReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    //get - ambi data user yang sedang login
    public function show(Request $request )
    {
        $user = $request->user();

        $totalMonuments = Monument::count();
        $visitedMonuments = MonumentReview::where('user_id', $user->id)->count();

        return response()->json([
            'success' => true,
            'message' => 'Data profile berhasil diambil',
            'data' =>[
                'id'        => $user->id,
                'username'  => $user->username,
                'name'      => $user->name,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email'     => $user->email,
                'phone_number'=> $user->phone_number,
                'photo_url' => $user->photo ? url($user->photo) : null,
                'monument_journey' => [
                    'visited' => $visitedMonuments,
                    'total' => $totalMonuments,
                    'is_completed' => $totalMonuments > 0 && $visitedMonuments >= $totalMonuments
                ]
            ],
        ], 200);
    }
    
    // Put update nama user sedang login
    public function update (Request $request)
    {
        $validator = Validator::make($request->all(),[
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'email'        => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($request->user()->id)],
            'phone_number' => ['required', 'string', 'max:20', Rule::unique('users', 'phone_number')->ignore($request->user()->id)],
        ]);

        if ($validator->fails()) {
            # code...
            return response()->json([
                'success'=> false,
                'message'=> 'ada kesalahan validasi',
                'data'=> $validator->errors(),
            ], 422);
        }

        $user = $request->user();
        $user-> first_name = $request->first_name;
        $user-> last_name = $request->last_name;
        $user-> email = $request->email;
        $user-> phone_number = $request->phone_number;

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Data profile berhasil diambil',
            'data' =>[
                'id'        => $user->id,
                'username'  => $user->username,
                'name'      => trim($request->first_name . ' ' . $request->last_name),
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email'     => $user->email,
                'phone_number'=> $user->phone_number,
            ],
        ], 200);
        
     }

    //  upload/update foto profile
    public function uploadPhoto(Request $request){
        $validator = validator::make($request->all(), [
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success'=>false,
                'message'=>'Ada kesalaha validasi',
                'data' => $validator->errors(),
            
            ], 422);
        }

        $user = $request->user();

        // hapus foto lama kalau ada
        if ($user->photo) {
            $oldPath = str_replace('/storage', '', $user->photo);
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
                # code...
            }
        }

        // simpan dile baru ke storage 
        $path = $request->file('photo')->store('profile_photos', 'public');

        // simpan url lenkap ke database
        $user->photo = '/storage/'.$path;
        $user->save();

        return response()->json([
            'success'=>true,
            'message'=>'Foto Profile Berhasill diperbarui',
            'data' => [
                'photo_url'=>url($user->photo),
            ],
        ], 200);
    }
}
