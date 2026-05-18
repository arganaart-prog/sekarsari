<?php

namespace App\Services;

class HtmlSanitizer
{
    private \HTMLPurifier $purifier;

    public function __construct()
    {
        $cachePath = storage_path('framework/cache/htmlpurifier');
        if (!is_dir($cachePath)) {
            @mkdir($cachePath, 0755, true);
        }

        $config = \HTMLPurifier_Config::createDefault();
        $config->set('Cache.SerializerPath', $cachePath);
        $config->set('HTML.Allowed', implode(',', [
            'p',
            'br',
            'h1',
            'h2',
            'h3',
            'h4',
            'strong',
            'b',
            'em',
            'i',
            'u',
            'ul',
            'ol',
            'li',
            'blockquote',
            'a[href|title|target|rel]',
            'img[src|alt|title|width|height]',
            'table',
            'thead',
            'tbody',
            'tr',
            'th',
            'td',
        ]));
        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'mailto' => true,
            'tel' => true,
        ]);
        $config->set('Attr.AllowedFrameTargets', ['_blank', '_self']);
        $config->set('HTML.SafeIframe', false);
        $config->set('AutoFormat.RemoveEmpty', true);
        $config->set('AutoFormat.RemoveEmpty.RemoveNbsp', true);

        $this->purifier = new \HTMLPurifier($config);
    }

    public function clean(?string $html): string
    {
        return $this->purifier->purify((string) $html);
    }
}
