<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Services\TaskService;

class TaskController extends Controller
{
    private $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }


    // public function index(){
    //     return response()->json([
    //         // 'tasks' => [
    //         //     ['id' => 1, 'title' => 'Learn Vue', 'done' => false],
    //         //     ['id' => 2, 'title' => 'Learn Laravel', 'done' => true],
    //         // ]
    //         'tasks' => self::$tasks
    //     ]);
    // }

    public function index()
    {
        return response()->json([
            'tasks' => Task::all()
        ]);
    }

    // public function store(Request $request){
    //     // return response()->json([
    //     //     'message' => 'Task created successfully'
    //     // ]);
    //     return response()->json([
    //         'received' => $request->all()
    //     ]);
    // }
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'title' => 'required|string|max:255',
    //         'done' => 'boolean'
    //     ]);
    //     $task = Task::create([
    //         'title' => $request->title,
    //         'done' => $request->done ?? false
    //     ]);

    //     return response()->json($task);
    // } մինջևի մեթոդը փոխարինվել է StoreTaskRequest-ով, որը վալիդացիան իրականացնում է առանձին ֆայլում

     public function store(StoreTaskRequest $request)
    {
        // $task = Task::create([
        //     'title' => $request->title,
        //     'done' => $request->done ?? false
        // ]);

        // $task = Task::create($request->validated()); // մինչև սերվիս ավելացնելը 
        $task = $this->taskService->create($request->validated()); 

        return response()->json($task);
    }


    private static $tasks = []; //ժամանակավոր պահեստավորում

    // public function destroy($id)
    // {
    //     $task = \App\Models\Task::find($id);

    //     if (!$task) {
    //         return response()->json(['message' => 'Not found'], 404);
    //     }

    //     $task->delete();

    //     return response()->json(['message' => 'Deleted']);
    // }

    // public function update(Request $request, $id)
    // {
    //     $task = \App\Models\Task::find($id);

    //     if (!$task) {
    //         return response()->json(['message' => 'Not found'], 404);
    //     }

    //     $task->update([
    //         'title' => $request->title ?? $task->title,
    //         'done' => $request->done ?? $task->done
    //     ]);

    //     return response()->json($task);
    // }

    public function update(StoreTaskRequest $request, $id)
    {
        $task = $this->taskService->update($id, $request->validated());

        return response()->json($task);
    }

    public function destroy($id)
    {
        $this->taskService->delete($id);

        return response()->json(['message' => 'Deleted']);
    }

    public function toggle($id)
    {
        $task = $this->taskService->toggle($id);

        return response()->json($task);
    }
}
