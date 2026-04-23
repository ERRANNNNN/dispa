<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Entity\Okved;
use App\Entity\Organization;
use App\Resource\OrganizationResource;
use App\Service\Provider\OrganizationProvider;
use DateTimeInterface;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/organizations', name: 'api_organizations_')]
final class OrganizationController extends AbstractController
{
    public function __construct(private readonly OrganizationProvider $provider)
    {
    }

    /**
     * @throws GuzzleException
     */
    #[Route(
        '/{inn}',
        name: 'get_by_inn',
        requirements: ['inn' => '\d{10}|\d{12}'],
        methods: ['GET'],
    )]
    public function getByInn(string $inn): JsonResponse
    {
        $org = $this->provider->findOrFetchByInn($inn);

        if ($org === null) {
            throw new NotFoundHttpException(sprintf('Организация с ИНН %s не найдена', $inn));
        }

        return $this->json(OrganizationResource::toArray($org));
    }
}
