<?php
// Common helpers for Newinky - Czech News Aggregator

declare(strict_types=1);

ini_set('display_errors', '0'); // Prevent warnings from breaking JSON responses
error_reporting(E_ALL & ~E_DEPRECATED); // Suppress deprecation warnings specifically

const HN_CACHE_DIR = __DIR__ . '/../cache';
const HN_CACHE_TTL = 120; // seconds

// Categories definition
const HN_CATEGORIES = [
    'domaci' => ['name' => 'Domácí', 'icon' => 'home', 'color' => '#3b82f6'],
    'politika' => ['name' => 'Politika', 'icon' => 'mic', 'color' => '#b91c1c'],
    'zahranicni' => ['name' => 'Zahraniční', 'icon' => 'globe', 'color' => '#8b5cf6'],
    'ekonomika' => ['name' => 'Ekonomika', 'icon' => 'trending-up', 'color' => '#10b981'],
    'technologie' => ['name' => 'Technologie', 'icon' => 'cpu', 'color' => '#6366f1'],
    'sport' => ['name' => 'Sport', 'icon' => 'activity', 'color' => '#f59e0b'],
    'veda' => ['name' => 'Věda & Zdraví', 'icon' => 'heart', 'color' => '#ec4899'],
    'kultura' => ['name' => 'Kultura', 'icon' => 'music', 'color' => '#f97316'],
    'auto' => ['name' => 'Auto-moto', 'icon' => 'truck', 'color' => '#64748b'],
    'hry' => ['name' => 'Hry', 'icon' => 'gamepad', 'color' => '#8b5cf6'],
    'hudba' => ['name' => 'Hudba', 'icon' => 'headphones', 'color' => '#ec4899'],
    'cestovani' => ['name' => 'Cestování', 'icon' => 'plane', 'color' => '#0ea5e9'],
    'filmy' => ['name' => 'Filmy & Seriály', 'icon' => 'film', 'color' => '#dc2626'],
];

// Source trustworthiness ratings (1-10, higher = more reliable)
const HN_SOURCE_TRUST = [
    // Veřejnoprávní média - nejvyšší důvěra
    'ČT24' => 10,
    'ČT24 Svět' => 10,
    'iROZHLAS' => 10,
    
    // Kvalitní zpravodajství
    'Hospodářské noviny' => 9,
    'Aktuálně.cz' => 8,
    'Aktuálně Svět' => 8,
    'Aktuálně Sport' => 8,
    'Aktuálně Kultura' => 8,
    'Seznam Zprávy' => 8,
    'Deník.cz' => 8,
    'Deník N' => 9,
    'Respekt' => 9,
    'HlídacíPes.org' => 8,
    
    // Velká média - dobrá úroveň
    'iDNES.cz' => 7,
    'iDNES Svět' => 7,
    'iDNES Finance' => 7,
    'iDNES Sport' => 7,
    'iDNES Kultura' => 7,
    'iDNES Technet' => 7,
    'iDNES Auto' => 7,
    'iDNES Zdraví' => 7,
    'Novinky.cz' => 7,
    'Novinky Svět' => 7,
    'Novinky Sport' => 7,
    'Novinky Kultura' => 7,
    'Novinky Věda' => 7,
    'TN.cz' => 6,
    'CNN Prima News' => 7,
    
    // Seznam.cz média
    'Seznam Zprávy Sport' => 7,
    'Stream.cz' => 6,
    'ProŽeny.cz' => 6,
    'Proženy.cz' => 6,
    'Super.cz' => 5,
    
    // Politické / Názorové
    'Echo24' => 7,
    'Forum24' => 6,
    'Neovlivní.cz' => 7,
    'Reflex' => 6,
    'Parlamentní listy' => 4,
    
    // Odborná média
    'E15.cz' => 7,
    'Peníze.cz' => 7,
    'Podnikatel.cz' => 6,
    'Lupa.cz' => 8,
    'Root.cz' => 8,
    'Zive.cz' => 7,
    'CzechCrunch' => 7,
    'Cnews.cz' => 6,
    'Mobilmania' => 6,
    'Svět hardware' => 7,
    'Diit.cz' => 6,
    'Svět Androida' => 7,
    'Letem světem Applem' => 7,
    'Jablíčkář.cz' => 6,
    'CDR.cz' => 7,
    'Computerworld.cz' => 7,
    
    // Sport
    'iSport.cz' => 6,
    'Sport.cz' => 6,
    'Hokej.cz' => 7,
    'F1sport.cz' => 6,
    
    // Věda & Zdraví
    'Osel.cz' => 8,
    'VTM.cz' => 7,
    'Zdravotnický deník' => 8,
    
    // Kultura
    'ČSFD Blog' => 7,
    'Kinobox' => 6,
    
    // Auto
    'Auto.cz' => 7,
    'Autorevue' => 7,
    'Autoforum.cz' => 6,
    'Garáž.cz' => 6,
    'Motorkáři.cz' => 6,
    
    // Bulvár - nižší důvěra
    'Blesk.cz' => 4,
    
    // Herní média - CZ
    'Hrej.cz' => 7,
    'Games.cz' => 7,
    'Zing.cz' => 6,
    'Vortex' => 6,
    'Doupě.cz' => 6,
    
    // Hudební média - CZ
    'iDNES Hudba' => 7,
    'Musicserver.cz' => 6,
    'FullMoon.cz' => 6,
    'Headliner.cz' => 6,
    'RockZone.cz' => 6,
];

function hn_get_trust(string $sourceName): int
{
    return HN_SOURCE_TRUST[$sourceName] ?? 5;
}

function hn_categories(): array
{
    return HN_CATEGORIES;
}

function hn_sources(): array
{
    return [
        // === DOMÁCÍ ===
        ['name' => 'Novinky.cz', 'url' => 'https://www.novinky.cz/rss', 'color' => '#cc0000', 'category' => 'domaci', 'icon' => 'https://www.novinky.cz/favicon.ico'],
        ['name' => 'iDNES.cz', 'url' => 'https://servis.idnes.cz/rss.aspx?c=zpravodaj', 'color' => '#1a1a8c', 'category' => 'domaci', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Aktuálně.cz', 'url' => 'https://www.aktualne.cz/rss/', 'color' => '#e31e24', 'category' => 'domaci', 'icon' => 'https://www.aktualne.cz/favicon.ico'],
        ['name' => 'Seznam Zprávy', 'url' => 'https://www.seznamzpravy.cz/rss', 'color' => '#cc0000', 'category' => 'domaci', 'icon' => 'https://www.seznamzpravy.cz/apple-touch-icon.png'],
        ['name' => 'Deník.cz', 'url' => 'https://www.denik.cz/rss/zpravy.html', 'color' => '#0066b3', 'category' => 'domaci', 'icon' => 'https://www.denik.cz/favicon.ico'],
        ['name' => 'ČT24', 'url' => 'https://ct24.ceskatelevize.cz/rss/hlavni-zpravy', 'color' => '#005ca9', 'category' => 'domaci', 'icon' => 'https://ct24.ceskatelevize.cz/favicon.ico'],
        ['name' => 'iROZHLAS', 'url' => 'https://www.irozhlas.cz/rss/irozhlas', 'color' => '#00a7e1', 'category' => 'domaci', 'icon' => 'https://www.irozhlas.cz/favicon.ico'],
        ['name' => 'Blesk.cz', 'url' => 'https://www.blesk.cz/rss', 'color' => '#ff0000', 'category' => 'domaci', 'icon' => 'https://www.blesk.cz/favicon.ico'],
        ['name' => 'TN.cz', 'url' => 'https://tn.nova.cz/rss', 'color' => '#003399', 'category' => 'domaci', 'icon' => 'https://tn.nova.cz/favicon.ico'],
        ['name' => 'CNN Prima News', 'url' => 'https://cnn.iprima.cz/rss', 'color' => '#ff0000', 'category' => 'domaci', 'icon' => 'https://cnn.iprima.cz/favicon.ico'],

        // === POLITIKA ===
        ['name' => 'Deník N', 'url' => 'https://denikn.cz/rss', 'color' => '#f03e3e', 'category' => 'politika', 'icon' => 'https://denikn.cz/favicon.ico'],
        ['name' => 'Echo24', 'url' => 'https://www.echo24.cz/rss', 'color' => '#000000', 'category' => 'politika', 'icon' => 'https://www.echo24.cz/favicon.ico'],
        ['name' => 'Forum24', 'url' => 'https://www.forum24.cz/feed', 'color' => '#000000', 'category' => 'politika', 'icon' => 'https://www.forum24.cz/favicon.ico'],
        ['name' => 'HlídacíPes.org', 'url' => 'https://hlidacipes.org/feed/', 'color' => '#f59e0b', 'category' => 'politika', 'icon' => 'https://hlidacipes.org/favicon.ico'],
        ['name' => 'Neovlivní.cz', 'url' => 'https://neovlivni.cz/feed/', 'color' => '#dc2626', 'category' => 'politika', 'icon' => 'https://neovlivni.cz/favicon.ico'],
        ['name' => 'Respekt', 'url' => 'https://www.respekt.cz/rss', 'color' => '#000000', 'category' => 'politika', 'icon' => 'https://www.respekt.cz/favicon.ico'],
        ['name' => 'Reflex', 'url' => 'https://www.reflex.cz/rss', 'color' => '#d00000', 'category' => 'politika', 'icon' => 'https://www.reflex.cz/favicon.ico'],
        ['name' => 'Parlamentní listy', 'url' => 'https://www.parlamentnilisty.cz/rss/zpravy', 'color' => '#008000', 'category' => 'politika', 'icon' => 'https://www.parlamentnilisty.cz/favicon.ico'],
        
        // === ZAHRANIČNÍ ===
        ['name' => 'Novinky Svět', 'url' => 'https://www.novinky.cz/rss/zahranicni', 'color' => '#cc0000', 'category' => 'zahranicni', 'icon' => 'https://www.novinky.cz/favicon.ico'],
        ['name' => 'iDNES Svět', 'url' => 'https://servis.idnes.cz/rss.aspx?c=zahranicni', 'color' => '#1a1a8c', 'category' => 'zahranicni', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'ČT24 Svět', 'url' => 'https://ct24.ceskatelevize.cz/rss/svet', 'color' => '#005ca9', 'category' => 'zahranicni', 'icon' => 'https://ct24.ceskatelevize.cz/favicon.ico'],
        ['name' => 'Aktuálně Svět', 'url' => 'https://www.aktualne.cz/rss/zahranici/', 'color' => '#e31e24', 'category' => 'zahranicni', 'icon' => 'https://www.aktualne.cz/favicon.ico'],
        
        // === EKONOMIKA ===
        ['name' => 'E15.cz', 'url' => 'https://www.e15.cz/rss', 'color' => '#1e3a5f', 'category' => 'ekonomika', 'icon' => 'https://www.e15.cz/favicon.ico'],
        ['name' => 'Hospodářské noviny', 'url' => 'https://hn.cz/rss', 'color' => '#003366', 'category' => 'ekonomika', 'icon' => 'https://hn.cz/favicon.ico'],
        ['name' => 'Peníze.cz', 'url' => 'https://www.penize.cz/rss', 'color' => '#00a651', 'category' => 'ekonomika', 'icon' => 'https://www.penize.cz/favicon.ico'],
        ['name' => 'iDNES Finance', 'url' => 'https://servis.idnes.cz/rss.aspx?c=ekonomika', 'color' => '#1a1a8c', 'category' => 'ekonomika', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Podnikatel.cz', 'url' => 'https://www.podnikatel.cz/rss/', 'color' => '#ff6600', 'category' => 'ekonomika', 'icon' => 'https://www.podnikatel.cz/favicon.ico'],
        
        // === TECHNOLOGIE ===
        ['name' => 'Zive.cz', 'url' => 'https://www.zive.cz/rss/sc-47/', 'color' => '#10b981', 'category' => 'technologie', 'icon' => 'https://www.zive.cz/favicon.ico'],
        ['name' => 'Lupa.cz', 'url' => 'https://www.lupa.cz/rss/clanky/', 'color' => '#f59e0b', 'category' => 'technologie', 'icon' => 'https://www.lupa.cz/favicon.ico'],
        ['name' => 'Root.cz', 'url' => 'https://www.root.cz/rss/clanky/', 'color' => '#ef4444', 'category' => 'technologie', 'icon' => 'https://www.root.cz/favicon.ico'],
        ['name' => 'CzechCrunch', 'url' => 'https://cc.cz/feed/', 'color' => '#8b5cf6', 'category' => 'technologie', 'icon' => 'https://cc.cz/favicon.ico'],
        ['name' => 'Cnews.cz', 'url' => 'https://www.cnews.cz/rss', 'color' => '#ec4899', 'category' => 'technologie', 'icon' => 'https://www.cnews.cz/favicon.ico'],
        ['name' => 'iDNES Technet', 'url' => 'https://servis.idnes.cz/rss.aspx?c=technet', 'color' => '#06b6d4', 'category' => 'technologie', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Mobilmania', 'url' => 'https://www.mobilmania.cz/rss/sc-47/', 'color' => '#3b82f6', 'category' => 'technologie', 'icon' => 'https://www.mobilmania.cz/favicon.ico'],
        ['name' => 'Svět hardware', 'url' => 'https://www.svethardware.cz/rss.xml', 'color' => '#64748b', 'category' => 'technologie', 'icon' => 'https://www.svethardware.cz/favicon.ico'],
        ['name' => 'Diit.cz', 'url' => 'https://diit.cz/rss.xml', 'color' => '#0ea5e9', 'category' => 'technologie', 'icon' => 'https://diit.cz/favicon.ico'],
        ['name' => 'Svět Androida', 'url' => 'https://www.svetandroida.cz/feed/', 'color' => '#3ddc84', 'category' => 'technologie', 'icon' => 'https://www.svetandroida.cz/favicon.ico'],
        ['name' => 'Letem světem Applem', 'url' => 'https://www.letemsvetemapplem.eu/feed/', 'color' => '#a3a3a3', 'category' => 'technologie', 'icon' => 'https://www.letemsvetemapplem.eu/favicon.ico'],
        ['name' => 'Jablíčkář.cz', 'url' => 'https://jablickar.cz/feed/', 'color' => '#000000', 'category' => 'technologie', 'icon' => 'https://jablickar.cz/favicon.ico'],
        ['name' => 'CDR.cz', 'url' => 'https://cdr.cz/rss', 'color' => '#1e40af', 'category' => 'technologie', 'icon' => 'https://cdr.cz/favicon.ico'],
        ['name' => 'Computerworld.cz', 'url' => 'https://computerworld.cz/rss', 'color' => '#dc2626', 'category' => 'technologie', 'icon' => 'https://computerworld.cz/favicon.ico'],
        
        // === SPORT ===
        ['name' => 'iSport.cz', 'url' => 'https://isport.blesk.cz/rss', 'color' => '#16a34a', 'category' => 'sport', 'icon' => 'https://isport.blesk.cz/favicon.ico'],
        ['name' => 'Sport.cz', 'url' => 'https://www.sport.cz/rss.xml', 'color' => '#dc2626', 'category' => 'sport', 'icon' => 'https://www.sport.cz/favicon.ico'],
        ['name' => 'iDNES Sport', 'url' => 'https://servis.idnes.cz/rss.aspx?c=sport', 'color' => '#1a1a8c', 'category' => 'sport', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Aktuálně Sport', 'url' => 'https://www.aktualne.cz/rss/sport/', 'color' => '#e31e24', 'category' => 'sport', 'icon' => 'https://www.aktualne.cz/favicon.ico'],
        ['name' => 'Novinky Sport', 'url' => 'https://www.novinky.cz/rss/sport', 'color' => '#cc0000', 'category' => 'sport', 'icon' => 'https://www.novinky.cz/favicon.ico'],
        ['name' => 'Hokej.cz', 'url' => 'https://www.hokej.cz/rss', 'color' => '#0369a1', 'category' => 'sport', 'icon' => 'https://www.hokej.cz/favicon.ico'],
        ['name' => 'F1sport.cz', 'url' => 'https://f1sport.auto.cz/rss', 'color' => '#dc2626', 'category' => 'sport', 'icon' => 'https://f1sport.auto.cz/favicon.ico'],
        ['name' => 'Seznam Zprávy Sport', 'url' => 'https://www.seznamzpravy.cz/rss/sport', 'color' => '#cc0000', 'category' => 'sport', 'icon' => 'https://www.seznamzpravy.cz/apple-touch-icon.png'],
        
        // === VĚDA & ZDRAVÍ ===
        ['name' => 'Osel.cz', 'url' => 'https://www.osel.cz/rss.php', 'color' => '#7c3aed', 'category' => 'veda', 'icon' => 'https://www.osel.cz/favicon.ico'],
        ['name' => 'VTM.cz', 'url' => 'https://vtm.zive.cz/rss/sc-47/', 'color' => '#0891b2', 'category' => 'veda', 'icon' => 'https://vtm.zive.cz/favicon.ico'],
        ['name' => 'iDNES Zdraví', 'url' => 'https://servis.idnes.cz/rss.aspx?c=zdravi', 'color' => '#1a1a8c', 'category' => 'veda', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Novinky Věda', 'url' => 'https://www.novinky.cz/rss/veda-skoly', 'color' => '#cc0000', 'category' => 'veda', 'icon' => 'https://www.novinky.cz/favicon.ico'],
        ['name' => 'Zdravotnický deník', 'url' => 'https://www.zdravotnickydenik.cz/feed/', 'color' => '#059669', 'category' => 'veda', 'icon' => 'https://www.zdravotnickydenik.cz/favicon.ico'],
        
        // === KULTURA ===
        ['name' => 'iDNES Kultura', 'url' => 'https://servis.idnes.cz/rss.aspx?c=kultura', 'color' => '#1a1a8c', 'category' => 'kultura', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Novinky Kultura', 'url' => 'https://www.novinky.cz/rss/kultura', 'color' => '#cc0000', 'category' => 'kultura', 'icon' => 'https://www.novinky.cz/favicon.ico'],
        ['name' => 'Aktuálně Kultura', 'url' => 'https://www.aktualne.cz/rss/kultura/', 'color' => '#e31e24', 'category' => 'kultura', 'icon' => 'https://www.aktualne.cz/favicon.ico'],
        ['name' => 'ČSFD Blog', 'url' => 'https://www.csfd.cz/rss/novinky/', 'color' => '#ba1f1f', 'category' => 'kultura', 'icon' => 'https://www.csfd.cz/favicon.ico'],
        ['name' => 'Kinobox', 'url' => 'https://www.kinobox.cz/rss/', 'color' => '#f97316', 'category' => 'kultura', 'icon' => 'https://www.kinobox.cz/favicon.ico'],
        ['name' => 'ProŽeny.cz', 'url' => 'https://www.prozeny.cz/rss/', 'color' => '#ec4899', 'category' => 'kultura', 'icon' => 'https://www.prozeny.cz/favicon.ico'],
        ['name' => 'Super.cz', 'url' => 'https://www.super.cz/rss/', 'color' => '#f43f5e', 'category' => 'kultura', 'icon' => 'https://www.super.cz/favicon.ico'],
        
        // === AUTO-MOTO ===
        ['name' => 'Auto.cz', 'url' => 'https://www.auto.cz/rss', 'color' => '#1e40af', 'category' => 'auto', 'icon' => 'https://www.auto.cz/favicon.ico'],
        ['name' => 'Autorevue', 'url' => 'https://www.autorevue.cz/rss', 'color' => '#dc2626', 'category' => 'auto', 'icon' => 'https://www.autorevue.cz/favicon.ico'],
        ['name' => 'Autoforum.cz', 'url' => 'https://www.autoforum.cz/rss/', 'color' => '#2563eb', 'category' => 'auto', 'icon' => 'https://www.autoforum.cz/favicon.ico'],
        ['name' => 'iDNES Auto', 'url' => 'https://servis.idnes.cz/rss.aspx?c=auto', 'color' => '#1a1a8c', 'category' => 'auto', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Garáž.cz', 'url' => 'https://www.garaz.cz/rss/', 'color' => '#374151', 'category' => 'auto', 'icon' => 'https://www.garaz.cz/favicon.ico'],
        ['name' => 'Motorkáři.cz', 'url' => 'https://www.motorkari.cz/rss/', 'color' => '#78350f', 'category' => 'auto', 'icon' => 'https://www.motorkari.cz/favicon.ico'],
        
        // === HRY (České) ===
        ['name' => 'Hrej.cz', 'url' => 'https://www.hrej.cz/rss/', 'color' => '#7c3aed', 'category' => 'hry', 'icon' => 'https://www.hrej.cz/favicon.ico'],
        ['name' => 'Games.cz', 'url' => 'https://games.tiscali.cz/rss/', 'color' => '#dc2626', 'category' => 'hry', 'icon' => 'https://games.tiscali.cz/favicon.ico'],
        ['name' => 'Zing.cz', 'url' => 'https://www.zing.cz/rss/', 'color' => '#f59e0b', 'category' => 'hry', 'icon' => 'https://www.zing.cz/favicon.ico'],
        ['name' => 'Vortex', 'url' => 'https://www.vortex.cz/feed/', 'color' => '#3b82f6', 'category' => 'hry', 'icon' => 'https://www.vortex.cz/favicon.ico'],
        ['name' => 'Doupě.cz', 'url' => 'https://www.doupe.cz/rss', 'color' => '#10b981', 'category' => 'hry', 'icon' => 'https://www.doupe.cz/favicon.ico'],
        
        // === HUDBA (České) ===
        ['name' => 'iDNES Hudba', 'url' => 'https://servis.idnes.cz/rss.aspx?c=hudba', 'color' => '#1a1a8c', 'category' => 'hudba', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Musicserver.cz', 'url' => 'https://musicserver.cz/rss/', 'color' => '#ef4444', 'category' => 'hudba', 'icon' => 'https://musicserver.cz/favicon.ico'],
        ['name' => 'FullMoon.cz', 'url' => 'https://fullmoon.cz/feed/', 'color' => '#1e293b', 'category' => 'hudba', 'icon' => 'https://fullmoon.cz/favicon.ico'],
        ['name' => 'Headliner.cz', 'url' => 'https://headliner.cz/feed/', 'color' => '#f59e0b', 'category' => 'hudba', 'icon' => 'https://headliner.cz/favicon.ico'],
        ['name' => 'RockZone.cz', 'url' => 'https://www.rockzone.cz/rss/', 'color' => '#dc2626', 'category' => 'hudba', 'icon' => 'https://www.rockzone.cz/favicon.ico'],
        
        // === CESTOVÁNÍ ===
        ['name' => 'iDNES Cestování', 'url' => 'https://servis.idnes.cz/rss.aspx?c=cestovani', 'color' => '#1a1a8c', 'category' => 'cestovani', 'icon' => 'https://www.idnes.cz/visual/favicons/favicon-32x32.png'],
        ['name' => 'Kudy z nudy', 'url' => 'https://www.kudyznudy.cz/rss', 'color' => '#22c55e', 'category' => 'cestovani', 'icon' => 'https://www.kudyznudy.cz/favicon.ico'],
        ['name' => 'Treking.cz', 'url' => 'https://www.treking.cz/rss/clanky.xml', 'color' => '#059669', 'category' => 'cestovani', 'icon' => 'https://www.treking.cz/favicon.ico'],
        ['name' => 'eMimino Cestování', 'url' => 'https://www.emimino.cz/rss/clanky/cestovani/', 'color' => '#f472b6', 'category' => 'cestovani', 'icon' => 'https://www.emimino.cz/favicon.ico'],
        ['name' => 'Podróże National Geographic', 'url' => 'https://www.nationalgeographic.cz/rss/', 'color' => '#fbbf24', 'category' => 'cestovani', 'icon' => 'https://www.nationalgeographic.cz/favicon.ico'],
        
        // === FILMY & SERIÁLY ===
        ['name' => 'ČSFD Novinky', 'url' => 'https://www.csfd.cz/rss/novinky/', 'color' => '#ba1f1f', 'category' => 'filmy', 'icon' => 'https://www.csfd.cz/favicon.ico'],
        ['name' => 'Kinobox', 'url' => 'https://www.kinobox.cz/rss/', 'color' => '#f97316', 'category' => 'filmy', 'icon' => 'https://www.kinobox.cz/favicon.ico'],
        ['name' => 'MovieZone', 'url' => 'https://www.moviezone.cz/rss/', 'color' => '#dc2626', 'category' => 'filmy', 'icon' => 'https://www.moviezone.cz/favicon.ico'],
        ['name' => 'FilmToro', 'url' => 'https://www.filmtoro.cz/rss', 'color' => '#6366f1', 'category' => 'filmy', 'icon' => 'https://www.filmtoro.cz/favicon.ico'],
        ['name' => 'Edna.cz', 'url' => 'https://www.edna.cz/rss/', 'color' => '#8b5cf6', 'category' => 'filmy', 'icon' => 'https://www.edna.cz/favicon.ico'],
        ['name' => 'Filmserver', 'url' => 'https://filmserver.cz/rss/', 'color' => '#1e293b', 'category' => 'filmy', 'icon' => 'https://filmserver.cz/favicon.ico'],
        
    ];
}

function hn_json(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function hn_fetch(string $url, int $timeout = 6): ?string
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            CURLOPT_ENCODING => '',
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language: cs,en;q=0.5',
            ],
        ]);
        $res = curl_exec($ch);
        $err = curl_errno($ch);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);
        
        if ($err !== 0 || $res === false) {
            return null;
        }
    } else {
        // Fallback using file_get_contents
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36\r\n" .
                           "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8\r\n" .
                           "Accept-Language: cs,en;q=0.5\r\n",
                'timeout' => $timeout,
                'follow_location' => 1,
                'ignore_errors' => true
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ]);
        
        $res = @file_get_contents($url, false, $context);
        if ($res === false) {
            return null;
        }
        
        // Try to get headers to parse Content-Type
        $contentType = '';
        $headers = $http_response_header ?? [];
        
        if ($headers) {
            foreach ($headers as $hdr) {
                if (stripos($hdr, 'Content-Type:') === 0) {
                    $contentType = substr($hdr, 13);
                    break;
                }
            }
        }
    }
    
    // Check Content-Type header for charset and convert to UTF-8
    if ($contentType && preg_match('/charset=\s*([A-Za-z0-9\-_]+)/i', $contentType, $m)) {
        $httpCharset = trim($m[1]);
        
        // Normalize charset name for iconv
        $charsetMap = [
            'windows-1250' => 'Windows-1250',
            'windows-1252' => 'Windows-1252',
            'windows-1251' => 'Windows-1251',
            'cp1250' => 'Windows-1250',
            'cp1252' => 'Windows-1252',
            'iso-8859-1' => 'ISO-8859-1',
            'iso-8859-2' => 'ISO-8859-2',
            'latin1' => 'ISO-8859-1',
            'latin2' => 'ISO-8859-2',
        ];
        
        $normalizedCharset = $charsetMap[strtolower($httpCharset)] ?? $httpCharset;
        
        if ($normalizedCharset && strtoupper($normalizedCharset) !== 'UTF-8') {
            $converted = @iconv($normalizedCharset, 'UTF-8//TRANSLIT//IGNORE', $res);
            if ($converted !== false && mb_check_encoding($converted, 'UTF-8')) {
                return $converted;
            }
        }
    }
    
    return $res;
}

function hn_cache_get(string $key): ?array
{
    $file = HN_CACHE_DIR . '/' . $key . '.json';
    if (!file_exists($file)) {
        return null;
    }
    $age = time() - filemtime($file);
    if ($age > HN_CACHE_TTL) {
        return null;
    }
    $content = file_get_contents($file);
    if ($content === false) {
        return null;
    }
    $data = json_decode($content, true);
    return is_array($data) ? $data : null;
}

function hn_cache_set(string $key, array $data): void
{
    if (!is_dir(HN_CACHE_DIR)) {
        mkdir(HN_CACHE_DIR, 0775, true);
    }
    file_put_contents(HN_CACHE_DIR . '/' . $key . '.json', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

function hn_normalize_encoding(string $html): string
{
    // Detect encoding from various sources
    $detectedCharset = null;
    
    // 1. Check XML declaration (RSS feeds)
    if (preg_match('/<\?xml[^>]+encoding=\s*["\']?([A-Za-z0-9\-]+)["\']?/i', $html, $m)) {
        $detectedCharset = strtoupper(trim($m[1]));
    }
    
    // 2. Check meta http-equiv Content-Type
    if (!$detectedCharset && preg_match('/<meta[^>]+http-equiv\s*=\s*["\']?Content-Type["\']?[^>]+charset=\s*([A-Za-z0-9\-]+)/i', $html, $m)) {
        $detectedCharset = strtoupper(trim($m[1]));
    }
    
    // 3. Check meta charset
    if (!$detectedCharset && preg_match('/<meta[^>]+charset=\s*["\']?([A-Za-z0-9\-]+)["\']?/i', $html, $m)) {
        $detectedCharset = strtoupper(trim($m[1]));
    }
    
    // Normalize charset names
    $charsetMap = [
        'CP1250' => 'Windows-1250',
        'CP1252' => 'Windows-1252',
        'WINDOWS1250' => 'Windows-1250',
        'WINDOWS1252' => 'Windows-1252',
        'ISO88592' => 'ISO-8859-2',
        'LATIN2' => 'ISO-8859-2',
    ];
    
    if ($detectedCharset) {
        $normalized = str_replace(['-', '_'], '', $detectedCharset);
        if (isset($charsetMap[$normalized])) {
            $detectedCharset = $charsetMap[$normalized];
        }
    }
    
    // If declared as UTF-8, validate and return
    if ($detectedCharset === 'UTF-8') {
        if (mb_check_encoding($html, 'UTF-8')) {
            return $html;
        }
    }
    
    // If we detected a non-UTF-8 charset, convert it
    if ($detectedCharset && $detectedCharset !== 'UTF-8') {
        $converted = @iconv($detectedCharset, 'UTF-8//TRANSLIT//IGNORE', $html);
        if ($converted !== false && mb_check_encoding($converted, 'UTF-8')) {
            return $converted;
        }
    }
    
    // Check if already valid UTF-8 with Czech characters
    if (mb_check_encoding($html, 'UTF-8')) {
        // Check for mojibake patterns
        if (!preg_match('/[ÄĹĂ][^\x00-\x7F]/', $html) && !preg_match('/Ã[¡©­³ºý]/u', $html)) {
            return $html;
        }
        
        // Try to fix mojibake
        $fixed = @mb_convert_encoding($html, 'Windows-1252', 'UTF-8');
        if ($fixed !== false && mb_check_encoding($fixed, 'UTF-8')) {
            if (preg_match('/[áčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]/u', $fixed)) {
                return $fixed;
            }
        }
    }
    
    // Try common Czech encodings (Windows-1250 is most common for Czech sites)
    $tryEncodings = ['Windows-1250', 'ISO-8859-2', 'Windows-1252'];
    foreach ($tryEncodings as $enc) {
        $converted = @iconv($enc, 'UTF-8//TRANSLIT//IGNORE', $html);
        if ($converted !== false && mb_check_encoding($converted, 'UTF-8')) {
            // Verify conversion produced valid Czech text
            if (preg_match('/[áčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]/u', $converted)) {
                return $converted;
            }
        }
    }
    
    return $html;
}

/**
 * Fix mojibake text - UTF-8 that was incorrectly decoded as Windows-1250/1252 and re-encoded
 * 
 * Common issue with Czech sites: UTF-8 bytes interpreted as Windows-1250, then encoded back to UTF-8
 * Example: "č" (UTF-8: 0xC4 0x8D) → Win-1250 sees "Ä" (0xC4) + "Ť" (0x8D) → 
 *          re-encoded to UTF-8 as "Ä" (C3 84) + "Ť" (C5 A4) = "ÄŤ" pattern
 * Example: "ř" (UTF-8: 0xC5 0x99) → Win-1252 sees "Ĺ" (0xC5) + "™" (0x99) →
 *          re-encoded to UTF-8 as "Ĺ" (C4 B9) + "™" (E2 84 A2) = "Ĺ™" pattern
 * 
 * The fix: Use a replacement map for known mojibake sequences
 */
function hn_fix_mojibake(string $text): string
{
    // Already valid UTF-8 with proper Czech chars and no mojibake patterns? Return as-is
    if (preg_match('/[áčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]/u', $text) && 
        !preg_match('/[ÄĹĂ][^\x00-\x7F]/u', $text) &&
        strpos($text, 'Ä') === false && strpos($text, 'Ĺ') === false &&
        strpos($text, 'Ã') === false) {
        return $text;
    }
    
    // Direct replacement map for common Czech mojibake patterns
    // Format: broken sequence => correct character
    // These occur when UTF-8 bytes are read as Windows-1250/1252 then re-encoded to UTF-8
    $replacements = [
        // Pattern: UTF-8 → Windows-1250 → UTF-8 (Czech specific)
        'ÄŤ' => 'č',   // C4 8D (č) read as: C4=Ä, 8D=Ť(in W1250) → ÄŤ
        'Ä›' => 'ě',   // C4 9B (ě) read as: C4=Ä, 9B=›(in W1252) → Ä›
        'Å¡' => 'š',   // C5 A1 (š) read as: C5=Å, A1=¡ → Å¡
        'Å¾' => 'ž',   // C5 BE (ž) read as: C5=Å, BE=¾ → Å¾
        'Å™' => 'ř',   // C5 99 (ř) read as: C5=Å, 99=™ → Å™
        'Å¯' => 'ů',   // C5 AF (ů) read as: C5=Å, AF=¯ → Å¯
        'Åˆ' => 'ň',   // C5 88 (ň)
        'Å¥' => 'ť',   // C5 A5 (ť)
        'Ä�' => 'č',   // Alternative pattern
        'Ä' => 'ď',   // C4 8F (ď)
        
        // Via Windows-1252 interpretation (™ = E2 84 A2 in UTF-8)
        'Ĺ™' => 'ř',   // C5=Ĺ(in 1250), 99=™(in 1252)
        'Ĺˇ' => 'š',   // variant
        'Ĺľ' => 'ž',   // variant
        'Ĺ¯' => 'ů',   // variant
        'Ĺˆ' => 'ň',   // variant
        'Ĺ¥' => 'ť',   // variant
        
        // Vowels with acute (UTF-8 → Latin-1 → UTF-8)
        'Ã¡' => 'á',   // C3 A1 (á) 
        'Ã©' => 'é',   // C3 A9 (é)
        'Ã­' => 'í',   // C3 AD (í)
        'Ã³' => 'ó',   // C3 B3 (ó)
        'Ãº' => 'ú',   // C3 BA (ú)
        'Ã½' => 'ý',   // C3 BD (ý)
        
        // Alternative patterns (Windows-1250 specific)
        'ĂĄ' => 'á',
        'Ă¡' => 'á',
        'Ă©' => 'é',
        'Ă­' => 'í',
        'Ăł' => 'ó',
        'Ăş' => 'ú',
        'Ăˇ' => 'á',
        
        // Uppercase Czech letters
        'ÄŒ' => 'Č',   // C4 8C (Č)
        'Äš' => 'Ě',   // C4 9A (Ě)
        'Å ' => 'Š',   // C5 A0 (Š)
        'Å½' => 'Ž',   // C5 BD (Ž)
        'Å˜' => 'Ř',   // C5 98 (Ř)
        'Å®' => 'Ů',   // C5 AE (Ů)
        'Å‡' => 'Ň',   // C5 87 (Ň)
        'Å¤' => 'Ť',   // C5 A4 (Ť)
        'ÄŽ' => 'Ď',   // C4 8E (Ď)
        
        // Uppercase vowels
        'Ã' => 'Á',   // C3 81 (Á)
        'Ã‰' => 'É',   // C3 89 (É)
        'Ã�' => 'Í',   // C3 8D (Í)
        'Ã"' => 'Ó',   // C3 93 (Ó)
        'Ãš' => 'Ú',   // C3 9A (Ú)
        'Ã�' => 'Ý',   // C3 9D (Ý)
    ];
    
    // First try direct replacement
    $fixed = strtr($text, $replacements);
    
    // Check if replacement helped
    if ($fixed !== $text) {
        if (preg_match('/[áčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]/u', $fixed) &&
            !preg_match('/[ÄĹĂ][^\x00-\x7F]/u', $fixed)) {
            return $fixed;
        }
    }
    
    // Method 2: Try byte-level conversion for remaining patterns
    // UTF-8 → ISO-8859-1 bytes (recovers original UTF-8 if double-encoded via Latin-1)
    $converted = @mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
    if ($converted !== false && $converted !== $text) {
        if (mb_check_encoding($converted, 'UTF-8') && 
            preg_match('/[áčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]/u', $converted) &&
            !preg_match('/[ÄĹĂ][^\x00-\x7F]/u', $converted)) {
            return $converted;
        }
    }
    
    // Method 3: Direct codepoint extraction for remaining cases
    // Extract low byte of each codepoint to get original bytes
    $bytes = '';
    $len = mb_strlen($text, 'UTF-8');
    for ($i = 0; $i < $len; $i++) {
        $char = mb_substr($text, $i, 1, 'UTF-8');
        $ord = mb_ord($char, 'UTF-8');
        if ($ord !== false && $ord < 256) {
            $bytes .= chr($ord);
        } elseif ($ord !== false && $ord >= 0x100 && $ord < 0x200) {
            // Latin Extended-A/B, extract as potential byte
            $bytes .= chr($ord & 0xFF);
        } else {
            // Character outside expected range, keep as-is encoded in UTF-8
            $bytes .= $char;
        }
    }
    if ($bytes !== $text && mb_check_encoding($bytes, 'UTF-8')) {
        if (preg_match('/[áčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]/u', $bytes) &&
            !preg_match('/[ÄĹĂ][^\x00-\x7F]/u', $bytes)) {
            return $bytes;
        }
    }
    
    return $fixed !== $text ? $fixed : $text;
}

function hn_clean_html(string $html): string
{
    $html = hn_normalize_encoding($html);
    libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    @$doc->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
    $remove = ['script', 'style', 'iframe', 'nav', 'footer', 'noscript', 'aside', 'header'];
    foreach ($remove as $tag) {
        $nodes = $doc->getElementsByTagName($tag);
        for ($i = $nodes->length - 1; $i >= 0; $i--) {
            $node = $nodes->item($i);
            if ($node && $node->parentNode) {
                $node->parentNode->removeChild($node);
            }
        }
    }
    $xpath = new DOMXPath($doc);
    $paras = $xpath->query('//p');
    $texts = [];
    foreach ($paras as $p) {
        $text = trim($p->textContent ?? '');
        if (mb_strlen($text) > 40) {
            // Fix mojibake for each paragraph
            $text = hn_fix_mojibake($text);
            $texts[] = $text;
        }
        if (count($texts) >= 15) {
            break;
        }
    }
    $result = $texts ? implode("\n\n", $texts) : 'Obsah se nepodařilo načíst.';
    
    // Final mojibake fix on entire result
    return hn_fix_mojibake($result);
}

function hn_extract_image(array $entry): ?string
{
    if (isset($entry['enclosure']['@attributes']['url'])) {
        $url = $entry['enclosure']['@attributes']['url'];
        if (is_string($url) && str_starts_with($url, 'http')) {
            return $url;
        }
    }
    if (isset($entry['media:content']['@attributes']['url'])) {
        $url = $entry['media:content']['@attributes']['url'];
        if (is_string($url) && str_starts_with($url, 'http')) {
            return $url;
        }
    }
    // Check media:thumbnail
    if (isset($entry['media:thumbnail']['@attributes']['url'])) {
        $url = $entry['media:thumbnail']['@attributes']['url'];
        if (is_string($url) && str_starts_with($url, 'http')) {
            return $url;
        }
    }
    if (isset($entry['description'])) {
        $desc = is_array($entry['description']) ? ($entry['description'][0] ?? '') : $entry['description'];
        if (is_string($desc)) {
            if (preg_match('/<img[^>]+src="([^"]+)"/i', $desc, $m)) {
                $url = $m[1];
                if (str_starts_with($url, 'http')) {
                    return $url;
                }
            }
        }
    }
    return null;
}

function hn_parse_rss(string $xml, array $source): array
{
    // Ensure XML is valid UTF-8 before parsing
    // Some RSS feeds declare UTF-8 but have encoding issues
    if (!mb_check_encoding($xml, 'UTF-8')) {
        $xml = mb_convert_encoding($xml, 'UTF-8', 'auto');
    }
    
    libxml_use_internal_errors(true);
    $data = @simplexml_load_string($xml, "SimpleXMLElement", LIBXML_NOCDATA);
    if ($data === false) {
        return [];
    }
    
    // Register namespaces for media elements
    $namespaces = $data->getNamespaces(true);
    
    $json = json_decode(json_encode($data), true);
    $items = $json['channel']['item'] ?? [];
    if (isset($items['title'])) {
        $items = [$items];
    }
    
    $news = [];
    foreach ($items as $item) {
        $title = $item['title'] ?? '';
        $link = $item['link'] ?? '';
        
        // Handle link being an array (multiple link elements in RSS)
        if (is_array($link)) {
            // Try to find the first non-empty string link
            $link = '';
            foreach ($item['link'] as $l) {
                if (is_string($l) && !empty($l)) {
                    $link = $l;
                    break;
                }
                // Some feeds have link as ['@attributes' => ['href' => '...']]
                if (is_array($l) && isset($l['@attributes']['href'])) {
                    $link = $l['@attributes']['href'];
                    break;
                }
            }
        }
        
        if (!$title || !$link) {
            continue;
        }
        
        // Ensure link is a string
        $link = (string)$link;
        
        // Decode HTML entities in title
        $title = html_entity_decode((string)$title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        $summaryRaw = $item['description'] ?? ($item['summary'] ?? '');
        $summaryText = strip_tags(is_array($summaryRaw) ? implode(' ', $summaryRaw) : (string)$summaryRaw);
        $summaryText = html_entity_decode($summaryText, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $summaryText = preg_replace('/\s+/', ' ', trim($summaryText));
        $summary = mb_strlen($summaryText) > 200 ? mb_substr($summaryText, 0, 200) . '…' : $summaryText;
        
        $published = $item['pubDate'] ?? ($item['dc:date'] ?? '');
        $timestamp = $published ? strtotime($published) : 0;
        if ($timestamp === false) $timestamp = 0;
        
        $image = hn_extract_image($item);
        
        $category = $source['category'] ?? 'domaci';
        $categoryInfo = HN_CATEGORIES[$category] ?? HN_CATEGORIES['domaci'];
        
        // Fix mojibake encoding if present (UTF-8 misinterpreted as Windows-1252)
        $title = hn_fix_mojibake($title);
        $summary = hn_fix_mojibake($summary);
        
        $news[] = [
            'id' => crc32($link),
            'title' => $title,
            'link' => $link,
            'summary' => $summary,
            'source' => $source['name'],
            'source_color' => $source['color'],
            'category' => $category,
            'category_name' => $categoryInfo['name'],
            'category_color' => $categoryInfo['color'],
            'published' => $timestamp ? date('d.m. H:i', $timestamp) : '',
            'image' => $image,
            'timestamp' => $timestamp,
            'trust' => hn_get_trust($source['name']),
        ];
    }
    return $news;
}

function hn_search_articles(array $articles, string $query): array
{
    if (!$query) {
        return $articles;
    }
    $query = mb_strtolower(trim($query));
    $words = preg_split('/\s+/', $query);
    
    return array_filter($articles, function($article) use ($words) {
        $searchable = mb_strtolower(
            ($article['title'] ?? '') . ' ' . 
            ($article['summary'] ?? '') . ' ' . 
            ($article['source'] ?? '')
        );
        foreach ($words as $word) {
            if (mb_strpos($searchable, $word) === false) {
                return false;
            }
        }
        return true;
    });
}

/**
 * Remove duplicate articles based on title similarity
 * Keeps the article from the more trusted source
 */
function hn_deduplicate_articles(array $articles): array
{
    $seen = [];
    $result = [];
    
    foreach ($articles as $article) {
        $title = $article['title'] ?? '';
        
        // Normalize title for comparison: lowercase, remove punctuation, extra spaces
        $normalizedTitle = mb_strtolower($title);
        $normalizedTitle = preg_replace('/[^\p{L}\p{N}\s]/u', '', $normalizedTitle);
        $normalizedTitle = preg_replace('/\s+/', ' ', trim($normalizedTitle));
        
        // Skip very short titles
        if (mb_strlen($normalizedTitle) < 20) {
            $result[] = $article;
            continue;
        }
        
        // Check for similar titles
        $isDuplicate = false;
        foreach ($seen as $seenKey => $seenArticle) {
            // Calculate similarity
            $similarity = 0;
            similar_text($normalizedTitle, $seenKey, $similarity);
            
            // If more than 85% similar, consider it a duplicate
            if ($similarity > 85) {
                $isDuplicate = true;
                
                // Keep the one with higher trust score, or newer if same trust
                $existingTrust = $seenArticle['trust'] ?? 5;
                $newTrust = $article['trust'] ?? 5;
                
                if ($newTrust > $existingTrust || 
                    ($newTrust === $existingTrust && ($article['timestamp'] ?? 0) > ($seenArticle['timestamp'] ?? 0))) {
                    // Replace with better article
                    $seen[$seenKey] = $article;
                    // Update result array
                    foreach ($result as $i => $r) {
                        if (($r['id'] ?? '') === ($seenArticle['id'] ?? '')) {
                            $result[$i] = $article;
                            break;
                        }
                    }
                }
                break;
            }
        }
        
        if (!$isDuplicate) {
            $seen[$normalizedTitle] = $article;
            $result[] = $article;
        }
    }
    
    return $result;
}
