<x-layout>
    <x-slot:title>
        {{ $todo->content }}
    </x-slot:title>
    <h1>{{ $todo->content }}</h1>
    <p>Status: {{ $todo->completed ? "Izpildīts" : "Nav izpildīts" }}</p>
    <a href="/todos/{{ $todo->id }}/edit">Rediģēt</a>
</x-layout>
