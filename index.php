<?php
// Leitura de variáveis de ambiente típicas de PaaS
$port = getenv('PORT') ?: '8080';
$appEnv = getenv('APP_ENV') ?: 'production';
$course = "Infraestruturas em TI on‑premise e em nuvem";
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Demo PaaS (Koyeb) — PHP</title>
  <link rel="stylesheet" href="/style.css" />
</head>
<body>
  <main class="container">
    <header class="header">
      <h1>Demo PaaS (Koyeb) — PHP ✅</h1>
      <p class="subtitle">Disciplina: <strong><?= htmlspecialchars($course) ?></strong></p>
    </header>

    <section class="card">
      <h2>O que foi feito</h2>
      <p>Aplicação PHP mínima implantada em <strong>PaaS</strong> (Koyeb). A plataforma gerencia a infraestrutura (provisionamento, TLS, roteamento, logs), enquanto o app apenas responde HTTP usando o servidor embutido do PHP.</p>
      <ul>
        <li>Deploy contínuo via Git (cada <code>git push</code> gera novo deploy)</li>
        <li>Leitura de variáveis de ambiente (<code>PORT</code>, <code>APP_ENV</code>)</li>
        <li>Endpoint de saúde: <a href="/health.php"><code>/health.php</code></a></li>
        <li>(Opcional) DBaaS: conectar a um Postgres gerenciado com <code>DATABASE_URL</code></li>
      </ul>
    </section>

    <section class="card">
      <h2>Contexto didático</h2>
      <div class="grid">
        <div>
          <h3>IaaS</h3>
          <p>Infraestrutura como serviço. Você gerencia SO, patches, firewall, backups. Ex.: rodar seu PHP em uma VM.</p>
        </div>
        <div>
          <h3>PaaS</h3>
          <p>Plataforma como serviço. A plataforma gerencia a base (runtime, escala, HTTPS). Você foca no código. Ex.: Koyeb, Render, Railway.</p>
        </div>
        <div>
          <h3>DBaaS</h3>
          <p>Banco como serviço (subtipo de PaaS). Postgres gerenciado com backups e HA oferecidos pelo provedor.</p>
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Status da Aplicação</h2>
      <ul class="kv">
        <li><span>PORT:</span> <code><?= htmlspecialchars($port) ?></code></li>
        <li><span>APP_ENV:</span> <code><?= htmlspecialchars($appEnv) ?></code></li>
        <li><span>Health:</span> <a href="/health.php">/health.php</a></li>
      </ul>
      <p class="note">Observação: Em PaaS, a variável <code>PORT</code> é definida pela plataforma. O app deve escutar em <code>0.0.0.0:$PORT</code>.</p>
    </section>

    <footer class="footer">
      <p>Exercício para a disciplina <strong><?= htmlspecialchars($course) ?></strong>. Autor: (preencha seu nome).</p>
    </footer>
  </main>
</body>
</html>
