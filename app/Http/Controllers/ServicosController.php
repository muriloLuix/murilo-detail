<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ServicosController extends Controller
{
    /** Página dedicada de pacotes (copy detalhada + SEO). */
    public function index(): View
    {
        return view('servicos');
    }

    /** Página individual de serviço (SEO local). */
    public function show(string $slug): View
    {
        $service = seo_services($slug);

        if ($service === null) {
            throw new NotFoundHttpException;
        }

        $related = [];
        foreach ($service['related'] ?? [] as $relatedSlug) {
            $item = seo_services($relatedSlug);
            if ($item !== null) {
                $related[] = $item;
            }
        }

        return view('servicos.show', [
            'service' => $service,
            'relatedServices' => $related,
            'allServices' => seo_services(),
        ]);
    }
}
