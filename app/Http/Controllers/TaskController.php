<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // LISTAR TODAS AS TAREFAS
    public function index(){
        $tasks = Task::all();
        return view('tasks.index', compact('tasks')); 

    }

    // SALVA UMA NOVA TAREFA
    public function store(Request $request){
        $request->validate([
            'title' => 'required|max:255',
        ]);

        Task::create([
            'title' => $request->title
        ]);

        return redirect()->back()->with('success', 'Tarefa criada com sucesso!');

    }
// JÁ FOI FEITA
        public function update(Task $task){
           // O sinal "!" inverte o valor atual do banco de dados
            $task->is_completed = !$task->is_completed; 
            $task->save();
            
return redirect()->back()->with('success', 'Tarefa atualizada com sucesso!');
    }
    // APAGAR UMA TAREFA
    
    public function destroy(Task $task){    
        $task->delete();
        return redirect()->back();
    }





}
