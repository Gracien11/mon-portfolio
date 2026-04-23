<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Gracien Mwilambwe</title>
   <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    <nav style="background: #111; padding: 10px 20px; border-bottom: 2px solid #d4af37; display: flex; justify-content: center; gap: 20px;">
    <a href="{{ url('/') }}" style="color: #d4af37; text-decoration: none; font-weight: bold;">🏠 Mon Site</a>
    <a href="{{ route('admin.projects.index') }}" style="color: white; text-decoration: none; font-weight: 600;">🛠 Gérer Projets</a>
    <a href="{{ route('admin.messages') }}" style="color: white; text-decoration: none; font-weight: 600;">📩 Voir Messages</a>
</nav>

    <header>
        <nav class="navbar">
            <div class="logo">GM</div>
            <ul class="nav-links">
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#competences">Expertise</a></li>
                <li><a href="#projets">Projets</a></li>
                <li><a href="#contact" class="nav-btn">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="accueil" class="hero">
            <div class="hero-wrapper">
                <div class="hero-info">
                    <span class="tagline">Expert Hôtellerie & Restauration</span>
                    <h1>MWILAMBWE <br>ILUNGA <span class="gold">GRACIEN</span></h1>
                    <p>Une expertise dédiée à l'art de recevoir et à la gestion de l'expérience client dans les établissements de prestige.</p>
                    <div class="contact-quick">
                        <span><strong>Email :</strong> Ilungamwilambwe11@gmail.com</span>
                        <span><strong>Tél :</strong> 0828470799</span>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="photo-container">
                        <img src="{{ asset('img1.jpeg') }}" alt="Gracien Mwilambwe" class="auto-photo">
                        <div class="gold-layer"></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="competences" class="expertise">
            <h2 class="title">Mes <span>Compétences & Projets</span></h2>
            <div class="grid">
                @foreach($projects as $project)
                <div class="card">
                    <h3>{{ $project->titre }}</h3>
                    <p>{{ $project->description }}</p>
                    @if($project->lien_github)
                        <a href="{{ $project->lien_github }}" target="_blank" style="color:#d4af37; font-size: 0.8em; text-decoration: none; margin-top: 10px; display: block;">Voir sur GitHub</a>
                    @endif
                </div>
                @endforeach
            </div>
        </section>

        <section id="contact" class="contact">
            <div class="form-container">
                <h2>Me Contacter</h2>

                <div style="margin-bottom: 20px;">
                    @if ($errors->any())
                        <div style="color: #ff0000; background: #ffe6e6; padding: 10px; border-radius: 5px; border: 1px solid #ff0000;">
                            <ul style="margin: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div style="color: #008000; background: #e6ffe6; padding: 10px; border-radius: 5px; border: 1px solid #008000;">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <input type="text" name="nom" placeholder="Nom" value="{{ old('nom') }}" required>
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                    <input type="text" name="sujet" placeholder="Sujet du message" value="{{ old('sujet') }}" required>
                    <textarea name="message" placeholder="Votre message..." required>{{ old('message') }}</textarea>
                    <button type="submit">Envoyer</button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <p>Gracien Mwilambwe &bull; 2026</p>
    </footer>

</body>
</html>
