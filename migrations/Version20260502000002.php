<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260502000002 extends AbstractMigration
{
    // Title UUIDs
    private const T1 = 'a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a01'; // shadow-blade
    private const T2 = 'a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a02'; // neon-tokyo-2099
    private const T3 = 'a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a03'; // arcane-academy
    private const T4 = 'a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a04'; // iron-titans
    private const T5 = 'a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a05'; // ramen-days
    private const T6 = 'a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a06'; // stellar-drift

    // Video UUIDs
    private const V_SB1 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b01';
    private const V_SB2 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b02';
    private const V_SB3 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b03';
    private const V_SB4 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b04';
    private const V_NT1 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b05';
    private const V_NT2 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b06';
    private const V_NT3 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b07';
    private const V_AA1 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b08';
    private const V_AA2 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b09';
    private const V_IT1 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b10';
    private const V_IT2 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b11';
    private const V_RD1 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b12';
    private const V_RD2 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b13';
    private const V_SD1 = 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380b14';

    public function getDescription(): string
    {
        return 'Recreate tables using UUID for title and video primary keys';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('SET FOREIGN_KEY_CHECKS = 0');
        $this->addSql('DROP TABLE IF EXISTS title_category');
        $this->addSql('DROP TABLE IF EXISTS video');
        $this->addSql('DROP TABLE IF EXISTS title');
        $this->addSql('DROP TABLE IF EXISTS category');
        $this->addSql('SET FOREIGN_KEY_CHECKS = 1');

        $this->addSql("
            CREATE TABLE category (
                slug VARCHAR(255) NOT NULL,
                name VARCHAR(255) NOT NULL,
                PRIMARY KEY(slug)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`
        ");

        $this->addSql("
            CREATE TABLE title (
                id           CHAR(36) NOT NULL COMMENT '(DC2Type:guid)',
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
                title_id      CHAR(36) NOT NULL,
                category_slug VARCHAR(255) NOT NULL,
                INDEX IDX_TITLE (title_id),
                INDEX IDX_CATEGORY (category_slug),
                PRIMARY KEY(title_id, category_slug),
                CONSTRAINT FK_TC_TITLE    FOREIGN KEY (title_id)      REFERENCES title (id)    ON DELETE CASCADE,
                CONSTRAINT FK_TC_CATEGORY FOREIGN KEY (category_slug) REFERENCES category (slug) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`
        ");

        $this->addSql("
            CREATE TABLE video (
                id             CHAR(36) NOT NULL COMMENT '(DC2Type:guid)',
                title_id       CHAR(36) NOT NULL,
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
            ('" . self::T1 . "', 'Shadow Blade',    'Em uma era onde demônios renasceram das cinzas, um samurai amaldiçoado empunha uma katana viva em busca de redenção.',              'shadow-blade',   'shadow-blade',   '2026-04-12', 1, 'series'),
            ('" . self::T2 . "', 'Neon Tokyo 2099', 'Em uma Tóquio futurista dominada por megacorporações, uma hacker descobre um segredo que pode reescrever a realidade.',             'neon-tokyo',     'neon-tokyo',     '2026-04-08', 1, 'series'),
            ('" . self::T3 . "', 'Arcane Academy',  'Um jovem prodígio entra na academia mais prestigiada de magia e descobre que seu talento esconde um poder antigo.',                 'arcane-academy', 'arcane-academy', '2026-03-30', 1, 'series'),
            ('" . self::T4 . "', 'Iron Titans',     'Pilotos de mechas defendem a última cidade humana contra uma invasão alienígena de proporções titânicas.',                          'iron-titans',    'iron-titans',    '2026-03-22', 1, 'series'),
            ('" . self::T5 . "', 'Ramen Days',      'Quatro amigas no último ano do colegial compartilham sonhos, segredos e tigelas de ramen ao pôr-do-sol.',                          'ramen-days',     'ramen-days',     '2026-03-15', 1, 'series'),
            ('" . self::T6 . "', 'Stellar Drift',   'Um astronauta solitário acorda à deriva próximo a um planeta desconhecido — e o que encontra muda a humanidade para sempre.',      'stellar-drift',  'stellar-drift',  '2026-02-28', 1, 'movie')
        ");

        // --- Seeds: title_category ---
        $this->addSql("INSERT INTO title_category (title_id, category_slug) VALUES
            ('" . self::T1 . "', 'acao'),
            ('" . self::T1 . "', 'fantasia'),
            ('" . self::T1 . "', 'destaques'),
            ('" . self::T2 . "', 'acao'),
            ('" . self::T2 . "', 'ficcao'),
            ('" . self::T2 . "', 'destaques'),
            ('" . self::T3 . "', 'fantasia'),
            ('" . self::T3 . "', 'aventura'),
            ('" . self::T4 . "', 'acao'),
            ('" . self::T4 . "', 'ficcao'),
            ('" . self::T5 . "', 'slice-of-life'),
            ('" . self::T5 . "', 'comedia'),
            ('" . self::T6 . "', 'ficcao'),
            ('" . self::T6 . "', 'aventura')
        ");

        // --- Seeds: videos ---
        $this->addSql("INSERT INTO video (id, title_id, name, episode_number, duration, description, video_url) VALUES
            ('" . self::V_SB1 . "', '" . self::T1 . "', 'A Lâmina Desperta',        1, 1440, 'Hiroshi recebe a katana amaldiçoada e enfrenta seu primeiro demônio.',  'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4'),
            ('" . self::V_SB2 . "', '" . self::T1 . "', 'Sombras de Edo',           2, 1380, 'Pistas levam Hiroshi a uma aldeia consumida pela escuridão.',            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4'),
            ('" . self::V_SB3 . "', '" . self::T1 . "', 'O Pacto Quebrado',         3, 1500, 'Um antigo aliado revela uma traição imperdoável.',                       'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4'),
            ('" . self::V_SB4 . "', '" . self::T1 . "', 'Filhos do Inferno',        4, 1420, 'Hiroshi descobre a origem da maldição.',                                 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4'),
            ('" . self::V_NT1 . "', '" . self::T2 . "', 'Conexão Glitch',           1, 1320, 'Yumi invade um servidor proibido e desperta uma IA.',                    'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4'),
            ('" . self::V_NT2 . "', '" . self::T2 . "', 'Chuva de Códigos',         2, 1290, 'Os Caçadores Corporativos estão em seu encalço.',                        'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4'),
            ('" . self::V_NT3 . "', '" . self::T2 . "', 'Distrito Zero',            3, 1410, 'Yumi se esconde no submundo neon de Shibuya.',                           'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerMeltdowns.mp4'),
            ('" . self::V_AA1 . "', '" . self::T3 . "', 'Primeiro Feitiço',         1, 1380, 'Kael chega à academia e enfrenta o ritual de entrada.',                  'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4'),
            ('" . self::V_AA2 . "', '" . self::T3 . "', 'A Biblioteca Proibida',    2, 1440, 'Um livro selado escolhe Kael como leitor.',                              'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4'),
            ('" . self::V_IT1 . "', '" . self::T4 . "', 'Despertar de Aço',         1, 1500, 'A última cidade humana é atacada.',                                      'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4'),
            ('" . self::V_IT2 . "', '" . self::T4 . "', 'Operação Trovão',          2, 1470, 'O esquadrão monta um contra-ataque.',                                    'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/VolkswagenGTIReview.mp4'),
            ('" . self::V_RD1 . "', '" . self::T5 . "', 'Tigela de Verão',          1, 1260, 'As quatro amigas inauguram o ano letivo.',                               'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/WeAreGoingOnBullrun.mp4'),
            ('" . self::V_RD2 . "', '" . self::T5 . "', 'Confissões ao Pôr-do-Sol', 2, 1290, 'Sayuri revela um segredo guardado há anos.',                             'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/WhatCarCanYouGetForAGrand.mp4'),
            ('" . self::V_SD1 . "', '" . self::T6 . "', 'Stellar Drift',            1, 5400, 'Um astronauta acorda à deriva e enfrenta o desconhecido.',               'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4')
        ");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('SET FOREIGN_KEY_CHECKS = 0');
        $this->addSql('DROP TABLE IF EXISTS title_category');
        $this->addSql('DROP TABLE IF EXISTS video');
        $this->addSql('DROP TABLE IF EXISTS title');
        $this->addSql('DROP TABLE IF EXISTS category');
        $this->addSql('SET FOREIGN_KEY_CHECKS = 1');
    }
}
