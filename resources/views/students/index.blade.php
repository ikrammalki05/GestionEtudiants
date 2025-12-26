<x-app-layout>
    <div class="py-12 bg-slate-900 min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Liste des Étudiants</h2>
                <a href="{{ route('students.create') }}" class="bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg transition">
                    + Ajouter un étudiant
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-500/20 border border-green-500 text-green-400 p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white/10 backdrop-blur-md rounded-xl border border-white/10 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-white/5 uppercase text-xs text-gray-400">
                        <tr>
                            <th class="p-4">Nom & Prénom</th>
                            <th class="p-4">CNE</th>
                            <th class="p-4">Filière</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($students as $student)
                        <tr class="hover:bg-white/5 transition">
                            <td class="p-4">
                                <div class="font-medium">{{ $student->nom }} {{ $student->prenom }}</div>
                                <div class="text-sm text-gray-400">{{ $student->email }}</div>
                            </td>
                            <td class="p-4 font-mono">{{ $student->cne }}</td>
                            <td class="p-4">
                                <span class="bg-indigo-500/20 text-indigo-300 px-2 py-1 rounded text-xs">
                                    {{ $student->filiere }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('students.edit', $student) }}" class="text-yellow-500 hover:underline">Modifier</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Supprimer ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-gray-500">Aucun étudiant trouvé.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>