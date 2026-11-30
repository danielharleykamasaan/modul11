<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Employee List';
        $employees = DB::table('employees')
            ->leftJoin('positions', 'employees.position_id', '=', 'positions.id')
            ->select('*', 'employees.id as employee_id', 'positions.name as position_name')
            ->get();

        return view('employee.index', compact('pageTitle', 'employees'));
    }

    public function create()
    {
        $pageTitle = 'Create Employee';
        $positions = DB::table('positions')->get();
        return view('employee.create', compact('pageTitle', 'positions'));
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar',
            'numeric' => 'Isi :attribute dengan angka',
            'unique' => ':Attribute sudah terdaftar.',
            'exists' => 'Pilihan :attribute tidak valid.',
        ];
        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email|unique:employees,email',
            'age' => 'required|numeric',
            'position' => 'required|exists:positions,id',
        ], $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::table('employees')->insert([
            'firstname' => $request->firstName,
            'lastname' => $request->lastName,
            'email' => $request->email,
            'age' => $request->age,
            'position_id' => $request->position,
        ]);

        return redirect()->route('employees.index');
    }

    public function show(string $id)
    {
        $pageTitle = 'Employee Detail';
        $employee = DB::table('employees')
            ->leftJoin('positions', 'employees.position_id', '=', 'positions.id')
            ->select('*', 'employees.id as employee_id', 'positions.name as position_name')
            ->where('employees.id', $id)
            ->first();

        abort_if($employee === null, 404);
        return view('employee.show', compact('pageTitle', 'employee'));
    }

    public function edit(string $id)
    {
        $pageTitle = 'Edit Employee';
        $employee = DB::table('employees')->where('id', $id)->first();
        abort_if($employee === null, 404);
        $positions = DB::table('positions')->get();
        return view('employee.edit', compact('pageTitle', 'employee', 'positions'));
    }

    public function update(Request $request, string $id)
    {
        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar',
            'numeric' => 'Isi :attribute dengan angka',
            'unique' => ':Attribute sudah terdaftar.',
            'exists' => 'Pilihan :attribute tidak valid.',
        ];
        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => ['required', 'email', Rule::unique('employees', 'email')->ignore($id)],
            'age' => 'required|numeric',
            'position' => 'required|exists:positions,id',
        ], $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::table('employees')->where('id', $id)->update([
            'firstname' => $request->firstName,
            'lastname' => $request->lastName,
            'email' => $request->email,
            'age' => $request->age,
            'position_id' => $request->position,
            'updated_at' => now(),
        ]);
        return redirect()->route('employees.index');
    }

    public function destroy(string $id)
    {
        DB::table('employees')->where('id', $id)->delete();
        return redirect()->route('employees.index');
    }
}
