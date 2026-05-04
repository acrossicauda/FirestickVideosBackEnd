execute dentro do container para instalar e rodar a migration:

docker compose exec php composer install --no-scripts
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
Rotas criadas:

┌────────┬───────────────────────────────┬───────────────────────────────┐
│ Método │             Rota              │           Descrição           │
├────────┼───────────────────────────────┼───────────────────────────────┤
│ GET    │ /api/health                   │ Status da API                 │
├────────┼───────────────────────────────┼───────────────────────────────┤
│ GET    │ /api/categories               │ Lista todas as categorias     │
├────────┼───────────────────────────────┼───────────────────────────────┤
│ GET    │ /api/categories/{slug}/titles │ Títulos por categoria         │
├────────┼───────────────────────────────┼───────────────────────────────┤
│ GET    │ /api/titles                   │ Lista todos os títulos ativos │
├────────┼───────────────────────────────┼───────────────────────────────┤
│ GET    │ /api/titles/{id}              │ Detalhe de um título          │
├────────┼───────────────────────────────┼───────────────────────────────┤
│ GET    │ /api/titles/{id}/videos       │ Episódios de um título        │
├────────┼───────────────────────────────┼───────────────────────────────┤
│ GET    │ /api/videos/{id}              │ Detalhe de um vídeo           │
└────────┴───────────────────────────────┴───────────────────────────────┘
