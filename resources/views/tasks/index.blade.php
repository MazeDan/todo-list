<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{route('tasks.store')}}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Nova Tarefa">
        <button type="submit">Adicionar</button>
    </form>

    <hr>

    @foreach($tasks as $task)
        <div class="task">
            
         <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit">Atualizar</button>
            </form>

            @if($task->is_completed)
                <span style="text-decoration: line-through;">{{$task->title}}</span>
            @else
                <span>{{$task->title}}</span>
     @endif
            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Concluir/Excluir</button>
            </form>
        </div>
    @endforeach
</body>
</html>