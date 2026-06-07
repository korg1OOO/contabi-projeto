<?php

function normalizarTexto(string $texto): string
{
    $texto = mb_strtolower(trim($texto), 'UTF-8');
    $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    $texto = preg_replace('/[^a-z0-9]/', '', $texto);
    return $texto;
}

function calcularSimilaridade(string $str1, string $str2): float
{
    $str1 = normalizarTexto($str1);
    $str2 = normalizarTexto($str2);

    if (empty($str1) || empty($str2)) {
        return 0;
    }

    similar_text($str1, $str2, $percentual);
    return round($percentual, 2);
}