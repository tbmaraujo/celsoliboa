FROM php:8.3-cli
WORKDIR /app
COPY . .
# Inicia o servidor embutido do PHP servindo a pasta atual; respeita $PORT (padrão 8080 localmente)
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8080} -t ."]
