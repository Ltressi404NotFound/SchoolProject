<?php
// assistant.php — Interface d'Assistant Virtuel IUC
// Inspirée du style de ton image avec couleurs, menu et footer identiques
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Assistant Virtuel - IUC</title>
<style>
:root {
  --dark: #1e1f23;
  --gray: #f6f6f7;
  --accent: #3bb56f;
  --text-muted: #6f6f75;
  --danger: #e74c3c;
}
*{box-sizing:border-box;margin:0;padding:0;font-family: 'Inter', sans-serif;}
body {background: #f2f3f4;color: #222;}
.header{background: var(--dark);color:#fff;padding:18px 40px;display:flex;align-items:center;gap:20px;}
.logo{display:flex;align-items:center;gap:12px}
.logo .mark{width:42px;height:42px;border-radius:6px;background:linear-gradient(135deg,#6abf4b,#e74c3c);display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;}
.top-actions{margin-left:auto;display:flex;align-items:center;gap:12px;}
.top-actions input{padding:8px 12px;border-radius:6px;border:none;min-width:220px;}
.nav{background:#fff;display:flex;gap:18px;padding:12px 30px;border-bottom:2px solid #eee;}
.nav a{text-decoration:none;color:#222;padding:8px 14px;border-radius:8px;}
.nav a.active{color:var(--accent);border-bottom:3px solid var(--accent);}
.container{max-width:1100px;margin:40px auto;padding:0 20px;display:grid;grid-template-columns:1fr 320px;gap:30px;}
.chatbox{background:#fff;border-radius:14px;box-shadow:0 4px 14px rgba(0,0,0,0.05);padding:20px;display:flex;flex-direction:column;gap:20px;}
.message{display:flex;align-items:flex-start;gap:10px;}
.message.user{justify-content:flex-end;}
.message.user .bubble{background:var(--accent);color:#fff;border-radius:12px 12px 0 12px;}
.message.bot .bubble{background:#f2f3f5;color:#333;border-radius:12px 12px 12px 0;}
.bubble{padding:10px 14px;max-width:70%;font-size:15px;}
.avatar{width:40px;height:40px;border-radius:50%;overflow:hidden;}
.avatar img{width:100%;height:100%;object-fit:cover;}
.chat-input{display:flex;align-items:center;margin-top:auto;border-top:1px solid #e9e9e9;padding-top:10px;gap:10px;}
.chat-input input{flex:1;padding:10px 14px;border-radius:8px;border:1px solid #ccc;}
.chat-input button{background:var(--accent);color:#fff;border:none;padding:10px 16px;border-radius:8px;cursor:pointer;}
.quick-actions{display:flex;flex-wrap:wrap;gap:10px;}
.quick-btn{padding:8px 14px;border-radius:8px;background:#f3f3f3;cursor:pointer;}
.sidebar{display:flex;flex-direction:column;gap:20px;}
.card{background:#fff;border-radius:12px;padding:18px;box-shadow:0 4px 14px rgba(0,0,0,0.05);}
.card img{width:100%;border-radius:10px;margin-bottom:10px;}
.footer{margin-top:40px;padding:20px;background:#fff;border-top:2px solid #eee;text-align:center;color:var(--text-muted);font-size:14px;}
.footer a{color:var(--accent);text-decoration:none;margin:0 8px;}
.lang-switch{display:flex;gap:8px;align-items:center;position:absolute;right:50px;top:130px;}
.lang-switch div{width:24px;height:16px;border-radius:3px;cursor:pointer;opacity:0.7;}
.lang-switch div.active{opacity:1;box-shadow:0 0 0 2px var(--accent);}
.flag-fr{background:url('https://flagcdn.com/w20/fr.png') no-repeat center/cover;}
.flag-en{background:url('https://flagcdn.com/w20/gb.png') no-repeat center/cover;}
</style>
</head>
<body>
<header class="header">
  <div class="logo">
    <img src="assets/image/Screenshot 2025-08-21 093505.png" alt="">
    <div>
      <div style="font-weight:700">Former l'homme dans la totalité de son être</div>
      <div style="font-size:12px;color:#bbb">Assistant Virtuel</div>
    </div>
  </div>
  <div class="top-actions">
    <input type="search" placeholder="Search">
    <div style="width:40px;height:40px;border-radius:50%;overflow:hidden"><img src="https://i.pravatar.cc/40"/></div>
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
<div class="lang-switch">
  <div class="flag-fr active"></div>
  <div class="flag-en"></div>
</div>
<div class="container">
  <div class="chatbox">
    <h2>Assistant Virtuel</h2>
    <div class="message bot">
      <div class="avatar"><img src="https://i.pravatar.cc/40?img=12"></div>
      <div class="bubble">Comment payer mes frais ?</div>
    </div>
    <div class="message user">
      <div class="bubble">Le paiement se fait à la scolarité ou via Orange Money IUC Pay.</div>
    </div>
    <div class="message bot">
      <div class="avatar"><img src="https://i.pravatar.cc/40?img=12"></div>
      <div class="bubble">Où est la scolarité située ?</div>
    </div>
    <div class="message user">
      <div class="bubble">Elle se trouve au bloc administratif, 1er étage, porte 3. Ouvert de 8h à 16h.</div>
    </div>
    <div class="quick-actions">
      <div class="quick-btn">Horaires bibliothèque</div>
      <div class="quick-btn">Inscription filière</div>
      <div class="quick-btn">Événements cette semaine</div>
    </div>
    <div class="chat-input">
      <input type="text" placeholder="Textez ici...">
      <button>➤</button>
    </div>
  </div>
  <aside class="sidebar">
    <div class="card">
      <img src="https://picsum.photos/300/150?random=20" alt="IUC">
      <h4>Sé nasisrisquls</h4>
      <p style="color:var(--text-muted);font-size:14px;">Uramabiope - Gonaphior & renadér</p>
      <a href="#" style="display:inline-block;margin-top:10px;color:var(--accent);text-decoration:none;font-weight:600;">Remplir un formulaire de contact</a>
    </div>
  </aside>
</div>
<footer class="footer">
  <div>
    © 2024 IUC. Tous droits réservés • <a href="#">Règlement intérieur</a> • <a href="#">Politique de confidentialité</a>
  </div>
</footer>
</body>
</html>