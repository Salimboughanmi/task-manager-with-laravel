<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index() // Get All Tasks
    {
        $task = Task::all();
        return response()->json($task, 200);
    }


    /*  public function store(StoreTaskRequest $request)                                                                      // Create Task
    {
        $task = Task::create($request->validated());
        return response()->json($task, 201);
    } */

    // -----------------------------------------------with validation----------------------------------------
    public function store(Request $request)                                                                    // Create Task
    {
        $validatedData = $request->validate([
            'title' => 'required | string | max:20',
            'description' => 'required | string',
            'periority' => 'required | integer | min:1 | max:5'
        ]);

        $task = Task::create($validatedData);
        return response()->json($task, 201);
    }
    // ------------------------------------------------sans validation----------------------------------------
    // public function store(Request $request)                                                                 // Create Task
    // {
    //     $task = Task::create([
    //         'title' =>  $request->title,
    //         'description' => $request->description,
    //         'periority' => $request->periority
    //     ]);
    //     return response()->json($task, 201);
    // }

    public function update(Request $request, $id) //update Task
    {
        //----------------------------------------------sans validation----------------------------------------
        // $task = Task::findOrfail($id);
        // $task->update(
        //     $request->all()

        // );
        // return response()->json($task, 200);

        //----------------------------------------------with validation----------------------------------------

        $task = Task::findOrfail($id);
        $validatedData =  $request->validate([
            'title' => 'sometimes | string | max:50',
            'description' => 'sometimes | string',
            'periority' => 'sometimes | integer | min:1 | max:5'
        ]);
        $task->update($validatedData);
        return response()->json($task, 200);
    }

    function show($id)  //show task by id
    {
        $task = Task::find($id);
        return response()->json($task, 200);
    }

    function destroy($id) //delete task by id
    {
        $task = Task::findOrfail($id);
        $task->delete();
        return response()->json($task, 204);
    }
}
