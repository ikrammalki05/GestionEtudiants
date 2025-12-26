<x-app-layout>
<div class="container mt-4">
    <h3>{{ $student->nom }} {{ $student->prenom }}</h3>
    <p>Email : {{ $student->email }}</p>
    <p>CNE : {{ $student->cne }}</p>
    <p>Filière : {{ $student->filiere }}</p>
</div>
</x-app-layout>
