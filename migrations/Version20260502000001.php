<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260502000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create category, title, title_category and video tables with seed data';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("
            CREATE TABLE category (
                slug VARCHAR(255) NOT NULL,
                name VARCHAR(255) NOT NULL,
                PRIMARY KEY(slug)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`
        ");

        $this->addSql("
            CREATE TABLE title (
                id           VARCHAR(255) NOT NULL,
                name         VARCHAR(255) NOT NULL,
                description  LONGTEXT NOT NULL,
                cover        VARCHAR(255) NOT NULL,
                hero         VARCHAR(255) NOT NULL,
                release_date DATE NOT NULL,
                active       TINYINT(1) NOT NULL,
                type         VARCHAR(50) NOT NULL,
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`
        ");

        $this->addSql("
            CREATE TABLE title_category (
                title_id      VARCHAR(255) NOT NULL,
                category_slug VARCHAR(255) NOT NULL,
                INDEX IDX_TITLE (title_id),
                INDEX IDX_CATEGORY (category_slug),
                PRIMARY KEY(title_id, category_slug),
                CONSTRAINT FK_TITLE FOREIGN KEY (title_id) REFERENCES title (id) ON DELETE CASCADE,
                CONSTRAINT FK_CATEGORY FOREIGN KEY (category_slug) REFERENCES category (slug) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`
        ");

        $this->addSql("
            CREATE TABLE video (
                id             VARCHAR(255) NOT NULL,
                title_id       VARCHAR(255) NOT NULL,
                name           VARCHAR(255) NOT NULL,
                episode_number INT NOT NULL,
                duration       INT NOT NULL,
                description    LONGTEXT NOT NULL,
                video_url      VARCHAR(1024) NOT NULL,
                INDEX IDX_VIDEO_TITLE (title_id),
                PRIMARY KEY(id),
                CONSTRAINT FK_VIDEO_TITLE FOREIGN KEY (title_id) REFERENCES title (id) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`
        ");

        // --- Seeds: categories ---
        $this->addSql("INSERT INTO category (slug, name) VALUES
            ('destaques',    'Em Destaque'),
            ('acao',         'Ação'),
            ('fantasia',     'Fantasia'),
            ('ficcao',       'Ficção Científica'),
            ('aventura',     'Aventura'),
            ('slice-of-life','Slice of Life'),
            ('comedia',      'Comédia')
        ");

        // --- Seeds: titles ---
        $this->addSql("INSERT INTO title (id, name, description, cover, hero, release_date, active, type) VALUES
            ('shadow-blade',    'Shadow Blade',      'Em uma era onde demônios renasceram das cinzas, um samurai amaldiçoado empunha uma katana viva em busca de redenção.',              'shadow-blade',    'shadow-blade',    '2026-04-12', 1, 'series'),
            ('neon-tokyo-2099', 'Neon Tokyo 2099',   'Em uma Tóquio futurista dominada por megacorporações, uma hacker descobre um segredo que pode reescrever a realidade.',             'neon-tokyo',      'neon-tokyo',      '2026-04-08', 1, 'series'),
            ('arcane-academy',  'Arcane Academy',    'Um jovem prodígio entra na academia mais prestigiada de magia e descobre que seu talento esconde um poder antigo.',                 'arcane-academy',  'arcane-academy',  '2026-03-30', 1, 'series'),
            ('iron-titans',     'Iron Titans',       'Pilotos de mechas defendem a última cidade humana contra uma invasão alienígena de proporções titânicas.',                          'iron-titans',     'iron-titans',     '2026-03-22', 1, 'series'),
            ('ramen-days',      'Ramen Days',        'Quatro amigas no último ano do colegial compartilham sonhos, segredos e tigelas de ramen ao pôr-do-sol.',                          'ramen-days',      'ramen-days',      '2026-03-15', 1, 'series'),
            ('stellar-drift',   'Stellar Drift',     'Um astronauta solitário acorda à deriva próximo a um planeta desconhecido — e o que encontra muda a humanidade para sempre.',      'stellar-drift',   'stellar-drift',   '2026-02-28', 1, 'movie')
        ");

        // --- Seeds: title_category ---
        $this->addSql("INSERT INTO title_category (title_id, category_slug) VALUES
            ('shadow-blade',    'acao'),
            ('shadow-blade',    'fantasia'),
            ('shadow-blade',    'destaques'),
            ('neon-tokyo-2099', 'acao'),
            ('neon-tokyo-2099', 'ficcao'),
            ('neon-tokyo-2099', 'destaques'),
            ('arcane-academy',  'fantasia'),
            ('arcane-academy',  'aventura'),
            ('iron-titans',     'acao'),
            ('iron-titans',     'ficcao'),
            ('ramen-days',      'slice-of-life'),
            ('ramen-days',      'comedia'),
            ('stellar-drift',   'ficcao'),
            ('stellar-drift',   'aventura')
        ");

        // --- Seeds: videos ---
        $this->addSql("INSERT INTO video (id, title_id, name, episode_number, duration, description, video_url) VALUES
            ('sb-1', 'shadow-blade',    'A Lâmina Desperta',          1, 1440, 'Hiroshi recebe a katana amaldiçoada e enfrenta seu primeiro demônio.',     'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4'),
            ('sb-2', 'shadow-blade',    'Sombras de Edo',             2, 1380, 'Pistas levam Hiroshi a uma aldeia consumida pela escuridão.',               'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4'),
            ('sb-3', 'shadow-blade',    'O Pacto Quebrado',           3, 1500, 'Um antigo aliado revela uma traição imperdoável.',                          'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4'),
            ('sb-4', 'shadow-blade',    'Filhos do Inferno',          4, 1420, 'Hiroshi descobre a origem da maldição.',                                    'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4'),
            ('nt-1', 'neon-tokyo-2099', 'Conexão Glitch',             1, 1320, 'Yumi invade um servidor proibido e desperta uma IA.',                       'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4'),
            ('nt-2', 'neon-tokyo-2099', 'Chuva de Códigos',           2, 1290, 'Os Caçadores Corporativos estão em seu encalço.',                           'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4'),
            ('nt-3', 'neon-tokyo-2099', 'Distrito Zero',              3, 1410, 'Yumi se esconde no submundo neon de Shibuya.',                              'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerMeltdowns.mp4'),
            ('aa-1', 'arcane-academy',  'Primeiro Feitiço',           1, 1380, 'Kael chega à academia e enfrenta o ritual de entrada.',                     'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4'),
            ('aa-2', 'arcane-academy',  'A Biblioteca Proibida',      2, 1440, 'Um livro selado escolhe Kael como leitor.',                                 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4'),
            ('it-1', 'iron-titans',     'Despertar de Aço',           1, 1500, 'A última cidade humana é atacada.',                                         'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4'),
            ('it-2', 'iron-titans',     'Operação Trovão',            2, 1470, 'O esquadrão monta um contra-ataque.',                                       'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/VolkswagenGTIReview.mp4'),
            ('rd-1', 'ramen-days',      'Tigela de Verão',            1, 1260, 'As quatro amigas inauguram o ano letivo.',                                  'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/WeAreGoingOnBullrun.mp4'),
            ('rd-2', 'ramen-days',      'Confissões ao Pôr-do-Sol',   2, 1290, 'Sayuri revela um segredo guardado há anos.',                                'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/WhatCarCanYouGetForAGrand.mp4'),
            ('sd-1', 'stellar-drift',   'Stellar Drift',              1, 5400, 'Um astronauta acorda à deriva e enfrenta o desconhecido.',                  'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4')
        ");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE title_category');
        $this->addSql('DROP TABLE video');
        $this->addSql('DROP TABLE title');
        $this->addSql('DROP TABLE category');
    }
}
