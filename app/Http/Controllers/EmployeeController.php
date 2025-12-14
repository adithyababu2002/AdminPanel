<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $employee=Employee::all();
      return view('Templates.employee.index',compact('employee'));  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Templates.employee.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   
        public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:employees,email',
            'password'=>'required|min:6',
            'occupation'=>'required',
            'salary'=>'required',
        ]);
       Employee::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>Hash::make($request->password),
        'occupation'=>$request->occupation,
            'salary'=>$request->salary,
       ]); 
       return redirect()->route('employee.index');


    

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function show(Employee $employee)
    {
        return view('Templates.employee.show',compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function edit(Employee $employee)
    {
                return view('Templates.employee.edit',compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Employee $employee)
    {
       $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'occupation'=>'required',
            'salary'=>'required',
        ]);
        $employee->update($request->all());
         return redirect()->route('employee.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employee.index');
    }

    public function dashboard(){
        return view('Templates.employee.dashboard');
    }
    public function profile()
{
    // Get logged-in employee
    $employee = Auth::guard('employees')->user();

    return view('Templates.employee.view', compact('employee'));
}
}
