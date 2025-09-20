# Demo PaaS (Koyeb) — PHP

Este repositório demonstra um **deploy PaaS** no **Koyeb** para a disciplina **"Infraestruturas em TI on‑premise e em nuvem"**.

## O que está aqui
- `index.php`: Página HTML com explicação do exercício (IaaS vs PaaS vs DBaaS), leitura de variáveis de ambiente e links de verificação.
- `health.php`: Endpoint de saúde (responde JSON `{"status":"ok"}`).
- `style.css`: Estilos simples para a página.
- `Dockerfile`: (opcional) Executa o servidor embutido do PHP ouvindo `0.0.0.0:$PORT`.

## Como usar no Koyeb (PaaS)
1. **Crie um repositório público** no GitHub e suba estes arquivos.
2. No Koyeb, clique **Create App → Add Service → GitHub** e selecione seu repo.
3. **Instance type:** escolha *Free* para o teste.
4. (Opcional) Em **Environment / Secrets**, defina `APP_ENV=production`.
5. Deploy — a plataforma cuida de build, roteamento, TLS e logs.

> Dica: Se preferir utilizar o `Dockerfile`, o Koyeb detecta e constrói automaticamente.
> Caso não use Docker, você pode configurar o comando de execução como `php -S 0.0.0.0:${PORT} -t .`.
