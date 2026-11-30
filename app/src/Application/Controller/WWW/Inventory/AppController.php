<?php

declare(strict_types=1);

namespace App\Application\Controller\WWW\Inventory;

use App\Domain\Repository\InventoryAppRepository;
use App\Infrastructure\Abstract\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/inventory',
    name: 'app.inventory.',
    options: ['expose' => false],
    methods: ['GET'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class AppController extends AbstractBaseController
{
    /** @description link to pages */
    public static array $crud = [
        'index'  => 'app.inventory.index',
        'create' => 'app.inventory.create',
        'read'   => 'app.inventory.read',
        'update' => 'app.inventory.update',
        'delete' => 'app.inventory.delete',
    ];

    #[Route(path: '/index.php', name: 'index')]
    public function index(
        Request $request,
        InventoryAppRepository $repository,
        TranslatorInterface $translator
    ): Response
    {
        ### Variables
        $dashboard  = $translator->trans('text.dashboard');
        $title      = $translator->trans('text.inventory');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index', 'params' => []],
            ['label' => $title, 'route' => null, 'params' => []],
        ];

        return $this->render('@App/themes/gian/contents/page/inventory.html.twig', [
            'breadcrumb'        => self::breadcrumb($breadcrumb),
            'links'             => self::$crud,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $repository->findAll(),
            'theme'             => 'dark',
            ### Forms
            'credit'            => $repository->findBySlug('credits'),
            'token'             => $repository->findBySlug('tokens'),
            'epic'              => $repository->findBySlug('epics'),
            'overlock'          => $repository->findBySlug('overlocks'),
            'jokers'            => $repository->findByCategory('joker'),
            'rares'             => $repository->findByCategory('rare'),
            'commons'           => $repository->findByCategory('common'),
        ]);
    }
}
