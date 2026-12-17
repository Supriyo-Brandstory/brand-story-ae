<?php

namespace App\Services;

class ArabicTranslatorService
{
    private static function getGeminiKey(): string
    {
        return trim((string)(getenv('GEMINI_API_KEY') ?: ($_ENV['GEMINI_API_KEY'] ?? $_SERVER['GEMINI_API_KEY'] ?? '')));
    }

    /**
     * Translate a plain string from English to Arabic using Gemini API (with free fallbacks).
     */
    public static function translateText(string $text): string
    {
        $trimmed = trim($text);
        if ($trimmed === '' || is_numeric($trimmed)) {
            return $text;
        }

        $geminiKey = self::getGeminiKey();
        if ($geminiKey !== '') {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=' . urlencode($geminiKey);
            $payload = [
                'contents' => [[
                    'parts' => [[
                        'text' => "Translate the following marketing/website text to natural, professional Arabic (UAE/Gulf business tone). Keep brand names like BrandStory, Google, Meta, SEO, PPC, UI/UX, UAE, Dubai as appropriate, and return ONLY the translated Arabic text with no quotes or explanation:\n\n" . $trimmed
                    ]]
                ]],
                'generationConfig' => ['temperature' => 0.1]
            ];
            for ($attempt = 0; $attempt < 3; $attempt++) {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                    CURLOPT_POSTFIELDS => json_encode($payload),
                    CURLOPT_TIMEOUT => 20
                ]);
                $resp = curl_exec($ch);
                $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if ($code === 200 && $resp) {
                    $data = json_decode($resp, true);
                    $out = trim((string)($data['candidates'][0]['content']['parts'][0]['text'] ?? ''));
                    if ($out !== '') {
                        return $out;
                    }
                }
                usleep(400000 * ($attempt + 1));
            }
        }

        // Fallback: Google Translate (GET)
        $gUrl = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=ar&dt=t&q=' . urlencode($trimmed);
        $ch = curl_init($gUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_USERAGENT => 'Mozilla/5.0'
        ]);
        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code === 200 && $resp) {
            $data = json_decode($resp, true);
            if (is_array($data) && !empty($data[0])) {
                $out = '';
                foreach ($data[0] as $seg) {
                    if (isset($seg[0])) {
                        $out .= $seg[0];
                    }
                }
                if ($out !== '') {
                    return $out;
                }
            }
        }

        return $text;
    }

    /**
     * Translate an array of strings in batches using Gemini JSON array mode (fast & exact).
     */
    public static function translateBatch(array $texts): array
    {
        if (empty($texts)) {
            return [];
        }

        $results = $texts;
        $geminiKey = self::getGeminiKey();
        if ($geminiKey === '') {
            foreach ($texts as $idx => $txt) {
                $t = trim($txt);
                if ($t !== '' && !preg_match('/^[\d\s\+\-\.,:%\$\(\)\/]+$/', $t)) {
                    $results[$idx] = self::translateText($t);
                }
            }
            return $results;
        }

        // Group into JSON batches up to ~4500 chars (~60-80 strings per request)
        $chunks = [];
        $currentChunk = [];
        $currentLen = 0;

        foreach ($texts as $idx => $txt) {
            $t = trim($txt);
            if ($t === '' || preg_match('/^[\d\s\+\-\.,:%\$\(\)\/]+$/', $t)) {
                continue;
            }
            $addLen = strlen($t) + 10;
            if (($currentLen + $addLen > 4500 || count($currentChunk) >= 60) && !empty($currentChunk)) {
                $chunks[] = $currentChunk;
                $currentChunk = [];
                $currentLen = 0;
            }
            $currentChunk[$idx] = $t;
            $currentLen += $addLen;
        }
        if (!empty($currentChunk)) {
            $chunks[] = $currentChunk;
        }

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=' . urlencode($geminiKey);

        foreach ($chunks as $chunk) {
            $keys = array_keys($chunk);
            $values = array_values($chunk);
            $inputJson = json_encode($values, JSON_UNESCAPED_UNICODE);

            $payload = [
                'contents' => [[
                    'parts' => [[
                        'text' => "Translate every string in this JSON array from English to natural, professional Arabic (UAE business tone). Keep brand names (BrandStory, Google, Meta, etc.), numbers, and symbols intact. Return ONLY a JSON array of the exact same length (" . count($values) . " items) in the exact same order:\n\n" . $inputJson
                    ]]
                ]],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'responseMimeType' => 'application/json'
                ]
            ];

            $translatedList = null;
            for ($attempt = 0; $attempt < 3; $attempt++) {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                    CURLOPT_POSTFIELDS => json_encode($payload),
                    CURLOPT_TIMEOUT => 45
                ]);
                $resp = curl_exec($ch);
                $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($code === 200 && $resp) {
                    $data = json_decode($resp, true);
                    $jsonText = trim((string)($data['candidates'][0]['content']['parts'][0]['text'] ?? ''));
                    $decoded = json_decode($jsonText, true);
                    if (is_array($decoded) && count($decoded) === count($keys)) {
                        $translatedList = $decoded;
                        break;
                    }
                }
                usleep(500000 * ($attempt + 1));
            }

            if ($translatedList !== null) {
                foreach ($keys as $i => $origIdx) {
                    $results[$origIdx] = (string)$translatedList[$i];
                }
            } else {
                // Fallback to per-item translation if array count mismatched
                foreach ($chunk as $origIdx => $origTxt) {
                    $results[$origIdx] = self::translateText($origTxt);
                }
            }
        }

        return $results;
    }

    /**
     * Translate visible text nodes and alt/placeholder attributes in HTML while preserving
     * tags, scripts, styles, SVGs, and rewriting internal links to /ar/...
     */
    public static function translateHtmlToArabic(string $html): string
    {
        if (trim($html) === '') {
            return $html;
        }

        // Protect <script>, <style>, <svg> blocks completely so they are untouched
        $protected = [];
        $protectedHtml = preg_replace_callback(
            '#<(script|style|svg)\b[^>]*>.*?</\1>#is',
            function ($m) use (&$protected) {
                $key = '___BS_PROTECTED_' . count($protected) . '___';
                $protected[$key] = $m[0];
                return $key;
            },
            $html
        );

        // Extract text segments outside HTML tags
        $tokens = preg_split('/(<[^>]+>)/s', $protectedHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
        $textIndices = [];
        $textsToTranslate = [];

        foreach ($tokens as $i => $tok) {
            if ($tok === '' || $tok[0] === '<') {
                continue;
            }
            if (str_contains($tok, '___BS_PROTECTED_')) {
                continue;
            }
            $decoded = html_entity_decode($tok, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (trim($decoded) !== '' && preg_match('/[A-Za-z]/', $decoded)) {
                $textIndices[] = $i;
                $textsToTranslate[] = $decoded;
            }
        }

        $translated = self::translateBatch($textsToTranslate);
        foreach ($textIndices as $pos => $tokIdx) {
            $orig = $tokens[$tokIdx];
            $lead = preg_match('/^\s+/', $orig, $lm) ? $lm[0] : '';
            $trail = preg_match('/\s+$/', $orig, $tm) ? $tm[0] : '';
            $tokens[$tokIdx] = $lead . htmlspecialchars($translated[$pos], ENT_NOQUOTES, 'UTF-8') . $trail;
        }

        $result = implode('', $tokens);

        // Restore protected blocks
        if (!empty($protected)) {
            $result = strtr($result, $protected);
        }

        // Rewrite internal links to /ar/...
        if (function_exists('rewrite_links_for_arabic')) {
            $result = rewrite_links_for_arabic($result);
        }

        return $result;
    }
}
