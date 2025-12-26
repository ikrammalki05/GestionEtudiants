<x-app-layout>
<div class="container mt-4">
<form method="POST" action="{{ route('students.update',$student) }}">
@csrf
@method('PUT')

<input class="form-control mb-2" name="nom" value="{{ $student->nom }}">
<input class="form-control mb-2" name="prenom" value="{{ $student->prenom }}">
<input class="form-control mb-2" name="email" value="{{ $student->email }}">
<input class="form-control mb-2" name="cne" value="{{ $student->cne }}">
<input class="form-control mb-2" name="filiere" value="{{ $student->filiere }}">
<input class="form-control mb-2" type="date" name="date_naissance" value="{{ $student->date_naissance }}">

<button class="btn btn-primary">Modifier</button>
</form>
</div>
</x-app-layout>
