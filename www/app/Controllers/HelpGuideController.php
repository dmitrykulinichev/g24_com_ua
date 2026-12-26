<?php

namespace App\Controllers;

use App\Docs\DocsStore;

/**
 * Посібник персоналу (кабінет) — окремий розділ сайту (/help, /help/<slug>, вміст — content/help).
 * Код і шаблони — документації (Docs2Controller, views/docs2): інші лише тека, меню, адреса, пошук і тексти.
 */
class HelpGuideController extends Docs2Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->store = DocsStore::help();
        $this->contentPath = $this->store->root();
    }

    protected function section(): array
    {
        return [
            'name'         => 'help',
            'base'         => $this->store->basePath(),
            'search'       => '/api/help/search',
            'title'        => t('help.index.title'),
            'subtitle'     => t('help.index.subtitle'),
            'nav'          => t('help.page.nav'),
            'breadcrumb'   => t('help.page.breadcrumb'),
            'title_suffix' => t('help.meta.title'),
        ];
    }

    protected function indexMeta(): array
    {
        return [
            'title' => t('help.meta.title'),
            'description' => t('help.meta.description'),
        ];
    }

    /** У посібнику старих адрес немає. */
    protected function movedTo(string $slug): ?string
    {
        return null;
    }
}
