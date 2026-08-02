<?php
namespace app\helpers;

class SimilaridadeHelper
{
    public static function normalizar(string $texto): string
    {
        $texto = trim($texto);
        $texto = function_exists('mb_strtolower') ? mb_strtolower($texto, 'UTF-8') : strtolower($texto);
        $convertido = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
        if ($convertido !== false) {
            $texto = $convertido;
        }
        $texto = preg_replace('/[^a-z0-9\s]/', ' ', $texto);
        return trim(preg_replace('/\s+/', ' ', $texto));
    }

    public static function semEspacos(string $texto): string
    {
        return str_replace(' ', '', self::normalizar($texto));
    }

    public static function chaveFonetica(string $texto): string
    {
        $texto = ' ' . self::normalizar($texto) . ' ';
        $substituicoes = [
            '/ph/' => 'f',
            '/th/' => 't',
            '/sh|ch/' => 'x',
            '/lh/' => 'li',
            '/nh/' => 'ni',
            '/rr/' => 'r',
            '/ss/' => 's',
            '/qu/' => 'k',
            '/gu(?=[ei])/' => 'g',
            '/c(?=[ei])/' => 's',
            '/g(?=[ei])/' => 'j',
            '/[cqk]/' => 'k',
            '/[sz]/' => 's',
            '/x/' => 'x',
            '/y/' => 'i',
            '/w/' => 'v',
            '/h/' => '',
            '/m(?=\s|$)/' => 'n'
        ];
        foreach ($substituicoes as $padrao => $valor) {
            $texto = preg_replace($padrao, $valor, $texto);
        }
        $palavras = array_filter(explode(' ', trim($texto)));
        $chaves = [];
        foreach ($palavras as $palavra) {
            $primeira = $palavra[0] ?? '';
            $resto = substr($palavra, 1);
            $resto = preg_replace('/[aeiou]/', '', $resto);
            $resto = preg_replace('/(.)\1+/', '$1', $resto);
            $chaves[] = $primeira . $resto;
        }
        return implode(' ', $chaves);
    }

    public static function textual(string $a, string $b): float
    {
        $a = self::semEspacos($a);
        $b = self::semEspacos($b);
        if ($a === '' || $b === '') {
            return 0;
        }
        similar_text($a, $b, $percentual);
        return round($percentual, 2);
    }

    public static function fonetica(string $a, string $b): float
    {
        $a = str_replace(' ', '', self::chaveFonetica($a));
        $b = str_replace(' ', '', self::chaveFonetica($b));
        if ($a === '' || $b === '') {
            return 0;
        }
        similar_text($a, $b, $percentual);
        return round($percentual, 2);
    }

    public static function palavraChave(string $termo, string $nome): float
    {
        $termoNormalizado = self::normalizar($termo);
        $nomeNormalizado = self::normalizar($nome);
        if ($termoNormalizado === '' || $nomeNormalizado === '') {
            return 0;
        }
        if (str_contains($nomeNormalizado, $termoNormalizado)) {
            return 100;
        }
        $tokensTermo = array_values(array_filter(explode(' ', $termoNormalizado), fn($v) => strlen($v) > 1));
        $tokensNome = array_values(array_filter(explode(' ', $nomeNormalizado), fn($v) => strlen($v) > 1));
        if (!$tokensTermo || !$tokensNome) {
            return 0;
        }
        $encontrados = 0;
        foreach ($tokensTermo as $token) {
            foreach ($tokensNome as $tokenNome) {
                if ($token === $tokenNome || str_contains($tokenNome, $token) || str_contains($token, $tokenNome)) {
                    $encontrados++;
                    break;
                }
            }
        }
        return round(($encontrados / count($tokensTermo)) * 100, 2);
    }

    public static function analisar(string $termo, string $nome): array
    {
        $textual = self::textual($termo, $nome);
        $fonetica = self::fonetica($termo, $nome);
        $palavraChave = self::palavraChave($termo, $nome);
        $maior = max($textual, $fonetica, $palavraChave);
        $criterios = [];
        if ($fonetica >= 70) {
            $criterios[] = 'Fonética';
        }
        if ($palavraChave >= 70) {
            $criterios[] = 'Palavra-chave';
        }
        if ($textual >= 70) {
            $criterios[] = 'Textual';
        }
        return [
            'textual' => $textual,
            'fonetica' => $fonetica,
            'palavra_chave' => $palavraChave,
            'similaridade' => $maior,
            'criterio' => implode(', ', $criterios)
        ];
    }
}
