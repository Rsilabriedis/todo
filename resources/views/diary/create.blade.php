<x-layout>
    <x-slot:title>Izveidot ierakstu</x-slot:title>
    <h1>Izveidot ierakstu</h1>

    <form method="POST" action="/diaries">
        @csrf

        <input name="title"/><br>
        @error("title")
            <p>{{ $message }}</p>
        @enderror

        <textarea name="body"></textarea><br>
        @error("body")
            <p>{{ $message }}</p>
        @enderror

        <input type="date" name="date"><br>
        @error("date")
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Saglabāt</button>
    </form>

</x-layout>
