<?php

/** Échappe un texte avant de l'afficher (protection contre les attaques XSS). */
function e(mixed $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

/** Champ caché contenant le jeton CSRF, à mettre dans chaque formulaire. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
