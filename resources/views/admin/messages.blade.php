<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | Messages Reçus</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #1a1a1a; /* Le noir de ton site */
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            padding: 50px;
            max-width: 1200px;
            margin: auto;
        }
        h1 {
            font-family: 'Cinzel', serif;
            color: #d4af37; /* Ton doré */
            text-align: center;
            border-bottom: 2px solid #d4af37;
            padding-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .nav-btn {
            display: inline-block;
            margin-bottom: 30px;
            color: #d4af37;
            text-decoration: none;
            border: 1px solid #d4af37;
            padding: 10px 20px;
            transition: 0.3s;
            font-weight: 600;
        }
        .nav-btn:hover {
            background: #d4af37;
            color: #1a1a1a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #252525; /* Un gris très sombre pour le contraste */
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        th {
            background-color: #d4af37;
            color: #1a1a1a;
            padding: 15px;
            text-align: left;
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
        }
        td {
            border-bottom: 1px solid #333;
            padding: 15px;
            color: #e0e0e0;
            font-size: 14px;
            line-height: 1.6;
        }
        tr:hover {
            background-color: #2d2d2d;
        }
        .date-col { color: #d4af37; font-weight: bold; width: 150px; }
        .nom-col { font-weight: 600; color: #fff; }
        .msg-text { font-style: italic; color: #bbb; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ url('/') }}" class="nav-btn">← Retour au Portfolio</a>
        <h1>Gestion des Messages</h1>

        @if(session('success'))
            <div style="background: #28a745; color: white; padding: 10px; margin-bottom: 20px; border-radius: 4px; text-align: center;">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Réception</th>
                    <th>Expéditeur</th>
                    <th>Sujet</th>
                    <th>Message</th>
                    <th>Actions</th> </tr>
            </thead>
            <tbody>
                @foreach($messages as $message)
                <tr>
                    <td class="date-col">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="nom-col">{{ $message->nom }}</div>
                        <div style="font-size: 12px; color: #888;">{{ $message->email }}</div>
                    </td>
                    <td style="color: #d4af37;">{{ $message->sujet }}</td>
                    <td class="msg-text">" {{ $message->message }} "</td>

                    <td>
                        <form action="{{ route('contact.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce message ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #ff4d4d; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; transition: 0.3s;">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
