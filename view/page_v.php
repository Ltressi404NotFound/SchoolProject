<?php
// Enregistre ce fichier comme index.php et lance-le via un serveur PHP (ex: XAMPP, MAMP, php -S localhost:8000)
// Données simulées (remplacées par une base de données si besoin)
$news = [
    [
        'title' => "Conférence IA & l'avenir de l'éducation en Africa",
        'date' => '2021',
        'excerpt' => "Un résumé court de la conférence et de ses impacts.",
        'category' => 'Conférences',
        'img' => ''
    ],
    [
        'title' => "Deniënce A & Thèses Doctorales",
        'date' => '2014-2018',
        'excerpt' => "La banque & qui se guide de qté...",
        'category' => 'Administratif',
        'img' => ''
    ],
    [
        'title' => "Géumir de Faulte Estiquie",
        'date' => '2014-2013',
        'excerpt' => "Courte description de l'événement.",
        'category' => 'Campus',
        'img' => ''
    ]
];

$events = [
    ['title' => "Amphithéâtre", 'date' => '2025-10-15 19:00', 'place' => 'Amphi A'],
    ['title' => "Soutenance de Thèses Doctorales", 'date' => '2025-10-15 09:00', 'place' => 'Amphi B'],
    ['title' => "Lätimen le Coctonta", 'date' => '2025-10-20 09:00', 'place' => 'Amphi A']
];

// Tags possibles
$tags = ['Toutes','Buroox','Services','Campus','Conférences','Administratif'];

// Si tu veux faire filtrage côté serveur, récupère $_GET['tag'] ou $_GET['q']
$selectedTag = $_GET['tag'] ?? 'Toutes';
$query = trim($_GET['q'] ?? '');

function matches($item, $query, $tag) {
    $okQuery = $query === '' || stripos($item['title'] . ' ' . $item['excerpt'], $query) !== false;
    $okTag = $tag === 'Toutes' || (isset($item['category']) && $item['category'] === $tag);
    return $okQuery && $okTag;
}

$visibleNews = array_filter($news, function($n) use($query, $selectedTag){ return matches($n, $query, $selectedTag); });
?>

<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Actualités & Événements - IUC</title>
<link rel="stylesheet" href="../assets/CSC/styles.css">
<style>
:root{--bg:#f2f3f5;--card:#ffffff;--muted:#6b6f76;--accent:#2bb673;--danger:#e74c3c;--dark:#2b2e33}
*{box-sizing:border-box}
body{font-family:Inter,Segoe UI,Arial;padding:0;margin:0;background:linear-gradient(#f6f7f8, #e9ebed);color:#222}
.header{background:var(--dark);color:#fff;padding:18px 40px;display:flex;align-items:center;gap:20px;border-bottom-left-radius:8px;border-bottom-right-radius:8px}
.logo{display:flex;align-items:center;gap:12px}
.logo .mark{width:42px;height:42px;border-radius:6px;background:linear-gradient(135deg,#6abf4b,#e74c3c);display:flex;align-items:center;justify-content:center;font-weight:700}
.top-actions{margin-left:auto;display:flex;align-items:center;gap:14px}
.top-actions input{padding:8px 12px;border-radius:6px;border:0;min-width:220px}
.container{max-width:1100px;margin:30px auto;background:transparent;padding:0 16px}
.nav{background:#fff;border-radius:6px;padding:12px 18px;display:flex;gap:18px;align-items:center;box-shadow:0 4px 12px rgba(0,0,0,0.06)}
.nav a{color:#444;text-decoration:none;padding:8px 12px;border-radius:8px}
.nav a.active{color:var(--accent);border-bottom:3px solid var(--accent)}
.grid{display:grid;grid-template-columns:1fr 360px;gap:26px;margin-top:18px}
.section{background:transparent}
.card{background:var(--card);border-radius:12px;padding:18px;box-shadow:0 8px 20px rgba(12,17,20,0.06)}
.filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
.filter{padding:8px 12px;border-radius:8px;background:#f2f4f6;cursor:pointer}
.filter.active{background:#dfe9f8;color:#333}
.news-list{display:flex;flex-direction:column;gap:14px}
.news-item{display:flex;gap:14px;align-items:flex-start;padding:12px;border-radius:10px;background:#fff;border:1px solid #f0f0f0}
.news-item img{width:90px;height:64px;border-radius:8px;object-fit:cover;background:#ddd}
.news-body h4{margin:0 0 6px 0;font-size:16px;color:#d33}
.news-body p{margin:0;color:var(--muted);font-size:14px}
.event-list{display:flex;flex-direction:column;gap:12px}
.event-item{display:flex;gap:12px;align-items:center;background:#fff;padding:12px;border-radius:10px;position:relative}
.badge{width:62px;text-align:center;background:#fff;border-radius:8px;padding:6px;border:1px solid #f0f0f0}
.badge .day{font-weight:700;color:var(--danger);font-size:18px}
.event-body{flex:1}
.event-body h5{margin:0 0 6px 0}
.subscribe{display:inline-block;padding:10px 16px;border-radius:30px;background:var(--accent);color:#fff;text-decoration:none;margin-top:12px}
.footer{margin-top:26px;padding:18px;background:linear-gradient(#ffffff,#fbfbfb);border-radius:10px;text-align:center;color:var(--muted)}
@media(max-width:900px){.grid{grid-template-columns:1fr;}.top-actions input{min-width:120px}}
</style>
</head>
<body>

<header class="header">
        <div class="logo-container">
            <img src="../assets/image/logo.png" alt="Logo IUC" class="logo">
            <span class="slogan">Former l’homme dans toute sa globalité</span>
        </div>
        
        <div class="search-profile">
            <div class="search-bar">
                <input type="text" placeholder="Rechercher">
                <button aria-label="Rechercher"><i class="fas fa-search"></i></button>
            </div>
            <div class="profile">
                <img src="https://via.placeholder.com/30x30/7f8c8d/FFFFFF?text=A" alt="Avatar" class="avatar">
            </div>
            <button class="hamburger-menu" aria-label="Menu de navigation" style="display:none;"><i class="fas fa-bars"></i></button>
        </div>
    </header>
    <nav class="accueil-main-nav-bar">
        <ul class="accueil-nav-links-list">
        <li><a href="../view/homes_v.php">Accueil</a></li>
        <li><a href="../view/campus_v.php">Campus</a></li>
            <li><a href="#">Actualités</a></li>
            <li><a href="#">Assistant Virtuel</a></li>
            <li><a href="../view/conctact_v.php">Contacts</a></li>
            <li><a href="#">S'orirnter</a></li>
        </ul>
    </nav>

<div class="container">


    <div class="grid">
        <main class="section">
            <div style="display:flex;justify-content:space-between;align-items:center;margin:10px 0 18px 0">
                <h2>Actualités & Événements</h2>
                <div style="color:var(--muted)">Filtres dynamiques - <small style="color:#888">Tag: <strong id="current-tag"><?php echo $selectedTag ?></strong></small></div>
            </div>

            <div class="card">
                <div class="filters" id="filters">
                    <?php foreach($tags as $t): ?>
                        <div class="filter <?php echo $t === $selectedTag ? 'active' : '' ?>" data-tag="<?php echo $t ?>"><?php echo $t ?></div>
                    <?php endforeach; ?>
                </div>

                <div class="news-list" id="news-list">
                    <?php if(empty($visibleNews)): ?>
                        <p style="color:var(--muted)">Aucune actualité trouvée.</p>
                    <?php endif; ?>
                    <?php foreach($visibleNews as $n): ?>
                        <article class="news-item">
                            <img src="https://picsum.photos/200/140?random=<?php echo rand(1,100) ?>" alt="cover">
                            <div class="news-body">
                                <h4><?php echo htmlspecialchars($n['title']) ?> <small style="font-size:12px;color:#999"><?php echo $n['date'] ?></small></h4>
                                <p><?php echo htmlspecialchars($n['excerpt']) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>

        <aside>
            <div class="card">
                <h3>Événements à Venir</h3>
                <div class="event-list">
                    <?php foreach($events as $ev): $dt = new DateTime($ev['date']); ?>
                        <div class="event-item">
                            <div class="badge">
                                <div class="day"><?php echo $dt->format('d') ?></div>
                                <div style="font-size:12px;color:#777"><?php echo strtoupper($dt->format('M')) ?></div>
                            </div>
                            <div class="event-body">
                                <h5><?php echo htmlspecialchars($ev['title']) ?></h5>
                                <div style="color:var(--muted);font-size:13px"><?php echo $ev['place'] ?> • <?php echo $dt->format('H:i') ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a class="subscribe" href="#">S'abonner aux alertes</a>
            </div>
        </aside>
    </div>
</div>
<footer class="contact-footer">
        <div class="contact-footer-columns">
            <div>
                <h4>À propos de IUC</h4>
                <ul>
                    <li><a href="#">Règlement intérieur</a></li>
                    <li><a href="#">Intranete</a></li>
                </ul>
            </div>
            <div>
                <h4>Services Étudiants</h4>
                <ul>
                    <li><a href="#">Intrante</a></li>
                    <li><a href="#">Intrante</a></li>
                </ul>
            </div>
            <div>
                <h4>Nous Suivre</h4>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Contacts</a></li>
                </ul>
            </div>
            <div>
                <h4>Mentions Légales</h4>
                <ul>
                    <li><a href="#">Politice de</a></li>
                    <li><a href="#">Confdentilalité</a></li>
                </ul>
            </div>
        </div>
        <div class="contact-copyright">
            &copy; 2024 IUC. Tous droits réservé
        </div>
    </footer>

<script>
// Filtrage côté client et interaction basique
const filters = document.querySelectorAll('.filter');
const newsList = document.getElementById('news-list');
const search = document.getElementById('search');
const currentTag = document.getElementById('current-tag');

filters.forEach(f=>f.addEventListener('click', ()=>{
    filters.forEach(x=>x.classList.remove('active'));
    f.classList.add('active');
    const tag = f.dataset.tag;
    currentTag.textContent = tag;
    // Utilise requête GET simple pour recharger avec tag (optionnel)
    const params = new URLSearchParams(window.location.search);
    params.set('tag', tag);
    params.set('q', search.value.trim());
    window.location.search = params.toString();
}));

search.addEventListener('keydown', (e)=>{
    if(e.key === 'Enter'){
        const params = new URLSearchParams(window.location.search);
        params.set('q', search.value.trim());
        params.set('tag', document.querySelector('.filter.active').dataset.tag || 'Toutes');
        window.location.search = params.toString();
    }
});
</script>

</body>
</html>
