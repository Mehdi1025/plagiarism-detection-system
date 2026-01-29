<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Plagiat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f5f5f5;
        }
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #667eea;
            color: white;
            text-align: left;
        }
        tr:hover {
            background: #f9fafb;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
        }
        .btn-delete {
            background: #ef4444;
        }
        .btn-delete:hover {
            background: #dc2626;
        }
    </style>
</head>
<body>
    <h1>📊 Tableau de bord — Contrôle du plagiat</h1>
    <p>Liste des documents analysés :</p>
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Taux de similarité</th>
            <th>Créé le</th>
            <th>Actions</th>
        </tr>
        @foreach($documents as $doc)
        <tr>
            <td>{{ $doc['id'] }}</td>
            <td>{{ $doc['nom'] }}</td>
            <td>{{ round($doc['taux_similarite'], 2) }}%</td>
            <td>{{ $doc['created_at'] }}</td>
            <td>
                <form action="{{ route('admin.delete', $doc['id']) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete" type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
