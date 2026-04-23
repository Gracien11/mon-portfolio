<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration | Gestion des Projets</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #1a1a1a; color: #ffffff; font-family: 'Montserrat', sans-serif; margin: 0; padding: 0; }
        .container { padding: 50px; max-width: 1200px; margin: auto; }
        h1 { font-family: 'Cinzel', serif; color: #d4af37; text-align: center; border-bottom: 2px solid #d4af37; padding-bottom: 20px; }
        .nav-link { color: #d4af37; text-decoration: none; font-weight: 600; margin-right: 20px; border: 1px solid #d4af37; padding: 5px 15px; border-radius: 4px; }
        .nav-link:hover { background: #d4af37; color: #1a1a1a; }

        .form-box { background: #252525; padding: 25px; border-radius: 8px; margin-bottom: 40px; border: 1px solid #333; }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; background: #333; color: white; border: 1px solid #444; border-radius: 4px; box-sizing: border-box; }

        .btn-add { background: #d4af37; color: #1a1a1a; border: none; padding: 12px 25px; font-weight: bold; cursor: pointer; width: 100%; transition: 0.3s; }
        .btn-add:hover { background: #b8962d; }

        table { width: 100%; border-collapse: collapse; background: #252525; margin-top: 20px; }
        th { background-color: #d4af37; color: #1a1a1a; padding: 15px; text-align: left; }
        td { border-bottom: 1px solid #333; padding: 15px; }

        .btn-edit { background: #3498db; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px; font-weight: bold; }
        .btn-delete { background: #ff4d4d; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div style="margin-bottom: 30px;">
            <a href="{{ url('/') }}" class="nav-link">← Site</a>
            <a href="{{ route('admin.messages') }}" class="nav-link">Voir les Messages</a>
        </div>

        <h1>Mes Compétences & Projets</h1>

        @if(session('success'))
            <div style="background: #28a745; color: white; padding: 15px; margin-bottom: 20px; border-radius: 4px; text-align: center; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <div class="form-box">
            <h3 id="form-title" style="color: #d4af37; margin-top: 0;">Ajouter un nouveau projet</h3>

            <form id="project-form" action="{{ route('admin.projects.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <input type="text" name="titre" id="input-titre" placeholder="Titre (ex: Hôtellerie)" required>
                <textarea name="description" id="input-description" rows="3" placeholder="Description courte..." required></textarea>
                <input type="text" name="lien_github" id="input-github" placeholder="Lien GitHub (optionnel)">

                <div style="display: flex; gap: 10px;">
                    <button type="submit" id="submit-btn" class="btn-add">ENREGISTRER LE PROJET</button>
                    <button type="button" id="cancel-btn" onclick="resetForm()" style="display:none; background:#555; color:white; border:none; padding:12px 25px; cursor:pointer; font-weight:bold; border-radius:4px;">ANNULER</button>
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Description</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projets as $projet)
                <tr>
                    <td style="color: #d4af37; font-weight: bold;">{{ $projet->titre }}</td>
                    <td>{{ $projet->description }}</td>
                    <td>
                        <div style="display: flex;">
                            <button class="btn-edit" onclick="remplirFormulaire('{{ $projet->id }}', '{{ addslashes($projet->titre) }}', '{{ addslashes($projet->description) }}', '{{ $projet->lien_github }}')">
                                Modifier
                            </button>

                            <form action="{{ route('admin.projects.destroy', $projet->id) }}" method="POST" onsubmit="return confirm('Supprimer ce projet ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        function remplirFormulaire(id, titre, description, github) {
            // Changement des textes de l'interface
            document.getElementById('form-title').innerText = "Modifier le Projet";
            document.getElementById('submit-btn').innerText = "METTRE À JOUR LE PROJET";
            document.getElementById('cancel-btn').style.display = "inline-block";

            // Changement de l'action du formulaire (devient UPDATE)
            let form = document.getElementById('project-form');
            form.action = "/admin/projets/" + id;
            document.getElementById('form-method').value = "PUT";

            // Remplissage des champs avec les données existantes
            document.getElementById('input-titre').value = titre;
            document.getElementById('input-description').value = description;
            document.getElementById('input-github').value = (github === 'null' || github === '') ? '' : github;

            // Scroll automatique vers le formulaire
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetForm() {
            // On recharge simplement pour tout remettre à zéro (AJOUT)
            window.location.reload();
        }
    </script>
</body>
</html>
