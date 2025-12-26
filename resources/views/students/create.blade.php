<x-app-layout>
    <div class="py-12 bg-slate-900 min-h-screen text-white">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/10 backdrop-blur-md p-8 rounded-xl border border-white/10">
                <h2 class="text-xl font-bold mb-6">Nouvel Étudiant</h2>

                <form action="{{ route('students.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">Nom</label>
                            <input type="text" name="nom" class="w-full bg-white/5 border border-white/10 rounded-lg p-2 text-white" required>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">Prénom</label>
                            <input type="text" name="prenom" class="w-full bg-white/5 border border-white/10 rounded-lg p-2 text-white" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Email</label>
                        <input type="email" name="email" class="w-full bg-white/5 border border-white/10 rounded-lg p-2 text-white" required>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">CNE</label>
                        <input type="text" name="cne" class="w-full bg-white/5 border border-white/10 rounded-lg p-2 text-white" required>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Filière</label>
                        <select name="filiere" class="w-full bg-slate-800 border border-white/10 rounded-lg p-2 text-white">
                            <option value="Informatique">Informatique</option>
                            <option value="Gestion">Gestion</option>
                            <option value="Droit">Droit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Date de Naissance</label>
                        <input type="date" name="date_naissance" class="w-full bg-white/5 border border-white/10 rounded-lg p-2 text-white" required>
                    </div>
                    
                    <div class="pt-4 flex justify-between items-center">
                        <a href="{{ route('students.index') }}" class="text-gray-400 hover:text-white">Annuler</a>
                        <button type="submit" class="bg-indigo-600 px-6 py-2 rounded-lg font-bold">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>