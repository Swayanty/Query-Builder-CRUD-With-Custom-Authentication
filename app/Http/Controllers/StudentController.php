<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function showStudents() {
        $students = DB::table('students')->paginate(1);
        return view('student.index', compact('students'));
    }

    public function add() {
        return view('student.create');
    }

    public function createData(Request $request) {

        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required',
            'courses' => 'required|array',
            'interests' => 'required|array',
            'image' => 'nullable|file|mimes:jpg,png,jpeg|max:10240',
        ]);

        // FIXED: If no image uploaded, variable must exist
        $imagename = null; 

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads'), $imagename);
        }

        DB::table('students')->insert([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'age' => $request->age,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'courses' => json_encode($request->courses),
            'interests' => json_encode($request->interests),
            'image' => $imagename,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('student.index')->with('success', 'Student Added Successfully!');
    }

    public function edit($slug) { 
        // FIXED: Removed unused Request $request
        $student = DB::table('students')->where('slug', $slug)->first();
            if (!$student) {
        abort(404, "Student Not Found");
    }

        return view('student.edit', compact('student'));
    }

    public function update(Request $request, $slug) {

        // FIXED: Fetch student first (you forgot this)
        $student = DB::table('students')->where('slug', $slug)->first();
            if (!$student) {
        abort(404, "Student Not Found");
    }


        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            // FIXED: $student->id used after fetching
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required',
            'courses' => 'required|array',
            'interests' => 'required|array',
            'image' => 'nullable|file|mimes:jpg,png,jpeg|max:10240',
        ]);

        // FIXED: Keep old image if no new upload
        $imagename = $student->image;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads'), $imagename);
        }

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'age' => $request->age,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'courses' => json_encode($request->courses),
            'interests' => json_encode($request->interests),
            'image' => $imagename,

            // FIXED: removed created_at, should NOT be updated
            // 'created_at' => now(),  ❌ removed

            'updated_at' => now(),
        ];

        DB::table('students')->where('slug', $slug)->update($data);

        return redirect()->route('student.index')->with('success', 'Student Updated Successfully!');
        // FIXED: message changed from "added" → "updated"
    }

    public function destroy($slug) {
        DB::table('students')->where('slug', $slug)->delete();
        return redirect()->route('student.index')->with('success', 'Student deleted successfully');
    }
}
