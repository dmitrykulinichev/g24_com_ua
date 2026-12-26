<?php

namespace App\Controllers;

use App\Docs\DocsStore;
use App\Docs\LegacyDocs;
use App\SectionSite\SectionSites;

/**
 * Публічні адреси старої документації /docs, /docs/<slug> — назавжди (301) на посібник персоналу help.g24.com.ua
 * (App\Docs\LegacyDocs). Стара /docs/driver-<сторінка> — на посібник водія, як і раніше. Мова зберігається.
 */
class LegacyDocsController
{
    public function index()
    {
        $this->redirect(LegacyDocs::helpPath('/docs'));
    }

    public function show($slug)
    {
        if (preg_match('/^driver-([a-z0-9-]+)$/', $slug, $m) && DocsStore::driver()->pageLocales($m[1]) !== null) {
            $this->redirect(DocsStore::driver()->pagePath($m[1]));

            return;
        }
        $this->redirect(LegacyDocs::helpPath('/docs/' . $slug));
    }

    /** Одразу на домен розділу (без другої переадресації з основного домену). */
    private function redirect(string $sectionPath): void
    {
        $target = lurl($sectionPath);
        foreach (SectionSites::all() as $site) {
            if ($url = $site->redirectFromMain($target)) {
                $target = $url;
                break;
            }
        }
        header('Location: ' . $target, true, 301);
    }
}
